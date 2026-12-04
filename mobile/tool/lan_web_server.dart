import 'dart:async';
import 'dart:convert';
import 'dart:io';
import 'dart:typed_data';

Future<void> main(List<String> args) async {
  final options = _parseOptions(args);
  final webRoot = Directory(options['web-root']!).absolute;
  final certificate = options['cert']!;
  final privateKey = options['key']!;
  final port = int.parse(options['port']!);
  final apiOrigin = Uri.parse(options['api-origin']!);

  if (!await webRoot.exists()) {
    throw StateError('Flutter web build directory does not exist: $webRoot');
  }
  if (apiOrigin.scheme != 'http' || apiOrigin.host != '127.0.0.1') {
    throw ArgumentError.value(
      options['api-origin'],
      '--api-origin',
      'Must point to the local Laravel HTTP server.',
    );
  }

  final securityContext = SecurityContext()
    ..useCertificateChain(certificate)
    ..usePrivateKey(privateKey);
  final server = await HttpServer.bindSecure(
    InternetAddress.anyIPv4,
    port,
    securityContext,
  );
  stdout.writeln('QUIZIN web: https://<LAN-IP>:$port');
  stdout.writeln('Laravel API proxy: $apiOrigin');

  await for (final request in server) {
    unawaited(_handleRequest(request, webRoot, apiOrigin));
  }
}

Map<String, String> _parseOptions(List<String> args) {
  final options = <String, String>{};
  for (var i = 0; i < args.length; i += 2) {
    if (i + 1 >= args.length || !args[i].startsWith('--')) {
      throw ArgumentError('Expected --option value pairs.');
    }
    options[args[i].substring(2)] = args[i + 1];
  }

  for (final key in ['web-root', 'cert', 'key']) {
    if (options[key] == null || options[key]!.isEmpty) {
      throw ArgumentError('Missing required --$key option.');
    }
  }
  options.putIfAbsent('port', () => '8443');
  options.putIfAbsent('api-origin', () => 'http://127.0.0.1:8000');
  return options;
}

Future<void> _handleRequest(
  HttpRequest request,
  Directory webRoot,
  Uri apiOrigin,
) async {
  if (request.uri.path == '/api' ||
      request.uri.path.startsWith('/api/') ||
      request.uri.path == '/storage' ||
      request.uri.path.startsWith('/storage/')) {
    await _proxyRequest(request, apiOrigin);
    return;
  }

  await _serveWebFile(request, webRoot);
}

Future<void> _proxyRequest(HttpRequest request, Uri apiOrigin) async {
  final client = HttpClient();
  try {
    final upstreamUri = apiOrigin.replace(
      path: request.uri.path,
      query: request.uri.hasQuery ? request.uri.query : null,
    );
    final upstreamRequest = await client.openUrl(request.method, upstreamUri);
    request.headers.forEach((name, values) {
      if (!_isHopByHopHeader(name) &&
          name.toLowerCase() != HttpHeaders.hostHeader &&
          name.toLowerCase() != HttpHeaders.contentLengthHeader &&
          name.toLowerCase() != 'origin' &&
          name.toLowerCase() != 'accept-encoding') {
        for (final value in values) {
          upstreamRequest.headers.add(name, value);
        }
      }
    });
    upstreamRequest.headers
      ..set(HttpHeaders.hostHeader, request.headers.host ?? '127.0.0.1:8000')
      ..set('X-Forwarded-Proto', 'https')
      ..set('X-Forwarded-Host', request.headers.host ?? '');

    await request.forEach(upstreamRequest.add);
    await upstreamRequest.close();
    final upstreamResponse = await upstreamRequest.close();
    request.response.statusCode = upstreamResponse.statusCode;
    upstreamResponse.headers.forEach((name, values) {
      if (!_isHopByHopHeader(name) &&
          name.toLowerCase() != HttpHeaders.contentLengthHeader &&
          name.toLowerCase() != HttpHeaders.contentEncodingHeader) {
        for (final value in values) {
          request.response.headers.add(name, value);
        }
      }
    });

    final body = await upstreamResponse.fold<BytesBuilder>(
      BytesBuilder(copy: false),
      (builder, chunk) => builder..add(chunk),
    );
    var bytes = body.takeBytes();
    final contentType =
        upstreamResponse.headers.contentType?.mimeType.toLowerCase() ?? '';
    if (contentType == 'application/json' && bytes.isNotEmpty) {
      final responseText = utf8.decode(bytes);
      final host = request.headers.host;
      if (host != null) {
        bytes = utf8.encode(
          responseText.replaceAll(
              'http://$host/storage/', 'https://$host/storage/'),
        );
      }
    }
    request.response.contentLength = bytes.length;
    request.response.add(bytes);
  } catch (error, stackTrace) {
    stderr.writeln('Proxy request failed: $error');
    stderr.writeln(stackTrace);
    request.response.statusCode = HttpStatus.badGateway;
    request.response.write('Laravel API is unavailable.');
  } finally {
    await request.response.close();
    client.close(force: true);
  }
}

bool _isHopByHopHeader(String name) {
  const headers = {
    'connection',
    'keep-alive',
    'proxy-authenticate',
    'proxy-authorization',
    'te',
    'trailer',
    'transfer-encoding',
    'upgrade',
  };
  return headers.contains(name.toLowerCase());
}

Future<void> _serveWebFile(HttpRequest request, Directory webRoot) async {
  if (request.method != 'GET' && request.method != 'HEAD') {
    request.response.statusCode = HttpStatus.methodNotAllowed;
    await request.response.close();
    return;
  }

  final decodedPath = Uri.decodeComponent(request.uri.path);
  if (decodedPath.contains('\\') || decodedPath.split('/').contains('..')) {
    request.response.statusCode = HttpStatus.badRequest;
    await request.response.close();
    return;
  }

  final relativePath =
      decodedPath == '/' ? 'index.html' : decodedPath.substring(1);
  final filePath = [
    webRoot.path,
    ...relativePath.split('/'),
  ].join(Platform.pathSeparator);
  var file = File(filePath);

  if (!await file.exists()) {
    if (relativePath.contains('.')) {
      request.response.statusCode = HttpStatus.notFound;
      await request.response.close();
      return;
    }
    file = File('${webRoot.path}${Platform.pathSeparator}index.html');
  }

  request.response.headers
    ..set(HttpHeaders.contentTypeHeader, _contentType(file.path))
    ..set(HttpHeaders.cacheControlHeader, 'no-cache');
  if (request.method == 'GET') {
    await request.response.addStream(file.openRead());
  }
  await request.response.close();
}

String _contentType(String path) {
  switch (path.split('.').last.toLowerCase()) {
    case 'css':
      return 'text/css; charset=utf-8';
    case 'html':
      return 'text/html; charset=utf-8';
    case 'ico':
      return 'image/x-icon';
    case 'js':
      return 'application/javascript; charset=utf-8';
    case 'json':
      return 'application/json; charset=utf-8';
    case 'png':
      return 'image/png';
    case 'svg':
      return 'image/svg+xml';
    case 'ttf':
      return 'font/ttf';
    case 'wasm':
      return 'application/wasm';
    case 'webp':
      return 'image/webp';
    case 'woff':
      return 'font/woff';
    case 'woff2':
      return 'font/woff2';
    default:
      return 'application/octet-stream';
  }
}
