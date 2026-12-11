
import 'package:quizin_app/models/json_utils.dart';

class UserModel {
  final int id;
  final String name;
  final String email;

  // Dipertahankan sementara agar tidak merusak fitur FE lain.
  // Backend saat ini tidak mengirim nomor telepon.
  final String phone;

  final int totalXp;
  final int coins;
  final int level;
  final int activeCharacterId;
  final int materialsCompleted;
  final int modulesCompleted;

  const UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.phone = '',
    required this.totalXp,
    required this.coins,
    required this.level,
    required this.activeCharacterId,
    required this.materialsCompleted,
    required this.modulesCompleted,
  });

  /// XP di dalam level sekarang (level naik tiap 100 XP).
  int get xpInLevel => totalXp % 100;

  factory UserModel.fromJson(Map<String, dynamic> json) {
    // Mendukung respons langsung maupun respons dengan pembungkus "user".
    final userData = json['user'] is Map
        ? Map<String, dynamic>.from(json['user'] as Map)
        : json;

    final statsData = userData['stats'] is Map
        ? Map<String, dynamic>.from(userData['stats'] as Map)
        : <String, dynamic>{};

    return UserModel(
      id: toInt(userData['id']),
      name: userData['name'] as String? ?? '',
      email: userData['email'] as String? ?? '',
      phone: '',
      totalXp: toInt(
        statsData['xp'] ?? statsData['total_xp'] ?? userData['total_xp'],
      ),
      coins: toInt(
      statsData['coin_balance'] ??
      statsData['coins'] ??
      userData['coins'],
      ),
      level: toInt(statsData['level'] ?? userData['level']),
      activeCharacterId: toInt(
        statsData['active_character_id'] ??
            userData['active_character_id'],
      ),
      materialsCompleted: toInt(userData['materials_completed']),
      modulesCompleted: toInt(userData['modules_completed']),
    );
  }
}
