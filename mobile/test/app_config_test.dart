import 'package:flutter/foundation.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:quizin_app/core/config/app_config.dart';

void main() {
  tearDown(() {
    debugDefaultTargetPlatformOverride = null;
  });

  test('uses the host bridge for Android emulator by default', () {
    debugDefaultTargetPlatformOverride = TargetPlatform.android;

    expect(AppConfig.baseUrl, 'http://10.0.2.2:8000/api');
  });

  test('uses localhost for desktop by default', () {
    debugDefaultTargetPlatformOverride = TargetPlatform.windows;

    expect(AppConfig.baseUrl, 'http://127.0.0.1:8000/api');
  });
}
