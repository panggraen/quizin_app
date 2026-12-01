import 'package:quizin_app/models/streak_model.dart';

/// Mengambil ringkasan Daily Streak dari GET /api/daily-streak.
///
/// Check-in dicatat otomatis oleh backend ketika pengguna
/// berhasil menyelesaikan materi atau kuis.
abstract class StreakService {
  Future<DailyStreakModel> fetchStreak();
}