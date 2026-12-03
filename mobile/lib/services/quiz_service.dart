import 'package:quizin_app/models/quiz_model.dart';

/// Kontrak API Laravel untuk modul, sesi kuis, jawaban, hasil, dan pembahasan.
abstract class QuizService {
  Future<List<QuizModuleModel>> modules(int subjectId, {int? materialId});
  Future<AttemptModel> startAttempt(int moduleId);
  Future<AnswerResultModel> submitAnswer(
      int attemptId, int questionId, int optionId);
  Future<AttemptResultModel> finish(int attemptId);
  Future<List<ReviewItemModel>> review(int attemptId);
}
