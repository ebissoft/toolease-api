<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
  public function run(): void
  {
    // Create roles
    $adminRole = Role::create(['name' => 'Administrator']);
    $departmentInchargeRole = Role::create(['name' => 'Department Incharge']);
    $engineerRole = Role::create(['name' => 'Site Engineer']);
    $storeInchargeRole = Role::create(['name' => 'Store Incharge']);
    $coordinatorRole = Role::create(['name' => 'Coordinator']);
    $accountantRole = Role::create(['name' => 'Accountant']);
    $topmanagementRole = Role::create(['name' => 'Top Management']);

    $permission_user = [
      'list-user',
      'view-user',
      'create-user',
      'edit-user',
      'delete-user',
    ];
    foreach ($permission_user as $permission) {
      $permission = Permission::create(['name' => $permission]);
      $adminRole->givePermissionTo($permission);
    }

    $permissions_list_view = [
      'list-tool-category',
      'view-tool-category',

      'list-tools',
      'view-tools',

      'list-departments',

      'list-stores',
      'view-stores',

      'list-tool-transaction',
      'view-tool-transaction',

      'list-indent',
      'view-indent',

      'list-inventory',
    ];
    foreach ($permissions_list_view as $permission) {
      $permission = Permission::create(['name' => $permission]);
      $adminRole->givePermissionTo($permission);
      $departmentInchargeRole->givePermissionTo($permission);
      $engineerRole->givePermissionTo($permission);
      $storeInchargeRole->givePermissionTo($permission);
      $coordinatorRole->givePermissionTo($permission);
      $accountantRole->givePermissionTo($permission);
      $topmanagementRole->givePermissionTo($permission);
    }

    $permissions_create_edit_delete_mst_1 = [
      'create-tool-category',
      'edit-tool-category',
      'delete-tool-category',

      'create-departments',
      'edit-departments',
      'delete-departments',

      'create-stores',
      'edit-stores',
      'delete-stores',
    ];
    foreach ($permissions_create_edit_delete_mst_1 as $permission) {
      $permission = Permission::create(['name' => $permission]);
      $adminRole->givePermissionTo($permission);
      $departmentInchargeRole->givePermissionTo($permission);
    }

    $permissions_create_edit_delete_mst_2 = [
      'create-tools',
      'edit-tools',
      'delete-tools',      
    ];
    foreach ($permissions_create_edit_delete_mst_2 as $permission) {
      $permission = Permission::create(['name' => $permission]);
      $departmentInchargeRole->givePermissionTo($permission);
      $storeInchargeRole->givePermissionTo($permission);
      $coordinatorRole->givePermissionTo($permission);
    }

    $permissions_create_edit_delete_approve_transaction = [
      'create-indent',
      'edit-indent',
      'delete-indent',

      'create-tool-transaction',
      'edit-tool-transaction',
      'delete-tool-transaction',

      'approve-tool-transaction',

      'create-opening-inventory',
      'edit-opening-inventory'
    ];
    foreach ($permissions_create_edit_delete_approve_transaction as $permission) {
      $permission = Permission::create(['name' => $permission]);
      $engineerRole->givePermissionTo($permission);
      $storeInchargeRole->givePermissionTo($permission);
      $coordinatorRole->givePermissionTo($permission);
    }

    $permission_approve_reject_indent = [
      'approve-indent',
      'reject-indent',
    ];
    foreach ($permission_approve_reject_indent as $permission) {
      $permission = Permission::create(['name' => $permission]);
      $adminRole->givePermissionTo($permission);
      $departmentInchargeRole->givePermissionTo($permission);
    }
  }
}
