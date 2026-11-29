
import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;
import 'package:quizin_app/core/config/app_config.dart';
import 'package:quizin_app/core/network/api_exception.dart';
import 'package:quizin_app/models/user_model.dart';
import 'package:quizin_app/services/auth_service.dart';

class ApiAuthService implements AuthService {
  ApiAuthService({
    http.Client? client,
    FlutterSecureStorage? storage,
  })  : _client = client ?? http.Client(),
        _storage = storage ?? const FlutterSecureStorage();

  final http.Client _client;
  final FlutterSecureStorage _storage;

  static const String _tokenKey = 'auth_token';

  Uri _uri(String endpoint) {
    return Uri.parse('${AppConfig.baseUrl}/$endpoint');
  }

  Map<String, String> get _headers => {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      };

  Future<Map<String, dynamic>> _decodeResponse(
    http.Response response,
  ) async {
    Map<String, dynamic> body = {};

    try {
      final decoded = jsonDecode(response.body);
      if (decoded is Map<String, dynamic>) {
        body = decoded;
      }
    } catch (_) {
      throw ApiException('Respons server tidak valid.');
    }

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return body;
    }

    final errors = body['errors'];
    if (errors is Map && errors.isNotEmpty) {
      final firstError = errors.values.first;
      if (firstError is List && firstError.isNotEmpty) {
        throw ApiException(firstError.first.toString());
      }
    }

    throw ApiException(
      body['message']?.toString() ??
          'Permintaan gagal. Silakan coba lagi.',
    );
  }

  Future<UserModel> _authenticate(
    String endpoint,
    Map<String, dynamic> payload, {
    required bool saveToken,
  }) async {
    try {
      final response = await _client
          .post(
            _uri(endpoint),
            headers: _headers,
            body: jsonEncode(payload),
          )
          .timeout(const Duration(seconds: 20));

      final body = await _decodeResponse(response);

      if (body['user'] is! Map) {
        throw ApiException('Data pengguna tidak ditemukan.');
      }

      final user = UserModel.fromJson(body);

      if (saveToken) {
        final token = body['token']?.toString();

        if (token == null || token.isEmpty) {
          throw ApiException('Token autentikasi tidak ditemukan.');
        }

        await _storage.write(key: _tokenKey, value: token);
      } else {
        // Registrasi berhasil, tetapi pengguna belum login.
        await _storage.delete(key: _tokenKey);
      }

      return user;
    } on ApiException {
      rethrow;
    } catch (_) {
      throw ApiException(
        'Tidak dapat terhubung ke server. Periksa koneksi dan alamat API.',
      );
    }
  }

  @override
  Future<UserModel> register({
    required String name,
    required String email,
    required String password,
  }) {
    return _authenticate(
      'register',
      {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': password,
      },
      saveToken: false,
    );
  }

  @override
  Future<UserModel> login(String email, String password) {
    return _authenticate(
      'login',
      {
        'email': email,
        'password': password,
      },
      saveToken: true,
    );
  }

  @override
  Future<UserModel> me() async {
    try {
      final token = await _storage.read(key: _tokenKey);

      if (token == null || token.isEmpty) {
        throw ApiException('Sesi login tidak ditemukan.');
      }

      final response = await _client
          .get(
            _uri('me'),
            headers: {
              ..._headers,
              'Authorization': 'Bearer $token',
            },
          )
          .timeout(const Duration(seconds: 20));

      final body = await _decodeResponse(response);

      if (body['user'] is! Map) {
        throw ApiException('Data pengguna tidak ditemukan.');
      }

      return UserModel.fromJson(body);
    } on ApiException {
      rethrow;
    } catch (_) {
      throw ApiException('Gagal mengambil data pengguna.');
    }
  }

  @override
  Future<void> logout() async {
    final token = await _storage.read(key: _tokenKey);

    if (token == null || token.isEmpty) {
      await _storage.delete(key: _tokenKey);
      return;
    }

    try {
      final response = await _client
          .post(
            _uri('logout'),
            headers: {
              ..._headers,
              'Authorization': 'Bearer $token',
            },
          )
          .timeout(const Duration(seconds: 20));

      await _decodeResponse(response);
    } catch (_) {
      // Tetap hapus token lokal jika permintaan logout gagal.
    } finally {
      await _storage.delete(key: _tokenKey);
    }
  }
}
