<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserAgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $users->each(function ($user) {
            if ($user and $user->agency_id) {
                $userAgency = new \App\Models\UserAgency();
                $userAgency->agency_id = $user->agency_id;
                $userAgency->user_id = $user->id;
                $userAgency->designation = $user->designation ?? null;
                $userAgency->save();
            }
        });

        $permissions = DB::table('model_has_permissions')->get();
        foreach ($permissions as $permission) {
            $user = User::find($permission->model_id);
            if ($user) {
                DB::table('model_has_permissions')
                    ->where('permission_id', $permission->permission_id)
                    ->where('model_id', $permission->model_id)
                    ->update(['agency_id' => $user->agency_id]);
            }
        }
    }
}
