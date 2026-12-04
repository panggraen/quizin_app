import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/core/network/api_exception.dart';
import 'package:quizin_app/models/material_model.dart';
import 'package:quizin_app/services/api_content_service.dart';
import 'package:quizin_app/services/api_quiz_service.dart';

void main() {
  test('quiz result is returned even if the separate check-in request fails',
      () async {
    final service = ApiQuizService(
      client: _FakeApiClient(
        getResponse: (_) => {
          'data': {
            'attempt_id': 12,
            'correct_answers': 4,
            'total_questions': 5,
            'score': 80,
            'xp_awarded': 40,
            'coins_awarded': 4,
            'is_first_completion': true,
          },
        },
        postError: ApiException('Check-in tidak tersedia.'),
      ),
      storage: _FakeSecureStorage(),
    );

    final result = await service.finish(12);

    expect(result.attemptId, 12);
    expect(result.scorePercent, 80);
    expect(result.checkInError, 'Check-in tidak tersedia.');
  });

  test('material list includes the saved read progress for each item',
      () async {
    final service = ApiContentService(
      client: _FakeApiClient(
        getResponse: (endpoint) {
          if (endpoint == '/subjects/4/materials') {
            return {
              'data': [
                {'id': 17, 'subject_id': 4, 'title': 'Cell'},
                {'id': 18, 'subject_id': 4, 'title': 'Energy'},
              ],
            };
          }
          return {
            'is_completed': endpoint == '/materials/17/progress',
          };
        },
      ),
      storage: _FakeSecureStorage(),
    );

    final materials = await service.materials(4);

    expect(
        materials.map((MaterialModel item) => item.isCompleted), [true, false]);
  });

  test('material completion is retained if the check-in request fails',
      () async {
    final service = ApiContentService(
      client: _FakeApiClient(
        getResponse: (_) => const {},
        postError: ApiException('Check-in tidak tersedia.'),
      ),
      storage: _FakeSecureStorage(),
    );

    final result = await service.completeMaterial(17);

    expect(result.isCompleted, isTrue);
    expect(result.xpAwarded, 10);
    expect(result.checkInError, 'Check-in tidak tersedia.');
  });
}

class _FakeApiClient extends ApiClient {
  _FakeApiClient({
    required this.getResponse,
    this.postError,
  });

  final Map<String, dynamic> Function(String endpoint) getResponse;
  final Object? postError;

  @override
  Future<Map<String, dynamic>> get(String endpoint, {String? token}) async =>
      getResponse(endpoint);

  @override
  Future<Map<String, dynamic>> post(
    String endpoint, {
    Map<String, dynamic>? body,
    String? token,
  }) async {
    if (endpoint == '/checkins' && postError != null) throw postError!;
    if (endpoint.endsWith('/complete')) {
      return {
        'data': {
          'material_id': 17,
          'is_completed': true,
          'xp_awarded': 10,
          'already_completed': false,
        },
      };
    }
    return {
      'data': {'already_checked_in': false},
    };
  }
}

class _FakeSecureStorage implements FlutterSecureStorage {
  @override
  dynamic noSuchMethod(Invocation invocation) {
    if (invocation.memberName == #read) {
      return Future<String?>.value('test-token');
    }
    return super.noSuchMethod(invocation);
  }
}
