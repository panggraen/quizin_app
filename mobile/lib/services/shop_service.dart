import 'package:quizin_app/models/character_model.dart';

/// Kontrak API Laravel untuk daftar, pembelian, dan aktivasi karakter.
abstract class ShopService {
  Future<List<CharacterModel>> characters();
  Future<CharacterModel> purchase(int characterId);
  Future<void> setActiveCharacter(int characterId);
}
