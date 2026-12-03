
import 'dart:async';

import 'package:flutter/widgets.dart';
import 'package:quizin_app/services/audio_service.dart';

/// Tab aktif di [MainShell].
class ShellNav extends ChangeNotifier {
  int _index = 0;
  int get index => _index;

  void select(int i) {
    if (i == _index) return;

    unawaited(AudioService.navigation());

    _index = i;
    notifyListeners();
  }

  /// Dipanggil saat shell dibuat (mis. setelah login).
  /// Tidak memicu rebuild.
  void resetSilently() => _index = 0;
}

/// Penanda layar berada di dalam MainShell.
class ShellScope extends InheritedWidget {
  const ShellScope({super.key, required super.child});

  static bool isInside(BuildContext context) =>
      context.getInheritedWidgetOfExactType<ShellScope>() != null;

  @override
  bool updateShouldNotify(ShellScope oldWidget) => false;
}
