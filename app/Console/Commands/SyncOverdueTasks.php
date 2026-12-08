<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class SyncOverdueTasks extends Command
{
    protected $signature = 'simontu:sync-overdue';
    protected $description = 'Memperbarui status tugas yang melewati deadline menjadi Terlambat';

    public function handle(): int
    {
        $updated = Task::syncOverdueTasks();
        $this->info("Tugas diperbarui ke status Terlambat: {$updated}");
        return self::SUCCESS;
    }
}