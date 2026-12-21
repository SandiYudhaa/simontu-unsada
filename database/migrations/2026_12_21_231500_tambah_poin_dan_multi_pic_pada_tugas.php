<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tasks')) {
            Schema::table('tasks', function (Blueprint $table) {
                if (!Schema::hasColumn('tasks', 'poin')) {
                    $table->unsignedSmallInteger('poin')->default(10)->after('prioritas');
                }
                if (Schema::hasColumn('tasks', 'status')) {
                    $table->string('status', 60)->default('Ditugaskan')->change();
                }
                if (Schema::hasColumn('tasks', 'jenis')) {
                    $table->string('jenis', 100)->change();
                }
                if (Schema::hasColumn('tasks', 'prioritas')) {
                    $table->string('prioritas', 50)->default('Sedang')->change();
                }
            });
        }

        if (!Schema::hasTable('task_pics')) {
            Schema::create('task_pics', function (Blueprint $table) {
                $table->id();
                $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['task_id', 'user_id']);
            });
        }

        if (Schema::hasTable('tasks') && Schema::hasTable('task_pics')) {
            $now = now();
            $existing = DB::table('tasks')
                ->whereNotNull('pic_user_id')
                ->select('id', 'pic_user_id')
                ->get();

            foreach ($existing as $row) {
                DB::table('task_pics')->insertOrIgnore([
                    'task_id'    => $row->id,
                    'user_id'    => $row->pic_user_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('task_pics');

        if (Schema::hasTable('tasks') && Schema::hasColumn('tasks', 'poin')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn('poin');
            });
        }
    }
};