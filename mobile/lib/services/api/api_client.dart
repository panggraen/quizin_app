import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

import 'package:quizin_app/core/config/app_config.dart';
import 'package:quizin_app/core/network/api_exception.dart';

class ApiClient {
  ApiClient._();

  static final ApiClient instance = ApiClient._();
  static const _tokenKey = 'auth_token';
  static const _storage = FlutterSecureStorage();

  String? _token;

  Future<void> init() async {
    _token = await _storage.read(key: _tokenKey);
  }

  Future<void> setToken(String? token) async {
    _token = token;
    if (token == null) {
      await _storage.delete(key: _tokenKey);
    } else {
      await _storage.write(key: _tokenKey, value: token);
    }
  }

  Future<Map<String, dynamic>> get(String path) =>
      _send(http.Request('GET', Uri.parse('${AppConfig.baseUrl}$path')));

  Future<Map<String, dynamic>> post(String path, [Map<String, dynamic>? body]) {
    final request =
        http.Request('POST', Uri.parse('${AppConfig.baseUrl}$path'));
    final encoded = _encode(body);
    if (encoded != null) request.body = encoded;
    return _send(request);
  }

  Future<Map<String, dynamic>> patch(String path,
      [Map<String, dynamic>? body]) {
    final request =
        http.Request('PATCH', Uri.parse('${AppConfig.baseUrl}$path'));
    final encoded = _encode(body);
    if (encoded != null) request.body = encoded;
    return _send(request);
  }

  String? _encode(Map<String, dynamic>? body) =>
      body == null ? null : jsonEncode(body);

  Future<Map<String, dynamic>> _send(http.Request request) async {
    request.headers['Accept'] = 'application/json';
    request.headers['Content-Type'] = 'application/json';
    final token = _token;
    if (token != null && token.isNotEmpty) {
      request.headers['Authorization'] = 'Bearer $token';
    }

    final streamed = await request.send();
    final response = await http.Response.fromStream(streamed);
    final Map<String, dynamic> json = response.body.isEmpty
        ? {}
        : jsonDecode(response.body) as Map<String, dynamic>;

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return json;
    }

    if (json['errors'] is Map) {
      final errors = json['errors'] as Map;
      final first = errors.values.first;
      if (first is List && first.isNotEmpty) {
        throw ApiException(first.first.toString());
      }
    }
    throw ApiException(json['message']?.toString() ?? 'Permintaan gagal.');
  }
}
