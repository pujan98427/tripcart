<?php

namespace App\Http\Controllers;

use App\Enums\UserType;
use App\Http\Resources\User\UserPaginatedResource;
use App\Response\ApiResponse;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Resources\InitialUserResource;
use App\Models\User;
use App\Services\GalleryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function authUser(Request $request): JsonResource
    {
        return new InitialUserResource($request->user());
    }

    public function changePassword(PasswordUpdateRequest $request): JsonResponse
    {
        try{
            $user = User::where('id', auth()->id())->first();

            if (!$user) {
                return ApiResponse::error([], 'The user with the email address not found');
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            return ApiResponse::noContent();
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function checkUsername(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|max:50|string'
        ]);

        try {
            if (User::where('username', $request->username)->where('id', '<>', auth()->user()->id)->exists()) {
                return ApiResponse::error([], 'Username is already taken.', 200);
            }

            return ApiResponse::success([], 'Username is available', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }

    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => 'required'
        ]);

        try{
            $authUser = auth()->user();

            $path = $request->file('avatar')->store('avatar', 'public');

            if (!blank($authUser->avatar)) {
                Storage::delete($authUser->avatar);
            }

            $authUser->avatar = $path;
            $authUser->save();

            return ApiResponse::success([], 'Avatar uploaded successfully.', 200);
        }catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'bio' => 'nullable|string',
            'timezone_id' => 'nullable|integer',
            'facebook' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'twitter' => 'nullable|string',
            'youtube' => 'nullable|string',
        ]);

        try{
            $authUser = auth()->user();

            $authUser->username = $request->username;
            $authUser->first_name = $request->first_name;
            $authUser->last_name = $request->last_name;
            $authUser->bio = $request->bio;
            $authUser->timezone_id = $request->timezone_id;
            $authUser->facebook_link = $request->facebook_link;
            $authUser->instagram_link = $request->instagram_link;
            $authUser->linkedin_link = $request->linkedin_link;
            $authUser->twitter_link = $request->twitter_link;
            $authUser->youtube_link = $request->youtube_link;
            $authUser->avatar = $request->avatar;
            $authUser->save();

            return ApiResponse::success([], 'Profile uploaded successfully.', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function deleteAccount(Request $request): JsonResponse
    {
        $request->validate([
            'security_text' => 'required|string'
        ]);
        $authUser = auth()->user();
        $agency = $authUser->agency;

        try{
            if ($request->security_text === $agency->title) {
                //delete account
                return ApiResponse::success([], 'Account deleted successfully.', 200);
            }
            return ApiResponse::error([], 'Security text mismatch.', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function updateAgency(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string',
            'phone_number' => 'required|string',
            'address1' => 'required|string',
            'address2' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'zipcode' => 'required|string',
        ]);
        try{
            $authUser = auth()->user();
            $agency = $authUser->agency;
            $agency->title = $request->title;
            $agency->phone_number = $request->phone_number;
            $agency->address1 = $request->address1;
            $agency->address2 = $request->address2;
            $agency->city = $request->city;
            $agency->country = $request->country;
            $agency->zipcode = $request->zipcode;
            $agency->save();

            return ApiResponse::success([], 'Account deleted successfully.', 200);
        }catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function storeAgencyUser(Request $request): JsonResponse
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'designation' => 'nullable',
            'permission' => 'array'
        ]);

        DB::beginTransaction();
        try{
            $authUser = auth()->user();
            $agency = $authUser->agency;

            if (isset($request->id) AND !blank($request->id)){
                $user = User::findOrFail($request->id);
            }else{
                $user = new User();
            }
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->designation = $request->designation;
            $user->agency_id = $agency->id;
            $user->user_type = UserType::TRAVELADMIN;
            $user->password = Hash::make('tripcart');
            $user->save();

            // store user permission


            DB::commit();
            return ApiResponse::success([], 'User added successfully.', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function listAgencyUsers(Request $request): JsonResponse
    {
        try{
            $authUser = auth()->user();
            $agency = $authUser->agency;

            $filter = $request->filter;
            $perPage = $request->perPage ?? 10;

            $query = User::query();
            $query->where('agency_id', $agency->id);
            if (!blank($filter)){
                $query->where('first_name', 'LIKE', $filter);
                $query->orWhere('last_name', 'LIKE', $filter);
                $query->orWhere('email', 'LIKE', $filter);
                $query->orWhere('phone', 'LIKE', $filter);
            }
            $result = $query->paginate($perPage);
            $users = new UserPaginatedResource($result);
            return ApiResponse::success($users, 'success', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function deleteAgencyUser($userId): JsonResponse
    {
        try{
            if (!is_array($userId)){
                throw new \Exception('Something went wrong');
            }

            $users = User::whereIn('id', $userId)->get();
            foreach ($users as $user){
                if (!blank($user->avatar)){
                    Storage::delete($user->avatar);
                }
                $user->delete();
            }
            return ApiResponse::success([], 'User removed successfully.', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }
}
