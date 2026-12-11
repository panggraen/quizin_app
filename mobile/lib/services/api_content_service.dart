import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/core/network/api_exception.dart';
import 'package:quizin_app/models/category_model.dart';
import 'package:quizin_app/models/material_model.dart';
import 'package:quizin_app/models/subject_model.dart';
import 'package:quizin_app/services/material_service.dart';
import 'package:flutter/foundation.dart';

class ApiContentService implements ContentService {
  ApiContentService({
    ApiClient? client,
    FlutterSecureStorage? storage,
  })  : _client = client ?? ApiClient(),
        _storage = storage ?? const FlutterSecureStorage();

  final ApiClient _client;
  final FlutterSecureStorage _storage;

  Future<String?> get _token => _storage.read(key: 'auth_token');

  @override
  Future<List<CategoryModel>> categories() async {
    final response = await _client.get('/categories');
    final data = response['data'] as List? ?? [];

    final categories = data
        .map((item) => CategoryModel.fromJson(
              Map<String, dynamic>.from(item),
            ))
        .toList();

    debugPrint('===== DATA KATEGORI DARI API =====');

    for (final category in categories) {
      debugPrint(
        '${category.name}: ${category.materialsTotal} materi',
      );
    }

    return categories;
  }

  @override
  Future<List<SubjectModel>> subjects(int categoryId) async {
    final response = await _client.get('/categories/$categoryId/subjects');

    final data = response['data'] as List? ?? [];

    final subjects = data
        .map((item) => SubjectModel.fromJson(
              Map<String, dynamic>.from(item),
            ))
        .toList();

    debugPrint('DATA SUBJECT DARI API:');
    for (final subject in subjects) {
      debugPrint(
        '${subject.name} = ${subject.materialsTotal} materi',
      );
    }

    return subjects;
  }

  @override
  Future<List<MaterialModel>> materials(int subjectId) async {
    final token = await _token;

    final response = await _client.get(
      '/subjects/$subjectId/materials',
      token: token,
    );

    final data = response['data'] as List? ?? [];
    return Future.wait(data.map((item) async {
      final material = Map<String, dynamic>.from(item as Map);
      final materialId = (material['id'] as num).toInt();
      final progress = await _client.get(
        '/materials/$materialId/progress',
        token: token,
      );
      material['is_completed'] = progress['is_completed'] == true;
      return MaterialModel.fromJson(material);
    }));
  }

  @override
  Future<MaterialModel> material(int materialId) async {
    final token = await _token;

    final response = await _client.get(
      '/materials/$materialId',
      token: token,
    );

    final data = Map<String, dynamic>.from(response['data']);
    final progress = await _client.get(
      '/materials/$materialId/progress',
      token: token,
    );
    data['is_completed'] = progress['is_completed'] == true;
    return MaterialModel.fromJson(data);
  }

  @override
  Future<MaterialCompletionModel> completeMaterial(int materialId) async {
    final token = await _token;

    if (token == null || token.isEmpty) {
      throw Exception('Silakan login terlebih dahulu.');
    }

    final response = await _client.post(
      '/materials/$materialId/complete',
      token: token,
    );
    final data = Map<String, dynamic>.from(response['data'] as Map);
    try {
      final checkInResponse = await _client.post(
        '/checkins',
        token: token,
      );
      final checkInData =
          Map<String, dynamic>.from(checkInResponse['data'] as Map);
      data['check_in_recorded'] = checkInData['already_checked_in'] != true;
    } catch (error, stackTrace) {
      debugPrint('ERROR MATERIAL CHECK-IN: $error');
      debugPrintStack(stackTrace: stackTrace);
      data['check_in_error'] = error is ApiException
          ? error.message
          : 'Check-in harian gagal disimpan.';
    }

    debugPrint('HASIL COMPLETE MATERIAL: $response');

    return MaterialCompletionModel.fromJson({...response, 'data': data});
  }
}
