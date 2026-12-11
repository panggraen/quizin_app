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
  })  : _client = client ?? ApiClient(),
        _storage = storage ?? const FlutterSecureStorage();

  final ApiClient _client;
  final FlutterSecureStorage _storage;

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
    final data = Map<String, dynamic>.from(response['data'] as Map);
    final user = Map<String, dynamic>.from(data['user'] as Map);
    final stats = Map<String, dynamic>.from(data['stats'] as Map);
    final progress =
        Map<String, dynamic>.from(data['learning_progress'] as Map);
    final activeCharacter = data['active_character'] is Map
        ? Map<String, dynamic>.from(data['active_character'] as Map)
        : null;
    return UserModel(
      id: _asInt(user['id']),
      name: user['name']?.toString() ?? '',
      email: user['email']?.toString() ?? '',
      totalXp: _asInt(stats['total_xp']),
      coins: _asInt(stats['coin_balance']),
      level: _asInt(stats['level']),
      activeCharacterId:
          _asInt(activeCharacter?['id'] ?? stats['active_character_id']),
      materialsCompleted: _asInt(progress['completed_materials']),
      modulesCompleted: _asInt(progress['completed_modules']),
    );
  }

  @override
  Future<ProgressModel> progress() async {
    final token = await _token;
    final profileResponse = await _client.get('/profile', token: token);
    final profileData =
        Map<String, dynamic>.from(profileResponse['data'] as Map);
    final stats = Map<String, dynamic>.from(profileData['stats'] as Map);

    final historyResponse = await _client.get('/progress', token: token);
    final historyData =
        Map<String, dynamic>.from(historyResponse['data'] as Map);
    final items = (historyData['items'] as List<dynamic>? ?? [])
        .map((item) =>
            ProgressItemModel.fromJson(Map<String, dynamic>.from(item as Map)))
        .toList();

    final badgesResponse = await _client.get('/badges', token: token);
    final badgesData = Map<String, dynamic>.from(badgesResponse['data'] as Map);
    final badges = (badgesData['badges'] as List<dynamic>? ?? [])
        .map((item) =>
            BadgeModel.fromJson(Map<String, dynamic>.from(item as Map)))
        .toList();

    return ProgressModel(
      totalXp: _asInt(stats['total_xp']),
      totalCoins: _asInt(stats['coin_balance']),
      items: items,
      badges: badges,
    );
  }

  @override
  Future<UserModel> updateName(String name) async {
    await _client.patch(
      '/profile',
      body: {'name': name},
      token: await _token,
    );
    return profile();
  }

  @override
  Future<List<LeaderboardEntryModel>> leaderboard() async {
    final response = await _client.get(
      '/leaderboard',
      token: await _token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    return (data['leaderboard'] as List<dynamic>? ?? []).map((item) {
      final row = Map<String, dynamic>.from(item as Map);
      return LeaderboardEntryModel(
        rank: _asInt(row['rank']),
        userId: _asInt(row['user_id']),
        name: row['name']?.toString() ?? '',
        level: _asInt(row['level']),
        totalXp: _asInt(row['total_xp']),
        characterId: _asInt(row['character_id']),
        isMe: row['is_me'] == true,
      );
    }).toList();
  }

  int _asInt(dynamic value) =>
      value is num ? value.toInt() : int.tryParse('$value') ?? 0;
}
