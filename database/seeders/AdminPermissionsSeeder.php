<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class AdminPermissionsSeeder extends Seeder
{
    public function run(): void
    {
    
        //Create Admin user
        
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'], 
            [
                'name' => 'Admin',
                'password' => bcrypt('password123'), 
            ]
        );

        
        
        // ----------------------------
        $adminRole = Role::firstOrCreate(['name' => 'Chief Admin', 'guard_name' => 'web']);
        $hrRole = Role::firstOrCreate(['name' => 'HR', 'guard_name' => 'web']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee', 'guard_name' => 'web']);

        
        //Define permissions
    
        $permissions = [
            // Users panel
            'view-users', 'create-users', 'edit-users', 'delete-users',

            // Roles & Permissions panel
            'view-roles', 'create-roles', 'edit-roles', 'delete-roles',
            'view-permissions', 'create-permissions', 'edit-permissions', 'delete-permissions',

            // Categories CRUD
            'view-categories', 'create-categories', 'edit-categories', 'delete-categories',

            // Blog CRUD
            'view-blogs', 'create-blogs', 'edit-blogs', 'delete-blogs', 'publish-blogs',

            // HR Panel
            'manage-employees', 'view-employees',
            'manage-departments', 'manage-job-titles', 'manage-employment-status',
            'apply-leave', 'approve-leave', 'view-leave', 'manage-leave-types', 'view-leave-reports',
            'manage-attendance', 'view-attendance', 'manage-shifts', 'view-late-arrivals',
            'manage-payroll', 'view-payroll', 'generate-payslips', 'manage-deductions', 'manage-bonuses',
            'request-loan', 'approve-loan', 'view-loan-history',
            'manage-performance', 'view-performance', 'set-kpis', 'manage-appraisals',
            'manage-job-postings', 'view-applications', 'schedule-interviews', 'onboard-employee',
            'manage-training', 'view-training', 'track-training-completion',
            'view-reports','view-financial-reports','view-performance-reports',
        ];

        
        
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        
        $adminRole->syncPermissions($permissions); // Admin has all

        //HR
        $hrPermissions = [
            'manage-employees','view-employees',
            'manage-departments','manage-job-postings','view-applications',
            'apply-leave','approve-leave','view-leave','manage-leave-types','view-leave-reports',
            'manage-attendance','view-attendance','manage-shifts','view-late-arrivals',
            'manage-payroll','view-payroll','generate-payslips',
            'request-loan','approve-loan','view-loan-history',
            'manage-performance','view-performance','set-kpis','manage-appraisals',
            'manage-training','view-training','track-training-completion',
            'view-reports','view-financial-reports','view-performance-reports',
            'view-blogs', // HR can view blogs if needed
        ];
        $hrRole->syncPermissions($hrPermissions);

        // Employee role: limited acces
        $employeePermissions = [
            'view-employees',
            'apply-leave','view-leave',
            'view-attendance','view-payroll',
            'view-training','track-training-completion',
            'view-reports','view-performance-reports',
            'view-blogs', // optional: employee can view blogs
        ];
        $employeeRole->syncPermissions($employeePermissions);

    
        // asssign Chief Admin role to admin user
        
        $admin->assignRole($adminRole);

        echo "✅ Roles and permissions seeded successfully.\n";
    }
}