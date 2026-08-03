<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'super_admin', 'label' => 'Super Admin'],
            ['name' => 'it_admin', 'label' => 'IT Administrator'],
            ['name' => 'head_teacher', 'label' => 'Head Teacher'],
            ['name' => 'assistant_head_teacher', 'label' => 'Assistant Head Teacher'],
            ['name' => 'academic_teacher', 'label' => 'Academic Teacher'],
            ['name' => 'class_teacher', 'label' => 'Class Teacher'],
            ['name' => 'subject_teacher', 'label' => 'Subject Teacher'],
            ['name' => 'parent', 'label' => 'Parent'],
            ['name' => 'student', 'label' => 'Student'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}