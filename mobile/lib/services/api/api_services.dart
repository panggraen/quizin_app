import 'package:quizin_app/models/category_model.dart';
import 'package:quizin_app/models/character_model.dart';
import 'package:quizin_app/models/leaderboard_model.dart';
import 'package:quizin_app/models/material_model.dart';
import 'package:quizin_app/models/progress_model.dart';
import 'package:quizin_app/models/question_model.dart';
import 'package:quizin_app/models/quiz_model.dart';
import 'package:quizin_app/models/subject_model.dart';
import 'package:quizin_app/models/user_model.dart';
import 'package:quizin_app/services/api/api_client.dart';
import 'package:quizin_app/services/auth_service.dart';
import 'package:quizin_app/services/material_service.dart';
import 'package:quizin_app/services/profile_service.dart';
import 'package:quizin_app/services/quiz_service.dart';
import 'package:quizin_app/services/shop_service.dart';

class ApiAuthService implements AuthService {
  final ApiClient _api = ApiClient.instance;

  @override
  Future<UserModel> login(String email, String password) async {
    final json = await _api.post('/login', {
      'email': email,
      'password': password,
    });
    await _api.setToken(json['token']?.toString());
    return _authUser(json);
  }

  @override
  Future<UserModel> register({
    required String name,
    required String email,
    required String password,
  }) async {
    final json = await _api.post('/register', {
      'name': name,
      'email': email,
      'password': password,
      'password_confirmation': password,
    });
    await _api.setToken(json['token']?.toString());
    return _authUser(json);
  }

  @override
  Future<void> logout() async {
    try {
      await _api.post('/logout');
    } finally {
      await _api.setToken(null);
    }
  }

  @override
  Future<UserModel> me() async {
    final json = await _api.get('/me');
    final user = Map<String, dynamic>.from(json['user'] as Map);
    final stats = user['stats'] is Map
        ? Map<String, dynamic>.from(user['stats'] as Map)
        : <String, dynamic>{};
    return UserModel(
      id: user['id'] as int,
      name: user['name']?.toString() ?? '',
      email: user['email']?.toString() ?? '',
      phone: '',
      totalXp: (stats['total_xp'] as num?)?.toInt() ?? 0,
      coins: (stats['coin_balance'] as num?)?.toInt() ?? 0,
      level: (stats['level'] as num?)?.toInt() ?? 1,
      activeCharacterId: (stats['active_character_id'] as num?)?.toInt() ?? 0,
      materialsCompleted: 0,
      modulesCompleted: 0,
    );
  }

  UserModel _authUser(Map<String, dynamic> json) {
    final user = Map<String, dynamic>.from(json['user'] as Map);
    final stats = user['stats'] is Map
        ? Map<String, dynamic>.from(user['stats'] as Map)
        : <String, dynamic>{};
    final totalXp = (stats['total_xp'] as num?)?.toInt() ?? 0;
    return UserModel(
      id: user['id'] as int,
      name: user['name']?.toString() ?? '',
      email: user['email']?.toString() ?? '',
      phone: '',
      totalXp: totalXp,
      coins: (stats['coin_balance'] as num?)?.toInt() ?? 0,
      level: (stats['level'] as num?)?.toInt() ?? 1,
      activeCharacterId: (stats['active_character_id'] as num?)?.toInt() ?? 0,
      materialsCompleted: 0,
      modulesCompleted: 0,
    );
  }
}

class ApiContentService implements ContentService {
  final ApiClient _api = ApiClient.instance;

  @override
  Future<List<CategoryModel>> categories() async {
    final json = await _api.get('/categories');
    final rows = (json['data'] as List).cast<Map>();
    final summary = await _api.get('/me/material-progress');
    final summaryRows =
        ((summary['data'] as Map)['categories'] as List).cast<Map>();
    final totals = {
      for (final row in summaryRows) (row['category_id'] as num).toInt(): row,
    };
    return rows.map((row) {
      final id = (row['id'] as num).toInt();
      final total = totals[id];
      return CategoryModel(
        id: id,
        name: row['name']?.toString() ?? '',
        materialsDone: (total?['completed_materials'] as num?)?.toInt() ?? 0,
        materialsTotal: (total?['total_materials'] as num?)?.toInt() ?? 0,
      );
    }).toList();
  }

  @override
  Future<List<SubjectModel>> subjects(int categoryId) async {
    final json = await _api.get('/categories/$categoryId/subjects');
    final rows = (json['data'] as List).cast<Map>();
    final result = <SubjectModel>[];
    for (final row in rows) {
      final id = (row['id'] as num).toInt();
      final materialsJson = await _api.get('/subjects/$id/materials');
      final materials = (materialsJson['data'] as List);
      var done = 0;
      for (final material in materials.cast<Map>()) {
        final progress = await _api
            .get('/materials/${(material['id'] as num).toInt()}/progress');
        if (progress['is_completed'] == true) done++;
      }
      result.add(SubjectModel(
        id: id,
        categoryId: categoryId,
        name: row['name']?.toString() ?? '',
        materialsDone: done,
        materialsTotal: materials.length,
      ));
    }
    return result;
  }

  @override
  Future<List<MaterialModel>> materials(int subjectId) async {
    final json = await _api.get('/subjects/$subjectId/materials');
    final rows = (json['data'] as List).cast<Map>();
    final result = <MaterialModel>[];
    for (final row in rows) {
      final id = (row['id'] as num).toInt();
      final progress = await _api.get('/materials/$id/progress');
      result.add(MaterialModel(
        id: id,
        subjectId: (row['subject_id'] as num).toInt(),
        title: row['title']?.toString() ?? '',
        content: row['summary']?.toString() ?? '',
        isCompleted: progress['is_completed'] == true,
      ));
    }
    return result;
  }

  @override
  Future<MaterialModel> material(int materialId) async {
    final json = await _api.get('/materials/$materialId');
    final row = Map<String, dynamic>.from(json['data'] as Map);
    final progress = await _api.get('/materials/$materialId/progress');
    return MaterialModel(
      id: (row['id'] as num).toInt(),
      subjectId: (row['subject_id'] as num).toInt(),
      title: row['title']?.toString() ?? '',
      content: row['content']?.toString() ?? row['summary']?.toString() ?? '',
      isCompleted: progress['is_completed'] == true,
    );
  }

  @override
  Future<MaterialCompletionModel> completeMaterial(int materialId) async {
    final json = await _api.post('/materials/$materialId/complete');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    return MaterialCompletionModel(
      xpAwarded: (data['xp_awarded'] as num?)?.toInt() ?? 0,
      alreadyCompleted: data['already_completed'] == true,
    );
  }
}

class ApiProfileService implements ProfileService {
  final ApiClient _api = ApiClient.instance;

  @override
  Future<UserModel> profile() async {
    final json = await _api.get('/profile');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    final user = Map<String, dynamic>.from(data['user'] as Map);
    final stats = Map<String, dynamic>.from(data['stats'] as Map);
    final learning =
        Map<String, dynamic>.from(data['learning_progress'] as Map);
    final active = data['active_character'] is Map
        ? Map<String, dynamic>.from(data['active_character'] as Map)
        : null;
    final totalXp = (stats['total_xp'] as num).toInt();
    return UserModel(
      id: (user['id'] as num).toInt(),
      name: user['name']?.toString() ?? '',
      email: user['email']?.toString() ?? '',
      phone: '',
      totalXp: totalXp,
      coins: (stats['coin_balance'] as num).toInt(),
      level: (stats['level'] as num).toInt(),
      activeCharacterId: (active?['id'] as num?)?.toInt() ?? 0,
      materialsCompleted: (learning['completed_materials'] as num).toInt(),
      modulesCompleted: (learning['completed_modules'] as num).toInt(),
    );
  }

  @override
  Future<UserModel> updateName(String name) async {
    await _api.patch('/profile', {'name': name});
    return profile();
  }

  @override
  Future<List<LeaderboardEntryModel>> leaderboard() async {
    final json = await _api.get('/leaderboard');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    final rows = (data['leaderboard'] as List).cast<Map>();
    return rows
        .map((row) => LeaderboardEntryModel(
              rank: (row['rank'] as num).toInt(),
              userId: (row['user_id'] as num).toInt(),
              name: row['name']?.toString() ?? '',
              level: (row['level'] as num).toInt(),
              totalXp: (row['total_xp'] as num).toInt(),
              characterId: 0,
              isMe: row['is_me'] == true,
            ))
        .toList();
  }

  @override
  Future<ProgressModel> progress() async {
    final profileJson = await _api.get('/profile');
    final badgeJson = await _api.get('/badges');
    final profileData = Map<String, dynamic>.from(profileJson['data'] as Map);
    final stats = Map<String, dynamic>.from(profileData['stats'] as Map);
    final badgeData = Map<String, dynamic>.from(badgeJson['data'] as Map);
    final badges = (badgeData['badges'] as List).cast<Map>();
    return ProgressModel(
      totalXp: (stats['total_xp'] as num).toInt(),
      totalCoins: (stats['coin_balance'] as num).toInt(),
      items: const [],
      badges: badges
          .map((row) => BadgeModel(
                id: (row['id'] as num).toInt(),
                name: row['name']?.toString() ?? '',
                description: row['description']?.toString() ?? '',
                requiredModules: (row['required_modules'] as num).toInt(),
                isEarned: row['is_earned'] == true,
              ))
          .toList(),
    );
  }
}

class ApiQuizService implements QuizService {
  final ApiClient _api = ApiClient.instance;

  @override
  Future<List<QuizModuleModel>> modules(
    int subjectId, {
    int? materialId,
  }) async {
    final materials = await _api.get('/subjects/$subjectId/materials');
    final rows = (materials['data'] as List).cast<Map>();
    if (rows.isEmpty) return [];
    final selectedMaterialId = materialId ?? (rows.first['id'] as num).toInt();
    final json = await _api.get('/materials/$selectedMaterialId/quiz-modules');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    final modules = (data['modules'] as List).cast<Map>();
    return modules.map((row) {
      final isCompleted = row['is_completed'] == true;
      final isUnlocked = row['is_unlocked'] == true;
      return QuizModuleModel(
        id: (row['id'] as num).toInt(),
        subjectId: subjectId,
        materialId: selectedMaterialId,
        moduleNumber: (row['module_number'] as num).toInt(),
        title: row['title']?.toString() ?? '',
        status: isCompleted
            ? 'completed'
            : isUnlocked
                ? 'available'
                : 'locked',
        bestScore: (row['best_score'] as num?)?.toInt(),
      );
    }).toList();
  }

  @override
  Future<AttemptModel> startAttempt(int moduleId) async {
    final json = await _api.post('/quiz-modules/$moduleId/start');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    final questions = (data['questions'] as List).cast<Map>();
    return AttemptModel(
      attemptId: (data['attempt_id'] as num).toInt(),
      questions: questions
          .map((row) => QuestionModel(
                id: (row['id'] as num).toInt(),
                number: (row['question_number'] as num).toInt(),
                text: row['question_text']?.toString() ?? '',
                options: (row['options'] as List)
                    .cast<Map>()
                    .map((option) => OptionModel(
                          id: (option['id'] as num).toInt(),
                          label: option['label']?.toString() ?? '',
                          text: option['text']?.toString() ?? '',
                        ))
                    .toList(),
              ))
          .toList(),
    );
  }

  @override
  Future<AnswerResultModel> submitAnswer(
      int attemptId, int questionId, int optionId) async {
    final json = await _api.post('/quiz-attempts/$attemptId/answers', {
      'question_id': questionId,
      'question_option_id': optionId,
    });
    final data = Map<String, dynamic>.from(json['data'] as Map);
    final correct = Map<String, dynamic>.from(data['correct_option'] as Map);
    return AnswerResultModel(
      isCorrect: data['is_correct'] == true,
      correctOptionId: (correct['id'] as num).toInt(),
      explanation: data['explanation']?.toString() ?? '',
    );
  }

  @override
  Future<AttemptResultModel> finish(int attemptId) async {
    final json = await _api.get('/quiz-attempts/$attemptId/result');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    return AttemptResultModel(
      attemptId: (data['attempt_id'] as num).toInt(),
      correctCount: (data['correct_answers'] as num).toInt(),
      totalQuestions: (data['total_questions'] as num).toInt(),
      scorePercent: (data['score'] as num).toInt(),
      xpAwarded: (data['xp_awarded'] as num).toInt(),
      coinsAwarded: (data['coins_awarded'] as num).toInt(),
      rewardGiven: data['is_first_completion'] == true,
    );
  }

  @override
  Future<List<ReviewItemModel>> review(int attemptId) async {
    final json = await _api.get('/quiz-attempts/$attemptId/review');
    final data = Map<String, dynamic>.from(json['data'] as Map);
    final rows = (data['questions'] as List).cast<Map>();
    return rows.map((row) {
      final selected =
          row['selected_option'] is Map ? row['selected_option'] as Map : null;
      final correct =
          row['correct_option'] is Map ? row['correct_option'] as Map : null;
      final options = <ReviewOptionModel>[];
      return ReviewItemModel(
        number: (row['question_number'] as num).toInt(),
        question: row['question_text']?.toString() ?? '',
        userAnswer: selected?['text']?.toString() ?? '',
        correctAnswer: correct?['text']?.toString() ?? '',
        isCorrect: row['is_correct'] == true,
        explanation: row['explanation']?.toString() ?? '',
        options: options,
      );
    }).toList();
  }
}

class ApiShopService implements ShopService {
  final ApiClient _api = ApiClient.instance;

  @override
  Future<List<CharacterModel>> characters() async {
    final json = await _api.get('/characters');
    final rows = (json['data'] as List).cast<Map>();
    return rows
        .map((row) => CharacterModel(
              id: (row['id'] as num).toInt(),
              name: row['name']?.toString() ?? '',
              description: row['description']?.toString() ?? '',
              priceCoins: (row['price_coins'] as num).toInt(),
              isDefault: row['is_default'] == true,
              isOwned: row['is_owned'] == true,
              isActive: row['is_active'] == true,
            ))
        .toList();
  }

  @override
  Future<CharacterModel> purchase(int characterId) async {
    await _api.post('/characters/$characterId/purchase');
    final owned =
        (await characters()).firstWhere((item) => item.id == characterId);
    return owned;
  }

  @override
  Future<void> setActiveCharacter(int characterId) async {
    await _api.post('/characters/$characterId/activate');
  }
}
