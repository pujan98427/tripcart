<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\User;
use App\Models\UserAgency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgencyAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::all();
        foreach ($agencies as $agency) {
            if (!UserAgency::where('user_id', $agency->user_id)->where('agency_id', $agency->id)->exists()) {
                $user = User::find($agency->user_id);
                $userAgency = new UserAgency();
                $userAgency->user_id = $agency->user_id;
                $userAgency->agency_id = $agency->id;
                $userAgency->designation = $user->designation ?? null;
                $userAgency->save();
            }
        }

        $users = User::all();
        foreach ($users as $user) {
            if (!UserAgency::where('user_id', $user->id)->where('agency_id', $user->agency_id)->exists()) {
                $userAgency = new UserAgency();
                $userAgency->user_id = $user->id;
                $userAgency->agency_id = $user->agency_id;
                $userAgency->designation = $user->designation ?? null;
                $userAgency->save();
            }
        }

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
