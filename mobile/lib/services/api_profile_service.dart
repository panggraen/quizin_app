
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/models/leaderboard_model.dart';
import 'package:quizin_app/models/progress_model.dart';
import 'package:quizin_app/models/user_model.dart';
import 'package:quizin_app/services/profile_service.dart';

class ApiProfileService implements ProfileService {
  ApiProfileService({
    ApiClient? client,
    FlutterSecureStorage? storage,
    ProfileService? fallback,
  })  : _client = client ?? ApiClient(),
        _storage = storage ?? const FlutterSecureStorage(),
        _fallback = fallback;

  final ApiClient _client;
  final FlutterSecureStorage _storage;
  final ProfileService? _fallback;

  Future<String> get _token async {
    final token = await _storage.read(key: 'auth_token');

    if (token == null || token.isEmpty) {
      throw Exception('Silakan login terlebih dahulu.');
    }

    return token;
  }

  @override
  Future<UserModel> profile() async {
    final response = await _client.get(
      '/profile',
      token: await _token,
    );

    return UserModel.fromJson(response);
  }

  @override
  Future<ProgressModel> progress() async {
    final response = await _client.get(
      '/progress',
      token: await _token,
    );

    return ProgressModel.fromJson(response);
  }

  @override
  Future<UserModel> updateName(String name) {
    final fallback = _fallback;

    if (fallback == null) {
      throw UnsupportedError('Fitur update nama belum tersedia.');
    }

    return fallback.updateName(name);
  }

  @override
  Future<List<LeaderboardEntryModel>> leaderboard() {
    final fallback = _fallback;

    if (fallback == null) {
      throw UnsupportedError('Fitur leaderboard belum tersedia.');
    }

    return fallback.leaderboard();
  }
}