
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'package:quizin_app/core/navigation/shell_nav.dart';
import 'package:quizin_app/core/routes/app_routes.dart';
import 'package:quizin_app/core/theme/app_theme.dart';

import 'package:quizin_app/providers/auth_provider.dart';
import 'package:quizin_app/providers/material_provider.dart';
import 'package:quizin_app/providers/profile_provider.dart';
import 'package:quizin_app/providers/quiz_provider.dart';
import 'package:quizin_app/providers/settings_provider.dart';
import 'package:quizin_app/providers/shop_provider.dart';
import 'package:quizin_app/providers/streak_provider.dart';

import 'package:quizin_app/services/auth_service.dart';
import 'package:quizin_app/services/api_auth_service.dart';
import 'package:quizin_app/services/mock/mock_backend.dart';

import 'package:quizin_app/services/api_content_service.dart';
import 'package:quizin_app/services/material_service.dart';
import 'package:quizin_app/services/api_profile_service.dart';
import 'package:quizin_app/services/api_quiz_service.dart';
import 'package:quizin_app/services/api_streak_service.dart';

class QuizinApp extends StatelessWidget {
  const QuizinApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        // Fitur lain sementara menggunakan MockBackend.
        Provider<MockBackend>(
          create: (_) => MockBackend(),
        ),

        // Autentikasi utama menggunakan API Laravel.
        Provider<AuthService>(
          create: (_) => ApiAuthService(),
        ),

        Provider<ContentService>(
          create: (_) => ApiContentService(),
        ),

        ChangeNotifierProvider(
          create: (context) => AuthProvider(
            context.read<AuthService>(),
            context.read<MockBackend>(),
          ),
        ),

        ChangeNotifierProvider(
          create: (context) => ProfileProvider(
            ApiProfileService(
              fallback: context.read<MockBackend>(),
            ),
          ),
        ),

        ChangeNotifierProvider(
          create: (context) => MaterialProvider(
            context.read<ContentService>(),
          ),
        ),

        ChangeNotifierProvider(
          create: (context) => QuizProvider(
            ApiQuizService(),
          ),
        ),

        ChangeNotifierProvider(
          create: (context) => ShopProvider(
            context.read<MockBackend>(),
          ),
        ),

        ChangeNotifierProvider(
          create: (_) => StreakProvider(
            ApiStreakService(),
          ),
        ),

        ChangeNotifierProvider(
          create: (_) => SettingsProvider(),
        ),

        ChangeNotifierProvider(
          create: (_) => ShellNav(),
        ),
      ],
      child: Consumer<SettingsProvider>(
        builder: (context, settings, _) => MaterialApp(
          title: 'QUIZIN',
          debugShowCheckedModeBanner: false,
          theme: AppTheme.light(),
          darkTheme: AppTheme.dark(),
          themeMode: settings.themeMode,
          initialRoute: AppRoutes.splash,
          routes: AppRoutes.routes,
        ),
      ),
    );
  }
}
