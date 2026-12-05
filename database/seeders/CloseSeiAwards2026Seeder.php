<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

/**
 * Closes Sáng kiến Giáo dục thông minh - SEI Awards 2026: status "completed", same as the admin UI (PUT /api/programs/{id}).
 * Submitters then no longer see the program and cannot submit to it; judges can still open and score it.
 * Found by abbr and year, so it also catches the program if it still has its old ABBR-N id (e.g. SEI-1).
 * Safe to re-run.
 *
 * php artisan db:seed --class=CloseSeiAwards2026Seeder
 */
class CloseSeiAwards2026Seeder extends Seeder
{
    private const ABBR = 'SEI';

    private const YEAR = 2026;

    public function run(): void
    {
        $programs = Program::where('abbr', self::ABBR)->where('year', self::YEAR)->get();

        if ($programs->isEmpty()) {
            $this->command?->warn('Không tìm thấy chương trình SEI Awards 2026, không đổi gì.');

            return;
        }

        foreach ($programs as $program) {
            if ($program->status === 'completed') {
                $this->command?->warn("{$program->id} ({$program->name}) đã đóng từ trước, bỏ qua.");

                continue;
            }

            $program->update(['status' => 'completed']);
            $this->command?->info("Đã đóng {$program->id} ({$program->name}).");
        }
    }
}
