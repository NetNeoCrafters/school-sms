<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Stream;
use App\Models\Subject;
use App\Models\Term;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::updateOrCreate(
            ['name' => '2026'],
            ['start_date' => '2026-01-01', 'end_date' => '2026-12-05', 'is_current' => true]
        );

        $terms = [
            ['name' => 'Term 1', 'start_date' => '2026-01-06', 'end_date' => '2026-04-03', 'is_current' => true],
            ['name' => 'Term 2', 'start_date' => '2026-05-04', 'end_date' => '2026-08-14'],
            ['name' => 'Term 3', 'start_date' => '2026-09-07', 'end_date' => '2026-12-05'],
        ];

        foreach ($terms as $term) {
            Term::updateOrCreate(
                ['academic_year_id' => $year->id, 'name' => $term['name']],
                $term + ['academic_year_id' => $year->id]
            );
        }

        for ($i = 1; $i <= 7; $i++) {
            $class = SchoolClass::updateOrCreate(
                ['name' => "Standard {$i}"],
                ['level_order' => $i]
            );

            foreach (['A', 'B'] as $streamName) {
                Stream::updateOrCreate(
                    ['school_class_id' => $class->id, 'name' => "Stream {$streamName}"],
                    ['school_class_id' => $class->id, 'name' => "Stream {$streamName}"]
                );
            }
        }

        $subjects = [
            ['name' => 'English', 'code' => 'ENG'],
            ['name' => 'Kiswahili', 'code' => 'KIS'],
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'Science', 'code' => 'SCI'],
            ['name' => 'Social Studies', 'code' => 'SST'],
            ['name' => 'Civics and Ethics', 'code' => 'CIV'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(['code' => $subject['code']], $subject);
        }
    }
}