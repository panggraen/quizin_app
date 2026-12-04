<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_include_published_material_and_quiz_counts(): void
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
            'name' => 'Biology',
            'slug' => 'biology',
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $materialId = DB::table('materials')->insertGetId([
            'subject_id' => $subjectId,
            'title' => 'Cells',
            'slug' => 'cells',
            'content' => 'Published content',
            'is_published' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('quiz_modules')->insert([
            'material_id' => $materialId,
            'subject_id' => $subjectId,
            'title' => 'Cell quiz',
            'module_number' => 1,
            'is_published' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.materials_total', 1)
            ->assertJsonPath('data.0.quizzes_total', 1);
    }

    public function test_subjects_include_only_published_material_counts(): void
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
            'name' => 'Biology',
            'slug' => 'biology',
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach ([
            ['title' => 'Cells', 'slug' => 'cells', 'is_published' => true],
            ['title' => 'Genetics', 'slug' => 'genetics', 'is_published' => true],
            ['title' => 'Draft', 'slug' => 'draft', 'is_published' => false],
        ] as $index => $material) {
            DB::table('materials')->insert([
                'subject_id' => $subjectId,
                ...$material,
                'content' => 'Material content',
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $this->getJson("/api/categories/$categoryId/subjects")
            ->assertOk()
            ->assertJsonPath('data.0.materials_total', 2);
    }
}
