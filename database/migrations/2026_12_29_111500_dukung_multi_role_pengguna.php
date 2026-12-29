<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menyesuaikan indeks tabel role_users agar satu pengguna dapat memiliki lebih dari satu role
    public function up(): void
    {
        if (!Schema::hasTable('role_users')) {
            return;
        }

        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $indexes = DB::select('SHOW INDEX FROM `role_users`');
            $grouped = [];
            foreach ($indexes as $idx) {
                $grouped[$idx->Key_name]['non_unique'] = (int) $idx->Non_unique;
                $grouped[$idx->Key_name]['columns'][(int) $idx->Seq_in_index] = $idx->Column_name;
            }

            $hasNonUniqueUserIdx = false;
            $singleUserUniqueIndexes = [];
            $hasCompositeUnique = false;

            foreach ($grouped as $keyName => $meta) {
                ksort($meta['columns']);
                $cols = array_values($meta['columns']);

                if ($cols === ['user_id'] && $meta['non_unique'] === 1) {
                    $hasNonUniqueUserIdx = true;
                }
                if ($cols === ['user_id'] && $meta['non_unique'] === 0 && $keyName !== 'PRIMARY') {
                    $singleUserUniqueIndexes[] = $keyName;
                }
                if ($cols === ['user_id', 'role_id', 'satker_id'] && $meta['non_unique'] === 0) {
                    $hasCompositeUnique = true;
                }
            }

            if (!$hasNonUniqueUserIdx && !empty($singleUserUniqueIndexes)) {
                Schema::table('role_users', function (Blueprint $table) {
                    $table->index('user_id', 'role_users_user_id_index');
                });
            }

            foreach ($singleUserUniqueIndexes as $idxName) {
                DB::statement('ALTER TABLE `role_users` DROP INDEX `' . str_replace('`', '', $idxName) . '`');
            }

            if (!$hasCompositeUnique) {
                Schema::table('role_users', function (Blueprint $table) {
                    $table->unique(['user_id', 'role_id', 'satker_id'], 'role_users_user_role_satker_unique');
                });
            }
        }
    }

    // Mengembalikan indeks unik komposit jika migrasi dibatalkan
    public function down(): void
    {
        if (!Schema::hasTable('role_users')) {
            return;
        }

        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $indexes = DB::select("SHOW INDEX FROM `role_users` WHERE Key_name = 'role_users_user_role_satker_unique'");
            if (!empty($indexes)) {
                Schema::table('role_users', function (Blueprint $table) {
                    $table->dropUnique('role_users_user_role_satker_unique');
                });
            }
        }
    }
};