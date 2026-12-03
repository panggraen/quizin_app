import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:quizin_app/core/network/api_client.dart';
import 'package:quizin_app/models/character_model.dart';
import 'package:quizin_app/services/shop_service.dart';

class ApiShopService implements ShopService {
  ApiShopService({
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
  Future<List<CharacterModel>> characters() async {
    final response = await _client.get('/characters', token: await _token);
    final rows = response['data'] as List<dynamic>? ?? [];
    return rows
        .map((item) =>
            CharacterModel.fromJson(Map<String, dynamic>.from(item as Map)))
        .toList();
  }

  @override
  Future<CharacterModel> purchase(int characterId) async {
    await _client.post(
      '/characters/$characterId/purchase',
      token: await _token,
    );
    return (await characters())
        .firstWhere((character) => character.id == characterId);
  }

  @override
  Future<void> setActiveCharacter(int characterId) async {
    await _client.post(
      '/characters/$characterId/activate',
      token: await _token,
    );
  }
}
