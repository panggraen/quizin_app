<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addedSubjectId = !Schema::hasColumn('quiz_modules', 'subject_id');

        if ($addedSubjectId) {
            Schema::table('quiz_modules', function (Blueprint $table) {
                $table->foreignId('subject_id')
                    ->nullable()
                    ->after('material_id')
                    ->constrained('subjects')
                    ->restrictOnDelete();
            });
        }

        $modules = DB::table('quiz_modules')
            ->join('materials', 'materials.id', '=', 'quiz_modules.material_id')
            ->select('quiz_modules.id', 'materials.subject_id')
            ->get();

        foreach ($modules as $module) {
            DB::table('quiz_modules')
                ->where('id', $module->id)
                ->update(['subject_id' => $module->subject_id]);
        }

        if ($addedSubjectId) {
            Schema::table('quiz_modules', function (Blueprint $table) {
                $table->foreignId('subject_id')->nullable(false)->change();
            });
        }
    }

    public function down(): void
    {
        // The column may predate this guarded migration; keep it on rollback.
    }
};
