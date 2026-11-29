
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/models/quiz_model.dart';
import 'package:quizin_app/services/quiz_service.dart';

class ApiQuizService implements QuizService {
  ApiQuizService({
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
  Future<List<QuizModuleModel>> modules(int subjectId) async {
    final response = await _client.get(
      '/subjects/$subjectId/modules',
      token: await _token,
    );

    final data = response['data'] as List<dynamic>;

    return data
        .map((item) => QuizModuleModel.fromJson(
              item as Map<String, dynamic>,
            ))
        .toList();
  }

  @override
  Future<AttemptModel> startAttempt(int moduleId) async {
    final response = await _client.post(
      '/modules/$moduleId/attempts',
      token: await _token,
    );

    return AttemptModel.fromJson(
      response['data'] as Map<String, dynamic>,
    );
  }

  @override
  Future<AnswerResultModel> submitAnswer(
    int attemptId,
    int questionId,
    int optionId,
  ) async {
    final response = await _client.post(
      '/attempts/$attemptId/answers',
      body: {
        'question_id': questionId,
        'option_id': optionId,
      },
      token: await _token,
    );

    return AnswerResultModel.fromJson(
      response['data'] as Map<String, dynamic>,
    );
  }

  @override
  Future<AttemptResultModel> finish(int attemptId) async {
    final response = await _client.post(
      '/attempts/$attemptId/finish',
      token: await _token,
    );

    return AttemptResultModel.fromJson(
      response['data'] as Map<String, dynamic>,
    );
  }

  @override
  Future<List<ReviewItemModel>> review(int attemptId) async {
    final response = await _client.get(
      '/attempts/$attemptId/review',
      token: await _token,
    );

    final data = response['data'] as List<dynamic>;

    return data
        .map((item) => ReviewItemModel.fromJson(
              item as Map<String, dynamic>,
            ))
        .toList();
  }
}
