<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Gives the Rồng Xanh program its full name, "Giải thưởng Việt Nam Rồng Xanh - Rong Xanh Awards".
 * RongXanhAwards2026Seeder first created it as "Việt Nam Rồng Xanh - Rong Xanh Awards", without "Giải thưởng".
 * Only a program whose whole name is in OLD_NAMES is renamed, so re-running changes nothing.
 *
 * php artisan db:seed --class=RenameRongXanhAwardsSeeder
 */
class RenameRongXanhAwardsSeeder extends Seeder
{
    private const OLD_NAMES = [
        'Việt Nam Rồng Xanh - Rong Xanh Awards',
    ];

    private const NEW_NAME = 'Giải thưởng Việt Nam Rồng Xanh - Rong Xanh Awards';

    public function run(): void
    {
        $changed = 0;

        // Compared in PHP, not in SQL: MySQL's default collation ignores case and accents
        DB::transaction(function () use (&$changed) {
            foreach (Program::all() as $program) {
                if (! in_array($program->name, self::OLD_NAMES, true)) {
                    continue;
                }

                $program->update(['name' => self::NEW_NAME]);
                $this->command?->info("Chương trình {$program->id}: {$program->name}");
                $changed++;
            }
        });

        if ($changed === 0) {
            $this->command?->warn('Không có chương trình nào tên "' . implode('" hoặc "', self::OLD_NAMES) . '", không đổi gì.');
        }
    }
}
