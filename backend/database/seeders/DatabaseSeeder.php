<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::create(['name' => 'administrator']);
        $salesRole = Role::create(['name' => 'sales_representative']);
        $confirmerRole = Role::create(['name' => 'confirmer']);
        $agentRole = Role::create(['name' => 'agent']);

        // Create Permissions
        $permissions = [
            // Lead permissions
            'view_leads',
            'create_leads',
            'edit_leads',
            'delete_leads',
            'assign_leads',
            
            // Project permissions
            'view_projects',
            'create_projects',
            'edit_projects',
            'delete_projects',
            
            // Calendar permissions
            'view_calendar',
            'create_events',
            'edit_events',
            'delete_events',
            
            // Document permissions
            'view_documents',
            'upload_documents',
            'delete_documents',
            
            // User management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_roles',
            
            // Dashboard
            'view_dashboard',
            'view_statistics',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        
        $salesRole->givePermissionTo([
            'view_leads', 'create_leads', 'edit_leads', 'assign_leads',
            'view_projects', 'create_projects', 'edit_projects',
            'view_calendar', 'create_events', 'edit_events',
            'view_documents', 'upload_documents',
            'view_dashboard', 'view_statistics',
        ]);
        
        $confirmerRole->givePermissionTo([
            'view_leads', 'edit_leads',
            'view_projects', 'edit_projects',
            'view_calendar', 'create_events',
            'view_documents', 'upload_documents',
            'view_dashboard',
        ]);
        
        $agentRole->givePermissionTo([
            'view_leads', 'create_leads',
            'view_projects',
            'view_calendar',
            'view_documents',
            'view_dashboard',
        ]);

        // Create default users
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+33123456789',
            'is_active' => true,
        ]);
        $admin->assignRole('administrator');

        $sales = User::create([
            'first_name' => 'Sales',
            'last_name' => 'Representative',
            'email' => 'sales@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+33123456790',
            'is_active' => true,
        ]);
        $sales->assignRole('sales_representative');

        $confirmer = User::create([
            'first_name' => 'Confirmer',
            'last_name' => 'User',
            'email' => 'confirmer@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+33123456791',
            'is_active' => true,
        ]);
        $confirmer->assignRole('confirmer');

        $agent = User::create([
            'first_name' => 'Agent',
            'last_name' => 'User',
            'email' => 'agent@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+33123456792',
            'is_active' => true,
        ]);
        $agent->assignRole('agent');
    }
}
