import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/models/streak_model.dart';
import 'package:quizin_app/services/streak_service.dart';

class ApiStreakService implements StreakService {
  ApiStreakService({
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
  Future<DailyStreakModel> fetchStreak() async {
    final response = await _client.get(
      '/checkins/weekly',
      token: await _token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    final days = data['days'] as List<dynamic>? ?? [];
    final checkedDates = days
        .map((item) => Map<String, dynamic>.from(item as Map))
        .where((day) => day['is_checked_in'] == true)
        .map((day) => day['date'])
        .toList();
    return DailyStreakModel.fromJson({
      ...data,
      'checked_dates': checkedDates,
    });
  }
}
