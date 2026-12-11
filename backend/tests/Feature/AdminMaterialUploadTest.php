<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMaterialUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_material_cover_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        DB::table('users')->where('id', $admin->id)->update(['role' => 'admin']);
        $admin->refresh();

        $now = now();
        $categoryId = DB::table('categories')->insertGetId([
            'name' => 'Science',
            'slug' => 'science',
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $subjectId = DB::table('subjects')->insertGetId([
            'category_id' => $categoryId,
            'name' => 'Physics',
            'slug' => 'physics',
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l2cAAAAASUVORK5CYII='
        );

        $this->actingAs($admin)
            ->post(route('admin.materials.store'), [
                'subject_id' => $subjectId,
                'title' => 'Motion',
                'slug' => 'motion',
                'content' => "# Motion\n\nLesson content.",
                'sort_order' => 1,
                'is_published' => 1,
                'image_file' => UploadedFile::fake()->createWithContent(
                    'cover.png',
                    $png
                ),
            ])
            ->assertRedirect(route('admin.materials.index'))
            ->assertSessionHasNoErrors();

        $materialId = DB::table('materials')
            ->where('slug', 'motion')
            ->value('id');
        $imagePath = DB::table('materials')
            ->where('id', $materialId)
            ->value('image_path');

        $this->assertIsString($imagePath);
        $this->assertStringStartsWith('materials/', $imagePath);
        Storage::disk('public')->assertExists($imagePath);

        $this->get(route('admin.materials.edit', $materialId))
            ->assertOk()
            ->assertSee('URL gambar untuk isi Markdown')
            ->assertSee('multipart/form-data', false);
    }
}
