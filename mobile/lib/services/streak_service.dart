import 'package:quizin_app/models/streak_model.dart';

/// Mengambil ringkasan Daily Streak dari GET /api/checkins/weekly.
///
/// Check-in dicatat melalui POST /api/checkins setelah materi atau kuis selesai.
abstract class StreakService {
  Future<DailyStreakModel> fetchStreak();
}
