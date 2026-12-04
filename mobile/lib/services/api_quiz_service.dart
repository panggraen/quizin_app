import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/core/network/api_exception.dart';
import 'package:quizin_app/models/question_model.dart';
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
  Future<List<QuizModuleModel>> modules(
    int subjectId, {
    int? materialId,
  }) async {
    final token = await _token;
    final selectedMaterialId =
        materialId ?? await _firstMaterialId(subjectId, token);
    if (selectedMaterialId == null) return [];

    final response = await _client.get(
      '/materials/$selectedMaterialId/quiz-modules',
      token: token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    final modules = data['modules'] as List<dynamic>? ?? [];

    return modules.map((item) {
      final row = Map<String, dynamic>.from(item as Map);
      final isCompleted = row['is_completed'] == true;
      final isUnlocked = row['is_unlocked'] == true;
      return QuizModuleModel(
        id: _asInt(row['id']),
        subjectId: subjectId,
        materialId: selectedMaterialId,
        moduleNumber: _asInt(row['module_number']),
        title: row['title']?.toString() ?? '',
        status: isCompleted
            ? 'completed'
            : isUnlocked
                ? 'available'
                : 'locked',
        bestScore: row['best_score'] == null ? null : _asInt(row['best_score']),
      );
    }).toList();
  }

  Future<int?> _firstMaterialId(int subjectId, String token) async {
    final response = await _client.get(
      '/subjects/$subjectId/materials',
      token: token,
    );
    final rows = response['data'] as List<dynamic>? ?? [];
    if (rows.isEmpty) return null;
    final first = Map<String, dynamic>.from(rows.first as Map);
    return _asInt(first['id']);
  }

  @override
  Future<AttemptModel> startAttempt(int moduleId) async {
    final response = await _client.post(
      '/quiz-modules/$moduleId/start',
      token: await _token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    return AttemptModel(
      attemptId: _asInt(data['attempt_id']),
      questions: (data['questions'] as List<dynamic>? ?? []).map((item) {
        final row = Map<String, dynamic>.from(item as Map);
        return QuestionModel(
          id: _asInt(row['id']),
          number: _asInt(row['question_number']),
          text: row['question_text']?.toString() ?? '',
          selectedOptionId: row['selected_option_id'] == null
              ? null
              : _asInt(row['selected_option_id']),
          isCorrect:
              row['is_correct'] == null ? null : row['is_correct'] == true,
          options: (row['options'] as List<dynamic>? ?? []).map((option) {
            final value = Map<String, dynamic>.from(option as Map);
            return OptionModel(
              id: _asInt(value['id']),
              label: value['label']?.toString() ?? '',
              text: value['text']?.toString() ?? '',
            );
          }).toList(),
        );
      }).toList(),
    );
  }

  @override
  Future<AnswerResultModel> submitAnswer(
    int attemptId,
    int questionId,
    int optionId,
  ) async {
    final response = await _client.post(
      '/quiz-attempts/$attemptId/answers',
      body: {
        'question_id': questionId,
        'question_option_id': optionId,
      },
      token: await _token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    final correct = Map<String, dynamic>.from(data['correct_option'] as Map);
    return AnswerResultModel(
      isCorrect: data['is_correct'] == true,
      correctOptionId: _asInt(correct['id']),
      explanation: data['explanation']?.toString() ?? '',
      chosenExplanation: data['chosen_explanation']?.toString() ?? '',
    );
  }

  @override
  Future<AttemptResultModel> finish(int attemptId) async {
    final token = await _token;
    final response = await _client.get(
      '/quiz-attempts/$attemptId/result',
      token: token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    var checkInRecorded = false;
    String? checkInError;
    try {
      final checkInResponse = await _client.post(
        '/checkins',
        token: token,
      );
      final checkInData =
          Map<String, dynamic>.from(checkInResponse['data'] as Map);
      checkInRecorded = checkInData['already_checked_in'] != true;
    } catch (error, stackTrace) {
      debugPrint('ERROR QUIZ CHECK-IN: $error');
      debugPrintStack(stackTrace: stackTrace);
      checkInError = error is ApiException
          ? error.message
          : 'Check-in harian gagal disimpan.';
    }

    return AttemptResultModel(
      attemptId: _asInt(data['attempt_id']),
      correctCount: _asInt(data['correct_answers']),
      totalQuestions: _asInt(data['total_questions']),
      scorePercent: _asInt(data['score']),
      xpAwarded: _asInt(data['xp_awarded']),
      coinsAwarded: _asInt(data['coins_awarded']),
      rewardGiven: data['is_first_completion'] == true,
      checkInRecorded: checkInRecorded,
      checkInError: checkInError,
    );
  }

  @override
  Future<List<ReviewItemModel>> review(int attemptId) async {
    final response = await _client.get(
      '/quiz-attempts/$attemptId/review',
      token: await _token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    final rows = data['questions'] as List<dynamic>? ?? [];
    return rows.map((item) {
      final row = Map<String, dynamic>.from(item as Map);
      final selected = row['selected_option'] is Map
          ? Map<String, dynamic>.from(row['selected_option'] as Map)
          : null;
      final correct = row['correct_option'] is Map
          ? Map<String, dynamic>.from(row['correct_option'] as Map)
          : null;
      return ReviewItemModel(
        number: _asInt(row['question_number']),
        question: row['question_text']?.toString() ?? '',
        userAnswer: selected?['text']?.toString() ?? '',
        correctAnswer: correct?['text']?.toString() ?? '',
        isCorrect: row['is_correct'] == true,
        explanation: row['explanation']?.toString() ?? '',
        options: (row['options'] as List<dynamic>? ?? []).map((item) {
          final option = Map<String, dynamic>.from(item as Map);
          return ReviewOptionModel(
            label: option['label']?.toString() ?? '',
            text: option['text']?.toString() ?? '',
            isCorrect: option['is_correct'] == true,
            isChosen: option['is_chosen'] == true,
            reason: option['reason']?.toString() ?? '',
          );
        }).toList(),
      );
    }).toList();
  }

  int _asInt(dynamic value) =>
      value is num ? value.toInt() : int.tryParse('$value') ?? 0;
}
