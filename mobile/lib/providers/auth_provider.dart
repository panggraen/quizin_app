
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
      // Login utama melalui Laravel.
      final user = await _service.login(email, password);

      // Sinkronkan pengguna ke MockBackend.
      _mockBackend.setCurrentUser(user);
    });
  }

  Future<bool> register({
    required String name,
    required String email,
    required String password,
  }) {
    return _run(() async {
      // Registrasi tidak otomatis membuat sesi login.
      await _service.register(
        name: name,
        email: email,
        password: password,
      );
    });
  }

  Future<void> logout() async {
    await _service.logout();
    await _mockBackend.logout();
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
