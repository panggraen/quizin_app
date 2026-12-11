import 'package:flutter_test/flutter_test.dart';
import 'package:quizin_app/models/material_model.dart';

void main() {
  test('parses Markdown content and optional cover image URL', () {
    final material = MaterialModel.fromJson({
      'id': 7,
      'subject_id': 2,
      'title': 'Gerak dan Gaya',
      'content': '## Tujuan Pembelajaran\n\n- Memahami gerak',
      'image_url': 'https://example.test/storage/materials/cover.png',
    });

    expect(material.content, startsWith('## Tujuan'));
    expect(
      material.imageUrl,
      'https://example.test/storage/materials/cover.png',
    );
  });

  test('leaves cover image absent when API has no image URL', () {
    final material = MaterialModel.fromJson({
      'id': 7,
      'subject_id': 2,
      'title': 'Gerak dan Gaya',
      'content': 'Isi materi',
    });

    expect(material.imageUrl, isNull);
  });
}
