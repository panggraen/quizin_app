import 'package:quizin_app/models/user_model.dart';

abstract class AuthService {
  Future<UserModel> login(String email, String password);

  Future<UserModel> register({
    required String name,
    required String email,
    required String password,
  });

  Future<void> logout();

  Future<UserModel> me();
}