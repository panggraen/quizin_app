import 'package:flutter/foundation.dart';
import 'package:quizin_app/models/streak_model.dart';
import 'package:quizin_app/services/streak_service.dart';

enum StreakStatus {
  loading,
  ready,
  unavailable,
  error,
}

class StreakProvider extends ChangeNotifier {
  StreakProvider([this._service])
      : status = _service == null
            ? StreakStatus.unavailable
            : StreakStatus.loading;

  final StreakService? _service;

  StreakStatus status;
  DailyStreakModel? data;

  bool _inFlight = false;

  bool get isAvailable => _service != null;

  /// Mengambil data streak asli dari server.
  Future<void> load() async {
    final service = _service;

    if (service == null || _inFlight) return;

    _inFlight = true;

    if (data == null) {
      status = StreakStatus.loading;
      notifyListeners();
    }

    try {
      data = await service.fetchStreak();
      status = StreakStatus.ready;
    } catch (_) {
      status = data == null
          ? StreakStatus.error
          : StreakStatus.ready;
    } finally {
      _inFlight = false;
    }

    notifyListeners();
  }

  /// Membersihkan data ketika pengguna logout.
  void clear() {
    data = null;
    status = _service == null
        ? StreakStatus.unavailable
        : StreakStatus.loading;

    notifyListeners();
  }
}