import 'package:quizin_app/models/json_utils.dart';

class MaterialModel {
  final int id;
  final int subjectId;
  final String title;
  final String slug;
  final String summary;
  final String content;
  final String? imageUrl;
  final int sortOrder;
  final bool isPublished;
  final bool isCompleted;

  const MaterialModel({
    required this.id,
    required this.subjectId,
    required this.title,
    this.slug = '',
    this.summary = '',
    this.content = '',
    this.imageUrl,
    this.sortOrder = 0,
    this.isPublished = true,
    this.isCompleted = false,
  });

  factory MaterialModel.fromJson(Map<String, dynamic> j) {
    return MaterialModel(
      id: toInt(j['id']),
      subjectId: toInt(j['subject_id']),
      title: j['title'] as String? ?? '',
      slug: j['slug'] as String? ?? '',
      summary: j['summary'] as String? ?? '',
      content: j['content'] as String? ?? '',
      imageUrl: (j['image_url'] as String?)?.trim().isNotEmpty == true
          ? (j['image_url'] as String).trim()
          : null,
      sortOrder: toInt(j['sort_order']),
      isPublished: toBool(j['is_published']),
      isCompleted: toBool(j['is_completed']),
    );
  }
}

class MaterialCompletionModel {
  final int materialId;
  final bool isCompleted;
  final int xpAwarded;
  final int coinsAwarded;
  final bool alreadyCompleted;
  final String? completedAt;
  final bool checkInRecorded;
  final String? checkInError;

  const MaterialCompletionModel({
    this.materialId = 0,
    this.isCompleted = false,
    this.xpAwarded = 0,
    this.coinsAwarded = 0,
    this.alreadyCompleted = false,
    this.completedAt,
    this.checkInRecorded = false,
    this.checkInError,
  });

  factory MaterialCompletionModel.fromJson(Map<String, dynamic> j) {
    final data = j['data'] is Map ? Map<String, dynamic>.from(j['data']) : j;

    return MaterialCompletionModel(
      materialId: toInt(data['material_id']),
      isCompleted: toBool(data['is_completed']),
      xpAwarded: toInt(data['xp_awarded']),
      coinsAwarded: toInt(data['coins_awarded']),
      alreadyCompleted: toBool(data['already_completed']),
      completedAt: data['completed_at'] as String?,
      checkInRecorded: toBool(data['check_in_recorded']),
      checkInError: data['check_in_error'] as String?,
    );
  }
}
