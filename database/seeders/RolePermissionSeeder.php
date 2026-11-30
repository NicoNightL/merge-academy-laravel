<?php

namespace Database\Seeders;

use App\Models\Auth\Permission;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // User management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.impersonate',

            // Section management
            'sections.view',
            'sections.create',
            'sections.edit',
            'sections.delete',
            'sections.reorder',

            // Track management
            'tracks.view',
            'tracks.create',
            'tracks.edit',
            'tracks.delete',
            'tracks.publish',
            'tracks.reorder',

            // Module management
            'modules.view',
            'modules.create',
            'modules.edit',
            'modules.delete',
            'modules.reorder',

            // Lesson management
            'lessons.view',
            'lessons.create',
            'lessons.edit',
            'lessons.delete',
            'lessons.reorder',

            // Quiz management
            'quiz-questions.view',
            'quiz-questions.create',
            'quiz-questions.edit',
            'quiz-questions.delete',

            // Code task management
            'code-tasks.view',
            'code-tasks.create',
            'code-tasks.edit',
            'code-tasks.delete',
            'code-tasks.run',

            // Enrollment management
            'enrollments.view',
            'enrollments.create',
            'enrollments.edit',
            'enrollments.cancel',
            'enrollments.progress',

            // Submission management
            'submissions.view',
            'submissions.run',
            'submissions.create',
            'submissions.review',
            'submissions.grade',

            // Order management
            'orders.view',
            'orders.create',
            'orders.edit',
            'orders.refund',
            'orders.cancel',

            // Payment management
            'payments.view',
            'payments.process',
            'payments.refund',

            // Promo code management
            'promo-codes.view',
            'promo-codes.create',
            'promo-codes.edit',
            'promo-codes.delete',

            // Certificate management
            'certificates.view',
            'certificates.create',
            'certificates.revoke',
            'certificates.verify',

            // Achievement management
            'achievements.view',
            'achievements.create',
            'achievements.edit',
            'achievements.delete',

            // Settings
            'settings.view',
            'settings.edit',

            // Reports
            'reports.view',
            'reports.export',

            // Judge0
            'judge0.languages.view',
            'judge0.languages.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo([
            'users.view', 'users.create', 'users.edit',
            'sections.view', 'sections.create', 'sections.edit', 'sections.reorder',
            'tracks.view', 'tracks.create', 'tracks.edit', 'tracks.publish', 'tracks.reorder',
            'modules.view', 'modules.create', 'modules.edit', 'modules.reorder',
            'lessons.view', 'lessons.create', 'lessons.edit', 'lessons.reorder',
            'quiz-questions.view', 'quiz-questions.create', 'quiz-questions.edit',
            'code-tasks.view', 'code-tasks.create', 'code-tasks.edit', 'code-tasks.run',
            'enrollments.view', 'enrollments.edit', 'enrollments.progress',
            'submissions.view', 'submissions.run', 'submissions.review', 'submissions.grade',
            'orders.view', 'orders.refund',
            'payments.view',
            'promo-codes.view', 'promo-codes.create', 'promo-codes.edit',
            'certificates.view', 'certificates.create', 'certificates.verify',
            'achievements.view', 'achievements.create', 'achievements.edit',
            'settings.view', 'settings.edit',
            'reports.view', 'reports.export',
        ]);

        $mentor = Role::firstOrCreate(['name' => 'mentor', 'guard_name' => 'web']);
        $mentor->givePermissionTo([
            'tracks.view',
            'modules.view',
            'lessons.view',
            'quiz-questions.view',
            'code-tasks.view', 'code-tasks.run',
            'enrollments.view', 'enrollments.progress',
            'submissions.view', 'submissions.review', 'submissions.grade',
            'certificates.verify',
        ]);

        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $student->givePermissionTo([
            'tracks.view',
            'modules.view',
            'lessons.view',
            'quiz-questions.view',
            'code-tasks.view', 'code-tasks.run',
            'enrollments.create', 'enrollments.view', 'enrollments.progress',
            'submissions.create', 'submissions.view',
            'certificates.view',
        ]);

        // Create demo users
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@merge.academy'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdminUser->assignRole('super-admin');

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@merge.academy'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole('admin');

        $mentorUser = User::firstOrCreate(
            ['email' => 'mentor@merge.academy'],
            [
                'name' => 'Mentor User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $mentorUser->assignRole('mentor');

        $studentUser = User::firstOrCreate(
            ['email' => 'student@merge.academy'],
            [
                'name' => 'Student User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $studentUser->assignRole('student');

        $this->command->info('Roles, permissions, and demo users seeded successfully.');
    }
}
