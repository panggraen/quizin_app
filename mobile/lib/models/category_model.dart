
import 'package:quizin_app/models/json_utils.dart';

class CategoryModel {
  final int id;
  final String name;
  final String slug;
  final String description;
  final bool isActive;
  final int sortOrder;
  final int materialsDone;
  final int materialsTotal;
  final int quizzesTotal;
  final int? subjectsTotal;

  const CategoryModel({
    required this.id,
    required this.name,
    this.slug = '',
    this.description = '',
    this.isActive = true,
    this.sortOrder = 0,
    this.materialsDone = 0,
    this.materialsTotal = 0,
    this.quizzesTotal = 0,
    this.subjectsTotal,
  });

  factory CategoryModel.fromJson(Map<String, dynamic> j) {
    return CategoryModel(
      id: toInt(j['id']),
      name: j['name'] as String? ?? '',
      slug: j['slug'] as String? ?? '',
      description: j['description'] as String? ?? '',
      isActive: toBool(j['is_active']),
      sortOrder: toInt(j['sort_order']),
      materialsDone: toInt(j['materials_done']),
      materialsTotal: toInt(j['materials_total']),
      quizzesTotal: toInt(j['quizzes_total']),
      subjectsTotal: j['subjects_total'] == null
          ? null
          : toInt(j['subjects_total']),
    );
  }
}
