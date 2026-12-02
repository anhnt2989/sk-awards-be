<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\ProgramCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fixes the award name entered through the admin UI: "Giải thưởng Rồng Xanh Việt Nam" -> "Giải thưởng Việt Nam Rồng Xanh",
 * the official name in Quy chế 16/QC-VIDTI and Quyết định 15/QĐ-VIDTI.
 * Looks at program names and descriptions and category names. Safe to re-run: nothing is left to replace the second time.
 *
 * php artisan db:seed --class=RenameRongXanhAwardsSeeder
 */
class RenameRongXanhAwardsSeeder extends Seeder
{
    private const FROM = 'Giải thưởng Rồng Xanh Việt Nam';

    private const TO = 'Giải thưởng Việt Nam Rồng Xanh';

    public function run(): void
    {
        $changed = 0;

        // Matched in PHP, not with LIKE: MySQL's default collation ignores accents and would match other spellings
        DB::transaction(function () use (&$changed) {
            foreach (Program::all() as $program) {
                $name        = str_replace(self::FROM, self::TO, $program->name);
                $description = $program->description === null ? null : str_replace(self::FROM, self::TO, $program->description);

                if ($name !== $program->name || $description !== $program->description) {
                    $program->update(['name' => $name, 'description' => $description]);
                    $this->command?->info("Chương trình {$program->id}: {$name}");
                    $changed++;
                }
            }

            foreach (ProgramCategory::all() as $category) {
                $name = str_replace(self::FROM, self::TO, $category->name);

                if ($name !== $category->name) {
                    $category->update(['name' => $name]);
                    $this->command?->info("Hạng mục {$category->id}: {$name}");
                    $changed++;
                }
            }
        });

        if ($changed === 0) {
            $this->command?->warn('Không có tên hay mô tả nào chứa "' . self::FROM . '", không đổi gì.');
        }
    }
}
