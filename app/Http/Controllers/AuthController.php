<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\ResetUserPassword;
use App\Enums\UserType;
use App\Http\Requests\Account\UpdateAgencyProfileRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use App\Http\Requests\AgencyUserRequest;
use App\Http\Resources\User\AgencyResource;
use App\Http\Resources\User\PermissionResource;
use App\Http\Resources\User\UserPaginatedResource;
use App\Http\Resources\User\UserResource;
use App\Response\ApiResponse;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Resources\InitialUserResource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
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

            return ApiResponse::success([], 'Password changed successfully.', 200);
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
            $authUser = auth()->user();
            $agency = $authUser->agency;

            if (User::where('username', $request->username)->where('agency_id', $agency->id)->where('id', '<>', auth()->user()->id)->exists()) {
                return ApiResponse::error([], 'Username is already taken.', 200);
            }

            return ApiResponse::success([], 'Username is available', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }


    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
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
            'security_key' => 'required|string'
        ]);
        $authUser = auth()->user();
        $agency = $authUser->agency;

        if ($authUser->getUserType() != UserType::TRAVELADMIN->value){
            // return
        }
        try{
            if ($request->security_key === $agency->title) {
                //delete account
                $user = User::findOrFail($authUser->id);
                $user->delete();
                return ApiResponse::success([], 'Account deleted successfully.', 200);
            }
            return ApiResponse::error([], 'Security text mismatch.', 422);
        }
        catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function getAgencyProfile(): JsonResponse
    {
        try{
            $authUser = auth()->user();
            $agencyData = $authUser->agency;
            if (!blank($agencyData)){
                $agency = new AgencyResource($agencyData);
                return ApiResponse::successObject($agency, 'success', 200);
            }else{
                throw new \Exception('Agency profile not available');
            }

        }catch (\Exception $exception){
            return ApiResponse::error([],$exception->getMessage());
        }
    }

    public function updateAgencyProfile(UpdateAgencyProfileRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try{
            $authUser = auth()->user();
            $agency = $authUser->agency;
            $agency->title = $request->title;
            $agency->phone_code = $request->phone_code;
            $agency->phone_number = $request->phone_number;
            $agency->address1 = $request->address1;
            $agency->address2 = $request->address2;
            $agency->city = $request->city;
            $agency->state = $request->state;
            $agency->country_id = $request->country_id;
            $agency->zipcode = $request->zipcode;
            $agency->save();

            DB::commit();
            return ApiResponse::success([], 'Agency profile updated successfully.', 200);
        }catch (ModelNotFoundException|\Exception $exception){
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function storeAgencyUser(AgencyUserRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try{
            $authUser = auth()->user();
            $agency = $authUser->agency;

            $returnMessage = 'User added successfully.';
            if (isset($request->id) AND !blank($request->id)){
                $user = User::findOrFail($request->id);
                $returnMessage = 'User updated successfully.';
            }else{
                $user = new User();
            }
            $user->slug = Str::slugify(User::class, $request->first_name . ' ' . $request->last_name);
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->designation = $request->designation;
            $user->agency_id = $agency->id;
            $user->user_type = UserType::TRAVELAGENT;
            $user->password = Hash::make('tripcart');
            $user->save();

            // store user permission
            $userPermissionInput = $request->permission;
            if (!blank($userPermissionInput)){
                foreach ($userPermissionInput as $key => $value){
                    if ($value){
                        $user->givePermissionTo($key);
                    }else{
                        $user->revokePermissionTo($key);
                    }
                }
            }

            $userData = new UserResource($user);
            DB::commit();

            // Send password reset email to user
//            $token = Password::getRepository()->create($user);
//            $token = app(PasswordBroker::class)->createToken($user);
//            $url = PasswordReset::createUrlUsing($token);
//            dd($url);
//            Mail::to($request->all()['email'])->send(new \App\Mail\ResetPassword($url));
////            Mail::to($request->email)->send(new ResetPassword($user, $user->email, $user->getRememberToken());
//
//            $resetLink = url('/password/reset', $token) . '?email=' . urlencode($request->email);
//
//            // Send the reset link via email
//            Mail::send('emails.password_reset', ['resetLink' => $resetLink], function ($message) use ($request) {
//                $message->to($request->email);
//                $message->subject('Password Reset Request');
//            });



//            Mail::send(['text' => 'mail.password-reset'], ['token' => $token], function (Message $message) use ($user) {
//                $message->subject(config('app.name') . ' Password Reset Link');
//                $message->to($user->email);
//            });

            $credentials = ['email' => 'apple@gmail.com'];
            $response = Password::sendResetLink(['email' => $request->email], function (Message $message) {
                $message->subject('Password');
            });
//dd($response);
            return ApiResponse::successObject($userData, $returnMessage, 200);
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
            $query->where('user_type','<>', UserType::TRAVELADMIN->value);
            if (!blank($filter)){
                $query->where(function($q) use ($filter) {
                    $q->orWhere('first_name', 'LIKE', '%'.$filter.'%');
                    $q->orWhere('last_name', 'LIKE', '%'.$filter.'%');
                });

            }
            $result = $query->paginate($perPage)->withQueryString();

            $users = (new UserPaginatedResource($result))->response()->getData(true);

            return ApiResponse::successObject($users, 'success', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function getUserById($userId): JsonResponse
    {
        try{
            $authUser = auth()->user();
            $agency = $authUser->agency;

            $query = User::query();
            $query->where('id', $userId);
            $query->where('agency_id', $agency->id);
            $result = $query->firstOrFail();
            $user = new UserResource($result);

            $permission = PermissionResource::collection($result->getAllPermissions());

            return ApiResponse::successObject((object)compact('user', 'permission'), 'success', 200);
        }
        catch (ModelNotFoundException|\Exception $exception){
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function deleteAgencyUser(Request $request): JsonResponse
    {
        $input = $request->userId;
        try{
            if (is_array($input)){
                $users = User::whereIn('id', $input)->get();
                foreach ($users as $user){
                    if (!blank($user->avatar)){
                        Storage::delete($user->avatar);
                    }
                    $user->delete();
                }
            }else{
                $user = User::findOrFail($input);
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
