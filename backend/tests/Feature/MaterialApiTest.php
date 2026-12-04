<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaterialApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_material_detail_returns_markdown_and_cover_image_url(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('materials/cover.png', 'image');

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
        $materialId = DB::table('materials')->insertGetId([
            'subject_id' => $subjectId,
            'title' => 'Motion and Force',
            'slug' => 'motion-and-force',
            'content' => "## Learning goals\n\n- Understand motion",
            'image_path' => 'materials/cover.png',
            'is_published' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->getJson("/api/materials/$materialId")
            ->assertOk()
            ->assertJsonPath(
                'data.content',
                "## Learning goals\n\n- Understand motion"
            )
            ->assertJsonPath(
                'data.image_url',
                url('/storage/materials/cover.png')
            );
    }

    public function test_material_detail_returns_null_image_url_without_cover(): void
    {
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
        $materialId = DB::table('materials')->insertGetId([
            'subject_id' => $subjectId,
            'title' => 'Motion and Force',
            'slug' => 'motion-and-force',
            'content' => 'Lesson content',
            'is_published' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->getJson("/api/materials/$materialId")
            ->assertOk()
            ->assertJsonPath('data.image_url', null);
    }
}
