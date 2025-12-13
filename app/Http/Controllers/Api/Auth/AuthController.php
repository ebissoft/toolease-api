<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use Exception;
use App\Http\Helpers\Message;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\LoginResource;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use Spatie\Permission\Traits\HasRoles;

use App\Models\User;

class AuthController extends Controller
{
    use HasRoles;

    /**
     * Login method
     */
    public function login(LoginRequest $request)
    {
        $store_id = 0;
        $data = $request->validated();

        $user = User::where('login_id', $data['login_id'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return Message::sendError('Login Id or Password incorrect');
        }

        $model = DB::table('users')->select(
            'users.id',
            'users.name as name',
            'users.login_id as login_id',
            'users.email as email',
            'users.mobile as mobile',
            'model_has_roles.role_id as role_id',
            'roles.name as role_name',
            'stores.id as store_id',
            'stores.store_name as store_name',
        )
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->leftJoin('stores', 'users.store_id', '=', 'stores.id')
            ->where('model_has_roles.model_type', 'App\Models\User')
            ->where('users.id', $user->id)
            ->get();

        foreach ($model as $rec) {
            if (!$rec->store_id) {
                $rec->store_name = "No Store Assigned";
                $store_id = 0;
            } else {
                $rec->store_name = $rec->store_name;
                $store_id = $rec->store_id;
            }
            $data = [
                'id'        => $rec->id,
                'name'      => $rec->name,
                'login_id'  => $rec->login_id,
                'email'     => $rec->email,
                'mobile'    => $rec->mobile,
                'role_id'   => $rec->role_id,
                'role_name' => $rec->role_name,
                'store_name' => $rec->store_name,
                'store_id'  => $store_id,
                'auth_key'  => $user->createToken('auth_token')->plainTextToken,
            ];
        }


        return Message::sendSuccess("Successfully Loggedin", $data);
    }

    /**
     * Logout method
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        $cookie = cookie()->forget('token');

        return response()->json([
            'message' => 'Logged out successfully!'
        ])->withCookie($cookie);
    }

    /**
     * List all users
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        if ($user->hasPermissionTo('list-user')) {
            $model = DB::table('users')->select(
                'users.id',
                'users.name as name',
                'users.login_id as login_id',
                'users.email as email',
                'users.mobile as mobile',
                'roles.id as role_id',
                'roles.name as role',
                'users.dept_id',
                'departments.dept_name as dept_name',
            )
                ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->leftJoin('departments', 'users.dept_id', '=', 'departments.id')
                ->where('model_has_roles.model_type', 'App\Models\User')
                ->orderBy('users.name', 'asc')
                ->get();

            if (!$model) {
                return Message::recordNotFound();
            } else {
                return Message::sendSuccess("Total number of users: " . count($model), $model);
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * Create a new user
     */
    public function register(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasPermissionTo("create-user")) {
            return Message::forbiddenRequest();
        }
        try {
            $request->validate([
                'name'      => 'required|string',
                'login_id'  => 'required|string|unique:users',
                'password'  => 'required|string|min:8',
                'email'     => 'required|string|email|unique:users',
                'mobile'    => 'string|min:10|max:10',
                'role'      => 'required|integer|exists:roles,id',
            ]);

            DB::beginTransaction();
            $modelUser = User::create(
                array(
                    'name'      => $request->name,
                    'login_id'  => $request->login_id,
                    'mobile'    => $request->mobile,
                    'email'     => $request->email,
                    'password'  => Hash::make($request->password),
                    'store_id'  => $request->store_id,
                    'dept_id'  => $request->dept_id,
                )
            );
            $newUser = User::find($modelUser->id);

            $role = Role::select('name')->where('id', $request->role)->first();
            if ($role) {
                $newUser->assignRole($role->name);
            } else {
                return Message::sendError("Role not found");
            }

            $dept_name = "";
            $departments = DB::table('departments')->select('dept_name')->where('id', $request->dept_id)->get();
            if ($departments) {
                foreach ($departments as $department) {
                    $dept_name = $department->dept_name;
                }
            } else {
                $dept_name = "";
                return Message::sendError("Department not found");
            }

            $store_name = "";
            $stores = DB::table('stores')->select('store_name')->where('id', $request->store_id)->get();
            if ($stores) {
                foreach ($stores as $store) {
                    $store_name = $store->store_name;
                }
            } else {
                $store_name = "";
                return Message::sendError("Store not found");
            }

            DB::commit();

            $data = [
                'id'            => $newUser->id,
                'name'          => $request->name,
                'login_id'      => $request->login_id,
                'email'         => $request->email,
                'mobile'        => $request->mobile,
                'password'      => $request->password,
                'user_role'     => $role->name,
                'store_name'    => $store_name,
                'dept_name'     => $dept_name,
            ];
            return Message::sendSuccess("User created successfully", $data);
        } catch (Exception $e) {
            DB::rollBack();
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendExceptions($e);
            // return Message::sendError("Errors returned by Register User: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Show User
     */
    public function show(int $id)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        if (!$user->hasPermissionTo("view-user")) {
            return Message::forbiddenRequest();
        }

        try {
            $model = DB::table('users')->select(
                'users.id',
                'users.name as name',
                'users.login_id as login_id',
                'users.email as email',
                'users.mobile as mobile',
                'roles.id as role_id',
                'roles.name as role',
                'users.store_id as store_id',
                'stores.store_name as store_name',
                'users.dept_id',
                'departments.dept_name as dept_name',
            )
                ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->leftJoin('stores', 'users.store_id', '=', 'stores.id')
                ->leftJoin('departments', 'users.dept_id', '=', 'departments.id')
                ->where('model_has_roles.model_type', 'App\Models\User')
                ->where('users.id', $id)
                ->get();

            if (!$model) {
                throw new exception;
            } elseif (count($model) == 0) {
                return Message::recordNotFound();
            } else {
                return Message::sendSuccess("Total number of users: " . count($model), $model);
            }
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendExceptions($e);
        }
    }

    /**
     * Update User
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasPermissionTo("edit-user")) {
            return Message::forbiddenRequest();
        }

        try {
            $model = User::find($request->id);
            $model->name = $request->name;
            $model->email = $request->email;
            $model->mobile = $request->mobile;

            if ($user->hasRole('Administrator')) {
                $model->store_id = $request->store_id;
            }

            $model->save();

            $model = DB::table('users')->select(
                'users.id',
                'users.name as name',
                'users.login_id as login_id',
                'users.email as email',
                'users.mobile as mobile',
                'roles.name as role',
                'stores.store_name as store_name',
            )
                ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('model_has_roles.model_type', 'App\Models\User')
                ->leftJoin('stores', 'users.store_id', '=', 'stores.id')
                ->where('users.id', $request->id)
                ->get();

            if ($model) {
                return Message::sendSuccess("Record updated successfully", $model);
            } else {
                return Message::sendError("Record updation failed");
            }
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Show User: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Toggle User Active/Inactive
     */
    public function destroy(string $id)
    {
        $user = Auth::user();

        if ($user->role === "admin") {
            $model = (User::where('id', $id)->first());
            if ($model) {
                $model->delete();
                // $recordSet = new DeptCollection(Department::all()->where('deleted_at', null));
                return Message::sendSuccess("Record successfully deleted");
            } else {
                return Message::recordNotFound();
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'oldpassword' => ['required', 'string', 'min:8'],
            'newpassword' => ['required', 'string', 'min:8']
        ]);

        $currentPasswordStatus = Hash::check($request->oldpassword, Auth::user()->password);
        if ($currentPasswordStatus) {
            User::findOrFail(Auth::user()->id)->update([
                'password' => Hash::make($request->newpassword),
            ]);

            return Message::sendSuccess('Password Updated Successfully');
        } else {
            return Message::sendError('Current Password does not match with Old Password');
        }
    }

    /**
     * Reset Password
     * @param int $id : ID of the user record
     */
    public function resetPassword(int $id)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        try {
            $charSet = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $length = 10; // Length of the password
            $newPassword = substr(str_shuffle($charSet), 0, $length);

            $success = User::findOrFail($id)->update([
                'password' => Hash::make($newPassword),
            ]);

            if ($success) {
                return Message::sendSuccess("Password reset successfully. New Password: " . $newPassword);
            } else {
                return Message::sendError("Password reset not successfull.");
            }
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Reset Password: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Create user Role
     */
    public function createRole(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'role_name' => 'required|string|max:255|unique:roles,name',
        ]);

        try {
            $role = Role::create([
                'name' => $request->role_name,
            ]);

            return Message::sendSuccess("Role created successfully", $role);
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Create Role: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Edit Role Name
     * @param: int $id : ID of the role record
     * @bode: string $name : New name of the role
     */
    public function editRoleName(Request $request, int $id)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
        ]);

        try {
            $role = Role::findOrFail($id);
            $role->update([
                'name' => $request->name,
            ]);

            return Message::sendSuccess("Role updated successfully", $role);
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Edit Role Name: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Get list of roles
     */
    public function getRoles()
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $roles = Role::all();

        if (!$roles) {
            return Message::sendError("No Roles found");
        } else {
            return Message::sendSuccess("Total number of Roles: " . count($roles), $roles);
        }
    }

    /**
     * Change User Role
     */
    public function changeRole(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        try {
            $request->validate([
                'user_id' => 'required|integer|exists:users,id',
                'new_role_id' => 'required|integer|exists:roles,id',
            ]);

            $model = User::find($request->user_id);
            if ($model) {
                // Remove all roles from the user
                $modelHasRoles = DB::table('model_has_roles')
                    ->where('model_id', $model->id)
                    ->where('model_type', 'App\Models\User')
                    ->get();
                if ($modelHasRoles) {
                    foreach ($modelHasRoles as $rec) {
                        $model->removeRole($rec->role_id);
                    }
                }
                // Assign new role to the user
                $model->assignRole($request->new_role_id);

                // Get the role name
                $role = DB::table('roles')->select('name')->where('id', $request->new_role_id)->first();
                if ($role) {
                    if ($role->name != "Store Incharge" && $role->name != "Site Engineer") {
                        $model->store_id = 0;
                        if (!$model->save()) {
                            return Message::sendError("Failed to update user role");
                        } else {
                            // Get the updated user details
                            $model = DB::table('users')->select(
                                'users.id',
                                'users.name as name',
                                'users.login_id as login_id',
                                'users.email as email',
                                'users.mobile as mobile',
                                'users.store_id as store_id',
                                'roles.id as role_id',
                                'roles.name as role',
                            )
                                ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                                ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->where('model_has_roles.model_type', 'App\Models\User')
                                ->where('users.id', $request->user_id)
                                ->get();

                            return Message::sendSuccess("Role updated successfully", $model);
                        }
                    }
                } else {
                    return Message::sendError("Role not found");
                }
            } else {
                return Message::recordNotFound("User not found");
            }
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Change User Role: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Get User Role
     * 
     * @param int $id : ID of the user record
     */
    public function getUserRole(int $id)
    {
        $model = DB::table('users')->select(
            'users.id',
            'roles.id as role_id',
            'roles.name as role',
        )
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('model_has_roles.model_type', 'App\Models\User')
            ->where('users.id', $id)
            ->get();

        if (!$model) {
            return Message::sendError("User not found");
        } else {
            return Message::sendSuccess("User Role: : ", $model);
        }
    }

    /**
     * Get Site Engineer and Store Incharge IDs
     */
    public function getSiteEngineerStoreInchargeRoleIds()
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        $siteEngineerIds = DB::table('roles')
            ->select('id')
            ->where('name', 'Site Engineer')
            ->first('id');

        $storeInchargeIds = DB::table('roles')
            ->select('id')
            ->where('name', 'Store Incharge')
            ->first('id');

        $data = [
            'site_engineer_ids' => $siteEngineerIds,
            'store_incharge_ids' => $storeInchargeIds
        ];
        return Message::sendSuccess("Site Engineer and Store Incharge IDs retrieved successfully.", $data);
    }



    /**
     * List all Permissions
     */
    public function getPermissions()
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        if ($user->hasRole("Administrator")) {
            $permissions = Permission::all();

            if (!$permissions) {
                return Message::sendError("No Permissions found");
            } else {
                return Message::sendSuccess("Total number of Permissions: " . count($permissions), $permissions);
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * List all Permissions for a given Role
     */
    public function getRolePermissions(int $role_id)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }

        if ($user->hasRole("Administrator")) {
            $role = Role::find($role_id);
            if (!$role) {
                return Message::sendError("Role not found");
            } else {
                $permissions = $role->permissions;

                if (!$permissions) {
                    return Message::sendError("No Permissions found for the given Role");
                } else {
                    return Message::sendSuccess("Total number of Permissions for the given Role: " . count($permissions), $permissions);
                }
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * Create a Permission
     * @body: string $name : Name of the permission
     */
    public function createPermission(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        try {
            $permission = Permission::create([
                'name' => $request->name,
            ]);

            return Message::sendSuccess("Permission created successfully", $permission);
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Create Permission: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Edit permission name
     * @param: int $id : ID of the permission record
     * @bode: string $name : New name of the permission
     */
    public function editPermissionName(Request $request, int $id)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
        ]);

        try {
            $permission = Permission::findOrFail($id);
            $permission->update([
                'name' => $request->name,
            ]);

            return Message::sendSuccess("Permission updated successfully", $permission);
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Edit Permission Name: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Assign Permission to a Role
     * @body: int $role_id : ID of the role
     * @body: int $permission_id : ID of the permission
     */
    public function assignPermissionToRole(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
            'permission_id' => 'required|integer|exists:permissions,id',
        ]);

        try {
            $role = Role::find($request->role_id);
            if (!$role) {
                return Message::sendError("Role not found");
            }

            $permission = Permission::find($request->permission_id);
            if (!$permission) {
                return Message::sendError("Permission not found");
            }

            $role->givePermissionTo($permission->name);
            
            // Alternatively, you can use the following code to assign permission to role
            // without using Spatie's built-in methods.
            // Make sure to uncomment the DB facade at the top of this file.
            // Also, ensure that the combination of role_id and permission_id is unique in the role_has_permissions table.
            // You may need to add a unique constraint in the database for this.
            // This is to prevent duplicate entries if the same permission is assigned multiple times to the same role.
            // You can handle the duplicate entry error using try-catch block if needed.
            // $existing = DB::table('role_has_permissions')
            //     ->where('role_id', $request->role_id)
            //     ->where('permission_id', $request->permission_id)
            //     ->first();
            // if ($existing) {
            //     return Message::sendError("Permission already assigned to Role");
            // }        

            // DB::table('role_has_permissions')->insert([
            //     'role_id'       => $request->role_id,
            //     'permission_id' => $request->permission_id,
            // ]);

            return Message::sendSuccess("Permission assigned to Role successfully", [
                'role'        => $role,
                'permission'  => $permission
            ]);
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Assign Permission to Role: " . $e->getMessage(), $errors);
        }
    }

    /**
     * Remove Permission from a Role
     * @body: int $role_id : ID of the role
     * @body: int $permission_id : ID of the permission 
     */
    public function revokePermissionsFromRole(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return Message::forbiddenRequest();
        }
        if (!$user->hasRole("Administrator")) {
            return Message::forbiddenRequest();
        }

        $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
            'permission_id' => 'required|integer|exists:permissions,id',
        ]);

        try {
            $role = Role::find($request->role_id);
            if (!$role) {
                return Message::sendError("Role not found");
            }

            $permission = Permission::find($request->permission_id);
            if (!$permission) {
                return Message::sendError("Permission not found");
            }

            $role->revokePermissionTo($permission->name);

            return Message::sendSuccess("Permission removed from Role successfully", [
                'role'      => $role,
                'permission' => $permission
            ]);
        } catch (Exception $e) {
            $errors = [
                "System error message" => $e->getMessage(),
                "System error code" => $e->getCode(),
                "File" => $e->getFile(),
                "Line" => $e->getLine()
            ];
            return Message::sendError("Errors returned by Remove Permission from Role: " . $e->getMessage(), $errors);
        }
    }
}
