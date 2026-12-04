import 'package:flutter/material.dart';
import 'package:flutter_markdown/flutter_markdown.dart';
import 'package:provider/provider.dart';
import 'package:quizin_app/core/theme/app_colors.dart';
import 'package:quizin_app/core/utils/helpers.dart';
import 'package:quizin_app/features/materi/material_done_screen.dart';
import 'package:quizin_app/features/quiz/module_list_screen.dart';
import 'package:quizin_app/models/material_model.dart';
import 'package:quizin_app/models/subject_model.dart';
import 'package:quizin_app/providers/material_provider.dart';
import 'package:quizin_app/widgets/async_view.dart';
import 'package:quizin_app/widgets/page_header.dart';
import 'package:quizin_app/widgets/primary_button.dart';
import 'package:quizin_app/widgets/screen_scaffold.dart';
import 'package:quizin_app/widgets/secondary_button.dart';
import 'package:quizin_app/providers/profile_provider.dart';
import 'package:quizin_app/providers/streak_provider.dart';

class MaterialDetailScreen extends StatefulWidget {
  const MaterialDetailScreen(
      {super.key, required this.materialId, required this.subject});

  final int materialId;
  final SubjectModel subject;

  @override
  State<MaterialDetailScreen> createState() => _MaterialDetailScreenState();
}

class _MaterialDetailScreenState extends State<MaterialDetailScreen> {
  late Future<MaterialModel> _future;
  bool _saving = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() =>
      _future = context.read<MaterialProvider>().material(widget.materialId);

  Future<void> _complete(MaterialModel m) async {
    setState(() => _saving = true);

    try {
      final result = await context.read<MaterialProvider>().complete(m.id);

      if (!mounted) return;

      if (result.isCompleted) {
        if (result.checkInError case final checkInError?) {
          showMessage(
            context,
            'Materi berhasil diselesaikan, tetapi check-in gagal disimpan: '
            '$checkInError',
          );
        } else if (result.checkInRecorded) {
          showMessage(
            context,
            'Yeay! Daily Streak kamu berhasil tercatat hari ini!',
          );
        }

        final profileProvider = context.read<ProfileProvider>();
        final streakProvider = context.read<StreakProvider>();
        await profileProvider.refreshAfterMaterial();
        await streakProvider.load();

        if (!mounted) return;

        Navigator.of(context).pushReplacement(
          MaterialPageRoute(
            builder: (_) => MaterialDoneScreen(
              xpAwarded: result.xpAwarded,
              coinsAwarded: result.coinsAwarded,
            ),
          ),
        );
      } else {
        setState(() => _saving = false);
        showMessage(context, 'Materi belum berhasil diselesaikan.');
      }
    } catch (e) {
      if (!mounted) return;

      setState(() => _saving = false);
      showMessage(context, 'Gagal menyimpan progres: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    final dark = AppColors.isDark(context);
    return ScreenScaffold(
      padding: EdgeInsets.zero,
      child: Container(
        color: dark ? AppColors.darkBg : const Color(0xFFF8FAFF),
        child: Column(
          children: [
            PageHeader(title: widget.subject.name),
            Expanded(
              child: AsyncView<MaterialModel>(
                future: _future,
                onRetry: () => setState(_load),
                builder: (context, d) {
                  final m = d;
                  return ListView(
                    padding: const EdgeInsets.fromLTRB(16, 18, 16, 28),
                    children: [
                      _heroCard(m),
                      if (m.imageUrl != null) ...[
                        const SizedBox(height: 14),
                        _coverImage(m.imageUrl!),
                      ],
                      const SizedBox(height: 14),
                      _readingCard(m),
                      const SizedBox(height: 20),
                      SecondaryButton(
                        label: 'Uji Pemahaman',
                        onPressed: () => pushScreen(
                          context,
                          ModuleListScreen(
                            subject: widget.subject,
                            materialId: widget.materialId,
                          ),
                        ),
                      ),
                      const SizedBox(height: 10),
                      PrimaryButton(
                        label:
                            m.isCompleted ? 'Sudah Selesai' : 'Tandai Selesai',
                        loading: _saving,
                        onPressed: m.isCompleted ? null : () => _complete(m),
                      ),
                    ],
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _heroCard(MaterialModel material) {
    final titleColor = Colors.white;
    return Container(
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [Color(0xFF2F74F5), AppColors.navy],
        ),
        borderRadius: BorderRadius.circular(22),
        boxShadow: const [
          BoxShadow(
            color: Color(0x1A0B1F5B),
            blurRadius: 18,
            offset: Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: Colors.white.withValues(alpha: 0.16),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: const Icon(
                  Icons.menu_book_rounded,
                  size: 19,
                  color: Colors.white,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Text(
                  '${widget.subject.name} • MATERI',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: titleColor.withValues(alpha: 0.86),
                    fontSize: 12,
                    fontWeight: FontWeight.w800,
                    letterSpacing: 0.7,
                  ),
                ),
              ),
              if (material.isCompleted) ...[
                const SizedBox(width: 8),
                _statusBadge(),
              ],
            ],
          ),
          const SizedBox(height: 20),
          Text(
            material.title,
            style: TextStyle(
              color: titleColor,
              fontSize: 25,
              height: 1.25,
              fontWeight: FontWeight.w800,
            ),
          ),
        ],
      ),
    );
  }

  Widget _statusBadge() => Container(
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
        decoration: BoxDecoration(
          color: const Color(0xFF2EBD6B).withValues(alpha: 0.2),
          borderRadius: BorderRadius.circular(20),
          border: Border.all(color: Colors.white.withValues(alpha: 0.3)),
        ),
        child: const Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(Icons.check_rounded, size: 14, color: Colors.white),
            SizedBox(width: 3),
            Text(
              'SELESAI',
              style: TextStyle(
                color: Colors.white,
                fontSize: 10,
                fontWeight: FontWeight.w800,
              ),
            ),
          ],
        ),
      );

  Widget _coverImage(String imageUrl) => ClipRRect(
        borderRadius: BorderRadius.circular(20),
        child: Image.network(
          imageUrl,
          width: double.infinity,
          height: 210,
          fit: BoxFit.cover,
          errorBuilder: (context, error, stackTrace) => _imageError(context),
        ),
      );

  Widget _readingCard(MaterialModel material) {
    final dark = AppColors.isDark(context);
    final textColor = AppColors.text(context);
    final content = material.content.trim();

    return Container(
      padding: const EdgeInsets.fromLTRB(20, 18, 20, 20),
      decoration: BoxDecoration(
        color: AppColors.surface(context),
        borderRadius: BorderRadius.circular(22),
        border: Border.all(
          color: dark ? Colors.white12 : const Color(0xFFDCE6F7),
        ),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: dark ? 0.08 : 0.035),
            blurRadius: 16,
            offset: const Offset(0, 5),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(
                Icons.auto_stories_rounded,
                size: 19,
                color: AppColors.primary,
              ),
              const SizedBox(width: 8),
              Text(
                'Bahan Bacaan',
                style: TextStyle(
                  color: textColor,
                  fontSize: 16,
                  fontWeight: FontWeight.w800,
                ),
              ),
            ],
          ),
          const SizedBox(height: 14),
          Divider(
            height: 1,
            color: dark ? Colors.white12 : const Color(0xFFE7EDF7),
          ),
          const SizedBox(height: 8),
          if (content.isEmpty)
            Text(
              'Konten materi belum tersedia.',
              style: TextStyle(
                color: AppColors.muted,
                fontSize: 14,
                fontStyle: FontStyle.italic,
              ),
            )
          else
            MarkdownBody(
              data: content,
              styleSheet: MarkdownStyleSheet.fromTheme(
                Theme.of(context),
              ).copyWith(
                p: TextStyle(
                  fontSize: 15,
                  height: 1.7,
                  color: textColor,
                ),
                h1: TextStyle(
                  fontSize: 25,
                  height: 1.3,
                  fontWeight: FontWeight.w800,
                  color: textColor,
                ),
                h1Padding: const EdgeInsets.only(top: 16, bottom: 8),
                h2: TextStyle(
                  fontSize: 21,
                  height: 1.35,
                  fontWeight: FontWeight.w800,
                  color: dark ? Colors.white : AppColors.navy,
                ),
                h2Padding: const EdgeInsets.only(top: 18, bottom: 7),
                h3: TextStyle(
                  fontSize: 17,
                  height: 1.4,
                  fontWeight: FontWeight.w700,
                  color: textColor,
                ),
                h3Padding: const EdgeInsets.only(top: 14, bottom: 5),
                listBullet: const TextStyle(
                  fontSize: 15,
                  color: AppColors.primary,
                ),
                blockquote: TextStyle(
                  fontSize: 14,
                  height: 1.55,
                  color: dark ? Colors.white70 : AppColors.muted,
                ),
                blockquoteDecoration: BoxDecoration(
                  color: dark ? AppColors.darkBg : const Color(0xFFF0F5FF),
                  border: const Border(
                    left: BorderSide(color: AppColors.primary, width: 3),
                  ),
                  borderRadius: BorderRadius.circular(8),
                ),
                blockquotePadding: const EdgeInsets.symmetric(
                  horizontal: 14,
                  vertical: 10,
                ),
                code: TextStyle(
                  fontSize: 13,
                  color: textColor,
                ),
              ),
              imageBuilder: (uri, title, alt) => Padding(
                padding: const EdgeInsets.symmetric(vertical: 8),
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(12),
                  child: Image.network(
                    uri.toString(),
                    width: double.infinity,
                    fit: BoxFit.contain,
                    errorBuilder: (context, error, stackTrace) =>
                        _inlineImageError(alt),
                  ),
                ),
              ),
            ),
        ],
      ),
    );
  }

  Widget _imageError(BuildContext context) => Container(
        height: 190,
        width: double.infinity,
        alignment: Alignment.center,
        color: AppColors.isDark(context)
            ? AppColors.darkSurface
            : const Color(0xFFEEF3FF),
        child: const Text('Gambar sampul tidak dapat dimuat.'),
      );

  Widget _inlineImageError(String? alt) => Container(
        height: 120,
        width: double.infinity,
        alignment: Alignment.center,
        color: const Color(0xFFEEF3FF),
        child: Text(
          alt?.isNotEmpty == true
              ? 'Gambar "$alt" tidak dapat dimuat.'
              : 'Gambar tidak dapat dimuat.',
        ),
      );
}
