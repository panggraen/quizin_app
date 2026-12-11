import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:quizin_app/core/routes/app_routes.dart';
import 'package:quizin_app/core/theme/app_colors.dart';
import 'package:quizin_app/core/utils/helpers.dart';
import 'package:quizin_app/features/pembahasan/review_screen.dart';
import 'package:quizin_app/providers/quiz_provider.dart';
import 'package:quizin_app/widgets/primary_button.dart';
import 'package:quizin_app/widgets/screen_scaffold.dart';
import 'package:quizin_app/widgets/secondary_button.dart';
import 'package:quizin_app/widgets/reward_tile.dart';

class QuizResultScreen extends StatelessWidget {
  const QuizResultScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final r = context.read<QuizProvider>().result;

    if (r == null) {
      return const ScreenScaffold(
        title: 'Hasil Kuis',
        child: Center(
          child: Text('Hasil tidak tersedia.'),
        ),
      );
    }

    return ScreenScaffold(
      title: 'Hasil Kuis',
      child: ListView(
        padding: const EdgeInsets.only(bottom: 24),
        children: [
          const SizedBox(height: 12),
          Image.asset(
            'assets/completed.png',
            height: 190,
            fit: BoxFit.contain,
          ),
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.fromLTRB(20, 20, 20, 18),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [AppColors.headerTop, AppColors.navy],
              ),
              borderRadius: BorderRadius.circular(22),
              boxShadow: const [
                BoxShadow(
                  color: Color(0x1A0B1F5B),
                  blurRadius: 16,
                  offset: Offset(0, 6),
                ),
              ],
            ),
            child: Column(
              children: [
                Text(
                  r.scorePercent >= 80
                      ? 'Luar biasa!'
                      : r.scorePercent >= 60
                          ? 'Bagus, terus tingkatkan!'
                          : 'Terus berlatih!',
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.88),
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  '${r.scorePercent}%',
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 44,
                    height: 1.1,
                    fontWeight: FontWeight.w800,
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  '${r.correctCount} dari ${r.totalQuestions} jawaban benar',
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.88),
                    fontSize: 13,
                  ),
                ),
                const SizedBox(height: 16),
                ClipRRect(
                  borderRadius: BorderRadius.circular(10),
                  child: LinearProgressIndicator(
                    value: r.scorePercent / 100,
                    minHeight: 8,
                    backgroundColor: Colors.white.withValues(alpha: 0.24),
                    valueColor:
                        const AlwaysStoppedAnimation<Color>(AppColors.yellow),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),
          Row(
            children: [
              Expanded(
                child: RewardTile(
                  icon: RewardTile.xpIcon,
                  tint: RewardTile.xpTint,
                  value: '+${r.xpAwarded}',
                  label: 'Poin XP',
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: RewardTile(
                  icon: RewardTile.coinIcon,
                  tint: RewardTile.coinTint,
                  value: '+${r.coinsAwarded}',
                  label: 'Koin',
                ),
              ),
            ],
          ),
          if (!r.rewardGiven)
            const Padding(
              padding: EdgeInsets.only(top: 10),
              child: Text(
                'Modul ini sudah pernah diselesaikan, jadi hadiah '
                'tidak bertambah. Nilai terbaik tetap diperbarui '
                'jika lebih tinggi.',
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 12,
                  color: AppColors.muted,
                ),
              ),
            ),
          const SizedBox(height: 20),
          if (r.scorePercent >= 60)
            PrimaryButton(
              color: AppColors.primary,
              label: 'Lihat Pembahasan',
              onPressed: () => pushScreen(
                context,
                ReviewScreen(attemptId: r.attemptId),
              ),
            )
          else
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              decoration: BoxDecoration(
                color: AppColors.surface(context),
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: AppColors.muted.withValues(alpha: 0.3)),
              ),
              child: const Row(
                children: [
                  Icon(Icons.lock_outline_rounded, color: AppColors.muted),
                  SizedBox(width: 10),
                  Expanded(
                    child: Text(
                      'Pembahasan terbuka jika nilai mencapai minimal 60%.',
                      style: TextStyle(
                        color: AppColors.muted,
                        fontSize: 13,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                ],
              ),
            ),
          const SizedBox(height: 10),
          SecondaryButton(
            label: 'Kembali ke Beranda',
            onPressed: () => Navigator.of(context).pushNamedAndRemoveUntil(
              AppRoutes.main,
              (route) => false,
            ),
          ),
        ],
      ),
    );
  }
}
