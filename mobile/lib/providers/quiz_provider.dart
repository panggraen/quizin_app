import 'package:flutter/foundation.dart';
import 'package:quizin_app/core/network/api_exception.dart';
import 'package:quizin_app/models/question_model.dart';
import 'package:quizin_app/models/quiz_model.dart';
import 'package:quizin_app/services/quiz_service.dart';

class QuizProvider extends ChangeNotifier {
  QuizProvider(this._service);
  final QuizService _service;

  AttemptModel? attempt;
  int index = 0;
  int? selectedOptionId;
  AnswerResultModel? lastResult;

  /// Hasil tiap soal pada sesi ini: true = benar, false = salah, null = belum dijawab.
  List<bool?> outcomes = [];
  AttemptResultModel? result;
  bool submitting = false;
  String? error;

  QuestionModel get currentQuestion => attempt!.questions[index];
  bool get isLast =>
      attempt != null &&
      !attempt!.questions
          .skip(index + 1)
          .any((question) => question.selectedOptionId == null);

  Future<List<QuizModuleModel>> modules(int subjectId, {int? materialId}) =>
      _service.modules(subjectId, materialId: materialId);
  Future<List<ReviewItemModel>> review(int attemptId) =>
      _service.review(attemptId);

  Future<void> start(int moduleId) async {
    attempt = await _service.startAttempt(moduleId);
    outcomes = [
      for (final question in attempt!.questions)
        question.selectedOptionId == null ? null : question.isCorrect,
    ];
    index = attempt!.questions
        .indexWhere((question) => question.selectedOptionId == null);
    if (index < 0) index = 0;
    selectedOptionId = currentQuestion.selectedOptionId;
    lastResult = null;
    result = null;
    error = null;
    notifyListeners();
  }

  /// Kirim jawaban ke server. Jawaban terkunci setelah dikirim.
  Future<bool> answer(int optionId) async {
    if (submitting || lastResult != null || attempt == null) return false;
    submitting = true;
    selectedOptionId = optionId;
    error = null;
    notifyListeners();
    try {
      lastResult = await _service.submitAnswer(
          attempt!.attemptId, currentQuestion.id, optionId);
      outcomes[index] = lastResult!.isCorrect;
      return true;
    } catch (e, stackTrace) {
      debugPrint('ERROR QUIZ ANSWER: $e');
      debugPrintStack(stackTrace: stackTrace);
      selectedOptionId = null;
      error = errorMessage(e);
      return false;
    } finally {
      submitting = false;
      notifyListeners();
    }
  }

  void next() {
    if (attempt == null || isLast) return;
    final nextIndex = attempt!.questions.indexWhere(
      (question) => question.selectedOptionId == null,
      index + 1,
    );
    if (nextIndex < 0) return;
    index = nextIndex;
    selectedOptionId = currentQuestion.selectedOptionId;
    lastResult = null;
    notifyListeners();
  }

  Future<bool> finish() async {
    if (attempt == null || submitting) return false;
    submitting = true;
    error = null;
    notifyListeners();
    try {
      result = await _service.finish(attempt!.attemptId);
      return true;
    } catch (e, stackTrace) {
      debugPrint('ERROR QUIZ FINISH: $e');
      debugPrintStack(stackTrace: stackTrace);
      error = errorMessage(e);
      return false;
    } finally {
      submitting = false;
      notifyListeners();
    }
  }
}
