
import 'package:quizin_app/models/json_utils.dart';

class SubjectModel {
  final int id;
  final int categoryId;
  final String name;
  final String slug;
  final String description;
  final bool isActive;
  final int sortOrder;
  final int materialsDone;
  final int materialsTotal;

  const SubjectModel({
    required this.id,
    required this.categoryId,
    required this.name,
    this.slug = '',
    this.description = '',
    this.isActive = true,
    this.sortOrder = 0,
    this.materialsDone = 0,
    this.materialsTotal = 0,
  });

  factory SubjectModel.fromJson(Map<String, dynamic> j) {
    return SubjectModel(
      id: toInt(j['id']),
      categoryId: toInt(j['category_id']),
      name: j['name'] as String? ?? '',
      slug: j['slug'] as String? ?? '',
      description: j['description'] as String? ?? '',
      isActive: toBool(j['is_active']),
      sortOrder: toInt(j['sort_order']),
      materialsDone: toInt(j['materials_done']),
      materialsTotal: toInt(j['materials_total']),
    );
  }
}
