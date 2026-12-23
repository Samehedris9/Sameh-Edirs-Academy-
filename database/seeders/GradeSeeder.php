<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = [
            1 => ['prep-1', 'الصف الأول الإعدادي', 'First Preparatory', 'preparatory'],
            2 => ['prep-2', 'الصف الثاني الإعدادي', 'Second Preparatory', 'preparatory'],
            3 => ['prep-3', 'الصف الثالث الإعدادي', 'Third Preparatory', 'preparatory'],
            4 => ['sec-1', 'الصف الأول الثانوي', 'First Secondary', 'secondary'],
            5 => ['sec-2', 'الصف الثاني الثانوي', 'Second Secondary', 'secondary'],
            6 => ['sec-3', 'الصف الثالث الثانوي', 'Third Secondary', 'secondary'],
        ];
        foreach ($grades as $level => [$code, $ar, $en, $stage]) {
            // firstOrCreate: re-seeding never overrides the owner's activation choices.
            Grade::firstOrCreate(['code' => $code], ['name_ar' => $ar, 'name_en' => $en, 'stage' => $stage, 'level' => $level]);
        }
    }
}
