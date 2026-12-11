
import 'package:audioplayers/audioplayers.dart';
import 'package:flutter/foundation.dart';


class AudioService {
  static final AudioPlayer _player = AudioPlayer();

  // Memutar efek suara
  static Future<void> play(String fileName) async {
    try {
      await _player.stop();

      await _player.play(
        AssetSource('sounds/$fileName'),
      );
    } catch (e) {
      debugPrint('Audio error: $e');
    }
  }

  // Suara tombol
  static Future<void> click() async {
    await play('click.mp3');
  }

  // Suara navigasi
  static Future<void> navigation() async {
    await play('navigation.mp3');
  }

  // Jawaban benar
  static Future<void> correct() async {
    await play('correct.mp3');
  }

  // Jawaban salah
  static Future<void> wrong() async {
    await play('wrong.mp3');
  }

  // Kuis selesai
  static Future<void> quizComplete() async {
    await play('quiz_complete.mp3');
  }

  // Mendapatkan koin
  static Future<void> coin() async {
    await play('coin.mp3');
  }

  // Naik level
  static Future<void> levelUp() async {
    await play('level_up.mp3');
  }

  // Membuka karakter
  static Future<void> characterUnlock() async {
    await play('character_unlock.mp3');
  }

  // Check-in harian
  static Future<void> checkin() async {
    await play('checkin.mp3');
  }

  // Menghentikan audio
  static Future<void> stop() async {
    await _player.stop();
  }

  // Membersihkan audio player
  static Future<void> dispose() async {
    await _player.dispose();
  }
}
