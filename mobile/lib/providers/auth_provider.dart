import 'package:flutter/foundation.dart';
import 'package:quizin_app/core/network/api_exception.dart';
import 'package:quizin_app/services/auth_service.dart';
import 'package:quizin_app/services/mock/mock_backend.dart';

class AuthProvider extends ChangeNotifier {
  AuthProvider(this._service, this._mockBackend);

  final AuthService _service;
  final MockBackend _mockBackend;

  bool loading = false;
  String? error;

  Future<bool> login(String email, String password) async {
    return _run(() async {
      final user = await _service.login(email, password);
      _mockBackend.setCurrentUser(user);
    });
  }

  Future<bool> register({
    required String name,
    required String email,
    required String password,
  }) {
    return _run(() async {
      await _service.register(
        name: name,
        email: email,
        password: password,
      );
    });
  }

  // Memulihkan sesi login saat aplikasi dibuka atau di-refresh.
  Future<bool> restoreSession() async {
    loading = true;
    error = null;
    notifyListeners();

    try {
      final user = await _service.me();
      _mockBackend.setCurrentUser(user);
      return true;
    } catch (_) {
      // Jika sesi tidak dapat dipulihkan, arahkan ke login.
      // Token lokal tidak dihapus agar gangguan jaringan
      // sementara tidak langsung menghilangkan sesi.
      await _mockBackend.logout();
      return false;
    } finally {
      loading = false;
      notifyListeners();
    }
  }

  Future<void> logout() async {
    try {
      await _service.logout();
    } finally {
      await _mockBackend.logout();
    }
  }

  Future<bool> _run(Future<void> Function() action) async {
    loading = true;
    error = null;
    notifyListeners();

    try {
      await action();
      return true;
    } catch (e) {
      error = errorMessage(e);
      return false;
    } finally {
      loading = false;
      notifyListeners();
    }
  }
}
