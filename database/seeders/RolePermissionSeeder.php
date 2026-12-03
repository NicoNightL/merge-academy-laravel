<?php

namespace Database\Seeders;

use App\Models\Auth\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'admin.access', 'admin.dashboard',
            'view sections', 'create sections', 'edit sections', 'delete sections',
            'view tracks', 'create tracks', 'edit tracks', 'delete tracks', 'publish tracks', 'feature tracks',
            'view modules', 'create modules', 'edit modules', 'delete modules',
            'view lessons', 'create lessons', 'edit lessons', 'delete lessons', 'publish lessons',
            'view quiz questions', 'create quiz questions', 'edit quiz questions', 'delete quiz questions',
            'view code tasks', 'create code tasks', 'edit code tasks', 'delete code tasks',
            'view enrollments', 'manage enrollments', 'enroll students',
            'view submissions', 'review submissions', 'grade submissions',
            'view orders', 'manage orders', 'refund orders',
            'view payments', 'manage payments', 'process refunds',
            'view promo codes', 'create promo codes', 'edit promo codes', 'delete promo codes',
            'view certificates', 'issue certificates', 'revoke certificates',
            'view achievements', 'create achievements', 'edit achievements', 'delete achievements', 'grant achievements',
            'view users', 'edit users', 'delete users', 'manage roles',
            'view analytics', 'export data',
            'view settings', 'edit settings',
        ];

        // Insert permissions directly
        $now = now();
        $permissionData = [];
        foreach ($permissions as $perm) {
            $permissionData[] = [
                'name' => $perm,
                'guard_name' => 'web',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('permissions')->upsert($permissionData, ['name', 'guard_name'], ['updated_at']);

        // Insert roles directly
        $roles = [
            ['name' => 'super-admin', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'admin', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'instructor', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'moderator', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'student', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'creator', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('roles')->upsert($roles, ['name', 'guard_name'], ['updated_at']);

        // Get permission IDs for web guard
        $permissionIds = DB::table('permissions')->where('guard_name', 'web')->pluck('id', 'name');

        // Get role IDs
        $roleIds = DB::table('roles')->where('guard_name', 'web')->pluck('id', 'name');

        // Assign all permissions to super-admin
        $superAdminPerms = [];
        foreach ($permissionIds as $name => $id) {
            $superAdminPerms[] = [
                'permission_id' => $id,
                'role_id' => $roleIds['super-admin'],
            ];
        }
        DB::table('role_has_permissions')->upsert($superAdminPerms, ['permission_id', 'role_id']);

        // Assign admin permissions
        $adminPerms = [
            'admin.access', 'admin.dashboard',
            'view sections', 'create sections', 'edit sections',
            'view tracks', 'create tracks', 'edit tracks', 'publish tracks', 'feature tracks',
            'view modules', 'create modules', 'edit modules',
            'view lessons', 'create lessons', 'edit lessons', 'publish lessons',
            'view quiz questions', 'create quiz questions', 'edit quiz questions',
            'view code tasks', 'create code tasks', 'edit code tasks',
            'view enrollments', 'manage enrollments', 'enroll students',
            'view submissions', 'review submissions', 'grade submissions',
            'view orders', 'manage orders', 'refund orders',
            'view payments', 'manage payments', 'process refunds',
            'view promo codes', 'create promo codes', 'edit promo codes',
            'view certificates', 'issue certificates', 'revoke certificates',
            'view achievements', 'create achievements', 'edit achievements', 'grant achievements',
            'view users', 'edit users', 'manage roles',
            'view analytics', 'export data',
            'view settings', 'edit settings',
        ];
        $adminPermData = [];
        foreach ($adminPerms as $perm) {
            if (isset($permissionIds[$perm])) {
                $adminPermData[] = [
                    'permission_id' => $permissionIds[$perm],
                    'role_id' => $roleIds['admin'],
                ];
            }
        }
        DB::table('role_has_permissions')->upsert($adminPermData, ['permission_id', 'role_id']);

        // Assign instructor permissions
        $instructorPerms = [
            'view sections',
            'view tracks', 'create tracks', 'edit tracks',
            'view modules', 'create modules', 'edit modules',
            'view lessons', 'create lessons', 'edit lessons', 'publish lessons',
            'view quiz questions', 'create quiz questions', 'edit quiz questions',
            'view code tasks', 'create code tasks', 'edit code tasks',
            'view enrollments', 'enroll students',
            'view submissions', 'review submissions', 'grade submissions',
            'view certificates', 'issue certificates',
            'view achievements', 'grant achievements',
            'view users',
            'view analytics',
        ];
        $instructorPermData = [];
        foreach ($instructorPerms as $perm) {
            if (isset($permissionIds[$perm])) {
                $instructorPermData[] = [
                    'permission_id' => $permissionIds[$perm],
                    'role_id' => $roleIds['instructor'],
                ];
            }
        }
        DB::table('role_has_permissions')->upsert($instructorPermData, ['permission_id', 'role_id']);

        // Assign moderator permissions
        $moderatorPerms = [
            'view sections',
            'view tracks',
            'view modules',
            'view lessons',
            'view quiz questions',
            'view code tasks',
            'view enrollments',
            'view submissions', 'review submissions', 'grade submissions',
            'view orders',
            'view payments',
            'view certificates',
            'view achievements',
            'view users',
            'view analytics',
        ];
        $moderatorPermData = [];
        foreach ($moderatorPerms as $perm) {
            if (isset($permissionIds[$perm])) {
                $moderatorPermData[] = [
                    'permission_id' => $permissionIds[$perm],
                    'role_id' => $roleIds['moderator'],
                ];
            }
        }
        DB::table('role_has_permissions')->upsert($moderatorPermData, ['permission_id', 'role_id']);

        // Create demo users
        $users = [
            ['email' => 'superadmin@merge.academy', 'name' => 'Super Admin', 'role' => 'super-admin'],
            ['email' => 'admin@merge.academy', 'name' => 'Admin User', 'role' => 'admin'],
            ['email' => 'instructor@merge.academy', 'name' => 'Instructor User', 'role' => 'instructor'],
            ['email' => 'moderator@merge.academy', 'name' => 'Moderator User', 'role' => 'moderator'],
            ['email' => 'student@merge.academy', 'name' => 'Student User', 'role' => 'student'],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            // Assign role directly via DB to avoid guard issues
            $roleId = DB::table('roles')
                ->where('name', $userData['role'])
                ->where('guard_name', 'web')
                ->value('id');

            if ($roleId) {
                DB::table('model_has_roles')->upsert([
                    'role_id' => $roleId,
                    'model_id' => $user->id,
                    'model_type' => get_class($user),
                ], ['role_id', 'model_id', 'model_type']);
            }
        }

        $this->command->info('Roles and permissions seeded');
        $this->command->info('Demo users created:');
        $this->command->info('  superadmin@merge.academy / password (super-admin)');
        $this->command->info('  admin@merge.academy / password (admin)');
        $this->command->info('  instructor@merge.academy / password (instructor)');
        $this->command->info('  moderator@merge.academy / password (moderator)');
        $this->command->info('  student@merge.academy / password (student)');
    }
}
