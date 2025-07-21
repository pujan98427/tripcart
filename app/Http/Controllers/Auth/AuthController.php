<?php

namespace App\Http\Controllers\Auth;

use App\CacheService\TranslationCacheService;
use App\Enums\UserType;
use App\Events\UserRegistered;
use App\Http\Requests\Account\UpdateAgencyProfileRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use App\Http\Requests\AgencyUserRequest;
use App\Http\Resources\User\AgencyResource;
use App\Http\Resources\User\PermissionResource;
use App\Http\Resources\User\UserPaginatedResource;
use App\Http\Resources\User\PublicUserResource;
use App\Models\Agency;
use App\Models\OAuthProvider;
use App\Models\PasswordReset;
use App\Notifications\AgencyDeletedNotification;
use App\Notifications\UserAddedNotification;
use App\Notifications\UserJoinedNotification;
use App\Response\ApiResponse;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Resources\User\AuthUserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserEmailRequest;
use App\Http\Resources\Webhook\WebhookRegisteredUserResource;
use App\Mail\NewUserEmailVerification;
use App\Models\BlogPage;
use App\Models\Country;
use App\Models\GatewayMethodConset;
use App\Models\Language;
use App\Models\Post;
use App\Models\SequenceEntry;
use App\Models\UserAgency;
use App\Models\Translation;
use App\Models\UserToggle;
use App\Notifications\PasswordResetRequestNotification;
use App\Notifications\PasswordResetSuccessNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Stripe\OAuth;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\WebhookServer\WebhookCall;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                throw ValidationException::withMessages([
                    'email' => ['These credentials do not match our records.']
                ]);
            }

            $user = User::query()
                ->where('id', auth()->id())
                ->withCount('agencies')
                ->with(['agencies', 'timezone'])
                ->first();

            if (!$user->is_active) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => ['Your account is disabled. Please contact support.']
                ]);
            }

            return ApiResponse::success(['user' => new AuthUserResource($user)], 'Login successful', 200);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw $e;
        }
    }
    public function authUser(Request $request): JsonResource
    {
        $user = User::query()
            ->where('id', auth()->id())
            ->withCount('agencies')
            ->with(['agencies', 'timezone'])
            ->first();
        return new AuthUserResource($user);
    }

    public function changePassword(PasswordUpdateRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $user = User::where('id', auth()->id())->first();

            if (!$user) {
                return ApiResponse::error([], 'The user with the email address not found');
            }

            if (blank($request->old_password)) {
                if (!Hash::check(config('travel-sass.default_password'), $user->password)) {
                    return ApiResponse::error([], 'The old password does not match', 422);
                }
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            DB::commit();

            return ApiResponse::success([], 'Password changed successfully.', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function changeVerificationEmail(UserEmailRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();
            if (!$user) {
                return ApiResponse::error([], 'The specified user could not be found.', 404);
            }
            $user->update(['email' => $request->email]);
            // Send verification email notification
            if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail) {
                $user->sendEmailVerificationNotification();
            }
            DB::commit();
            return ApiResponse::success([], 'A verification email has been sent to the new address. Please check your inbox.', 200);
        } catch (\Throwable $exception) {
            DB::rollBack();
            return ApiResponse::error([], 'An error occurred while updating the email address. Please try again later.', 500);
        }
    }


    public function changeSitePassword(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $agency = userAgency();
            $agency->site_password = $request->site_password;
            $agency->save();
            DB::commit();
            return ApiResponse::success([], 'Site password changed successfully.', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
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

            if (User::where('slug', $request->username)->where('agency_id', $agency->id)->where('id', '<>', auth()->user()->id)->exists()) {
                return ApiResponse::error([], 'This username is already taken.', 200);
            }

            return ApiResponse::success([], 'This username is available.', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }

    public function checkSubdomain(Request $request): JsonResponse
    {
        $request->validate([
            'subdomain' => ['required', 'string', 'max:75'],
        ]);

        try {
            if (Agency::where('domain', $request->subdomain)->where('id', '<>', $request->agency_id)->exists()) {
                return ApiResponse::error([], 'This subdomain is already taken.', 200);
            }

            return ApiResponse::success([], 'Website available', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }


    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        try {
            $authUser = auth()->user();
            // Handle change in email address
            $isEmailChanged = false;
            if ($authUser->email != $request->email && $request->email != $authUser->new_user_email) {
                $authUser->new_user_email = $request->email;
                $authUser->new_user_email_verified_at = null;
                $isEmailChanged = true;
            }
            $authUser->slug = $request->username;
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

            // Send the verification email if email address is changed
            if ($isEmailChanged) {
                Mail::to($authUser->new_user_email)->send(new NewUserEmailVerification($authUser));
            }
            return ApiResponse::success([], 'Profile updated successfully.', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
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

        if ($authUser->getUserType() != UserType::TRAVELADMIN->value) {
            return ApiResponse::error([], 'Unauthorized Action.', 403);
        }
        DB::beginTransaction();
        try {
            if (strtolower($request->security_key) === strtolower($agency->title)) {
                /*
                 * Send agency site deleted email to admin
                 */
                $admin = User::find($agency->user_id);
                $admin->notify(new AgencyDeletedNotification());

                /**
                 * Delete posts
                 */
                Post::where('agency_id', $agency->id)->delete();
                BlogPage::where('agency_id', $agency->id)->delete();

                /*
                 * Delete agency related data
                 */
                GatewayMethodConset::where('agency_id', $agency->id)->delete();

                /**
                 * Delete User's access from UserAgency (user_agencies table)
                 */
                UserAgency::where('agency_id', $agency->id)->delete();

                /*
                 * Delete agency
                 */
                $agency->delete();

                DB::commit();
                return ApiResponse::success([], 'Account deleted successfully.', 200);
            }
            return ApiResponse::error([], 'Security text mismatch.', 422);
        } catch (ModelNotFoundException | \Exception $exception) {
            DB::rollBack();
            Log::error($exception->getMessage());
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }

    public function getAgencyProfile(): JsonResponse
    {
        try {
            $authUser = auth()->user();
            // load agency with user relation and select only id and email
            $agencyData = $authUser->agency ? $authUser->agency->load('user:id,first_name,last_name,email') : null;
            if (!blank($agencyData)) {

                /**
                 * Generate site password if not available
                 */
                if (blank($agencyData->site_password)) {
                    $agencyData->site_password = \Illuminate\Support\Str::random(6);
                    $agencyData->save();
                }

                $agency = new AgencyResource($agencyData);
                return ApiResponse::successObject($agency, 'success', 200);
            } else {
                throw new \Exception('Agency profile not available');
            }
        } catch (\Exception $exception) {
            return ApiResponse::error([], $exception->getMessage());
        }
    }

    public function updateAgencyProfile(UpdateAgencyProfileRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $authUser = auth()->user();
            $agency = $authUser->agency;
            $agency->title = $request->title;
            $agency->phone_code_id = $request->phone_code_id;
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
        } catch (ModelNotFoundException | \Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    private function canAddUser()
    {
        $agency = userAgency();
        $agencyUsages = agencyUsages($agency->id);
        if ($agencyUsages['team_used'] >= $agencyUsages['team_size']) {
            return false;
        }
        return true;
    }

    public function storeAgencyUser(AgencyUserRequest $request): JsonResponse
    {
        if (!$this->canAddUser()) {
            return ApiResponse::error([], "You have exceeded the user limit.", 422);
        }
        DB::beginTransaction();
        try {
            /*
             * Get agency and Auth user
             */
            $agency = userAgency();
            $newUser = $request->has('id') && $request->id ? false : true;           

            if(!$newUser){
                $user = User::find($request->id);
                if(!$user){
                    return ApiResponse::error([], "Trying to update a non-existing user.", 422);
                }
                $user->update([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'designation' => $request->designation,
                ]);
                $returnMessage = 'User updated successfully.';
            }else{
                $user = User::create([
                    'password' => Hash::make(config('travel-sass.default_password')),
                    'slug' => Str::slugify(User::class, $request->first_name . ' ' . $request->last_name),
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'agency_id' => $agency->id,
                    'user_type' => UserType::TRAVELAGENT,
                ]);
                event(new UserRegistered($user));
                $returnMessage = 'User added successfully.';
            }
            /**
             * Add user to multi agency table (user_agencies)
             */
            $checkUserAgency = UserAgency::where('user_id', $user->id)->where('agency_id', $agency->id)->exists();
            if (!$checkUserAgency) {
                UserAgency::create([
                    'user_id' => $user->id,
                    'agency_id' => $agency->id,
                    'designation' => $request->designation
                ]);
            }

            /*
             * Assign roles to user
             */
            $userPermissionInput = $request->permission;
            if (!blank($userPermissionInput)) {
                foreach ($userPermissionInput as $permissionName => $value) {
                    if ($value) {
                        $permission = Permission::where('name', $permissionName)->first();
                        /**
                         * Update agency id in model_has_permissions table
                         */
                        DB::table('model_has_permissions')
                            ->updateOrInsert(
                                [
                                    'permission_id' => $permission->id,
                                    'model_id' => $user->id,
                                    'model_type' => get_class($user),
                                    'agency_id' => $agency->id
                                ],
                                [
                                    'permission_id' => $permission->id,
                                    'model_id' => $user->id,
                                    'model_type' => get_class($user),
                                    'agency_id' => $agency->id
                                ]
                            );
                    } else {
                        $permission = Permission::where('name', $permissionName)->first();
                        DB::table('model_has_permissions')
                            ->where([
                                'permission_id' => $permission->id,
                                'model_id' => $user->id,
                                'model_type' => get_class($user),
                                'agency_id' => $agency->id
                            ])
                            ->delete();
                    }
                }
            }

            $userData = new PublicUserResource($user);
            DB::commit();

            /*
             * Send password reset email to user on create
             */
            if (blank($request->id)) {
                $token = Password::getRepository()->create($user);
                $url = ($newUser) ? route('password.reset', ['token' => $token, 'context' => 'invitation']) : config('app.url') . '/dashboard';
                $reset = new PasswordReset();
                $reset->email = $user->email;
                $reset->token = $token;
                $reset->save();
                $authUser = auth()->user();
                $user->notify(new UserAddedNotification($authUser, $user, $agency, $url));
                if (!$newUser) {
                    $permissions = $user->getPermissionNames()->toArray();
                    $permissionName = $this->resolvePermissionName($permissions);
                    $permissionName = array_unique($permissionName);
                    $authUser->notify(new UserJoinedNotification($authUser, $user, $permissionName));
                }
            }
            return ApiResponse::successObject($userData, $returnMessage, 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function getResetPassword($token)
    {
        try {
            $context = request()->get('context');
            $reset = PasswordReset::where('token', $token)->firstOrFail();
            $user = User::where('email', $reset->email)->firstOrFail();
            return view('auth.reset-password', ['token' => $token, 'reset' => $reset, 'user' => $user, 'context' => $context]);
        } catch (ModelNotFoundException | \Exception $exception) {
            return redirect('/dashboard');
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
                'context' => 'nullable|string'
            ]);

            /**
             * Get user email from token
             */
            $token = PasswordReset::where('token', $request->token)->firstOrFail();

            /**
             * Update user password
             */
            $user = User::where('email', $token->email)->firstOrFail();
            $user->password = Hash::make($request->password);
            $user->email_verified_at = now();
            $user->save();

            /**
             * Delete token
             */
            PasswordReset::where('token', $request->token)->delete();

            /**
             * Get new user's roles
             */
            $permissions = $user->getPermissionNames()->toArray();
            $permissionName = $this->resolvePermissionName($permissions);
            $permissionName = array_unique($permissionName);
            $roles = '';
            if ($permissionName) {
                $roles = implode(', ', $permissionName);
            }

            $agency = $user->userAgency;
            $admin = User::find($agency->user_id);

            /**
             * If context is invitation
             * Send email to admin on user join
             * And notify user on join
             */

            if (($request->has('context')) and ($request->context == 'invitation')) {
                $admin->notify(new UserJoinedNotification($admin, $user, $roles));
            } else {
                $user->notify(new PasswordResetSuccessNotification());
            }

            /**
             * Authenticate user & set session
             * And redirect to dashboard
             */
            Auth::login($user, true);
            $request->session()->regenerate();
            return redirect('/dashboard');
        } catch (ModelNotFoundException | \Exception $exception) {
            Log::error($exception->getMessage());
            return back()->withErrors(['email' => 'Invalid Credentials'])->onlyInput('email');
        }
    }

    private function resolvePermissionName($permissionName): array
    {
        $permission = [];
        foreach ($permissionName as $name) {
            switch ($name) {
                case 'admin_access':
                    $name = 'Admin Access';
                    break;
                case 'manage_tours':
                    $name = 'Manage Tours';
                    break;
                case 'manage_posts':
                    $name = 'Manage Posts';
                    break;
                case 'manage_pages':
                    $name = 'Manage Pages';
                    break;
                default:
                    $name = '';
                    break;
            }
            $permission[] = $name;
        }
        return $permission;
    }

    public function listAgencyUsers(Request $request): JsonResponse
    {
        try {
            /*
             * Get agency and Auth user
             */
            $authUser = auth()->user();
            $agency = $authUser->agency;

            $filter = $request->filter;
            $perPage = $request->perPage ?? 10;

            /*
             * Get users
             * Exclude user with user_type = TRAVELADMIN
             */
            $query = UserAgency::query();
            $query->whereNot('user_id', $agency->user_id);
            $query->where('agency_id', $agency->id);
            if (!blank($filter)) {
                $query->whereHas('user', function ($q) use ($filter) {
                    $q->where('first_name', 'LIKE', '%' . $filter . '%');
                    $q->orWhere('last_name', 'LIKE', '%' . $filter . '%');
                });
            }
            $userAgency = $query->paginate($perPage)->withQueryString();
            $result = $userAgency->pluck('user');
            $users = (new UserPaginatedResource($result))->response()->getData(true);

            return ApiResponse::successObject($users, 'success', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function getUserById($userId): JsonResponse
    {
        try {
            /*
             * Get agency and Auth user
             */
            $authUser = auth()->user();
            $agency = $authUser->agency;

            /*
             * Get user
             */
            $query = User::query();
            $query->where('id', $userId);
            $result = $query->firstOrFail();

            $userAgency = $result->userAgencies()->where('agency_id', $agency->id)->first();
            $user = new PublicUserResource($result);
            $permission = PermissionResource::collection($result->permissions()->where('agency_id', $agency->id)->get());

            return ApiResponse::successObject((object)compact('user', 'permission', 'userAgency'), 'success', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function deleteAgencyUser(Request $request): JsonResponse
    {
        $userAgency = userAgency();
        $input = $request->userId;
        try {
            if (is_array($input)) {
                $users = User::whereIn('id', $input)->get();

                /*
                 * Delete users from array
                 */
                foreach ($users as $user) {
                    $userAgency = UserAgency::where('user_id', $user->id)->where('agency_id', $userAgency->id)->first();
                    $userAgency->delete();
                    /**
                     * Remove user's agencyID from users table
                     */
                    $user->agency_id = null;
                    $user->save();
                }
            } else {
                /*
                 * Delete user by id
                 */
                $userAgency = UserAgency::where('user_id', $input)->where('agency_id', $userAgency->id)->first();
                $userAgency->delete();
                /**
                 * Remove user's agencyID from users table
                 */
                $user = User::find($input);
                $user->agency_id = null;
                $user->save();
            }

            return ApiResponse::success([], 'User removed successfully.', 200);
        } catch (ModelNotFoundException | \Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 200);
        }
    }

    public function AgencyUsages(): JsonResponse
    {
        $agency = userAgency();
        $usages = agencyUsages($agency->id);
        if ($usages) {
            return ApiResponse::success($usages, "Agency Usages", 200);
        }
        return ApiResponse::error([], "No Agency usages found.", 200);
    }

    public function forgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $token = Password::getRepository()->create($user);
//            $url = route('password.reset', $token);
            // Explicitly use APP_URL from config
            $appUrl = config('app.url');
            $resetPath = route('password.reset', $token, false);
            $url = rtrim($appUrl, '/') . '/' . ltrim($resetPath, '/');

            $reset = new PasswordReset();
            $reset->email = $user->email;
            $reset->token = $token;
            $reset->save();
            $user->notify(new PasswordResetRequestNotification(config("travel-sass.support_email"), $url));
        } else {
            $validator = Validator::make([], []);
            $validator->errors()->add('email', "We can't find a user with that email address.");
            return throw new ValidationException($validator);
        }
    }

    public function getCurrentCountry(Request $request)
    {
        /**
         * Get ip from request parameter
         */
        $ip = $request->ip ?? null;
        $country = null;

        /**
         * Get ip from client request if not available
         */
        if ($ip == 'null' or !$ip) {
            $ip = $request->getClientIp();
        }

        /**
         * Get country from ip
         * If ip is localhost then set country to Nepal
         */
        if ($ip == '127.0.0.1') {
            $country = Country::where('iso2', 'np')->first();
        } else {
            $response = Http::get('https://api.country.is/' . $ip)->json();
            if ($response and isset($response['country'])) {
                $country = Country::where('iso2', $response['country'])->first();
            }
        }

        return ApiResponse::success(compact('country'), 'Country fetched successfully', 200);
    }

    public function getCurrentLanguage(Request $request)
    {
        $language = auth()->user()->agency->language;
        return ApiResponse::success(compact('language'), 'Country fetched successfully', 200);
    }

    public function storeCurrentLanguage(Request $request)
    {
        $language = Language::where('id', $request->language_id)->first();
        $agency = userAgency();
        if ($language && $agency) {
            $agency->update(['language_id' => $language->id]);
            switch ($language->name) {
                case 'Spanish':
                    $translations = Translation::pluck('spanish as keywords', 'id')->toArray();
                    break;
                case 'French':
                    $translations = Translation::pluck('french as keywords', 'id')->toArray();
                    break;
                case 'German':
                    $translations = Translation::pluck('german as keywords', 'id')->toArray();
                    break;
                case 'Japanese':
                    $translations = Translation::pluck('japanese as keywords', 'id')->toArray();
                    break;
                default:
                    $translations = null;
                    break;
            }
            if ($translations) {
                $agencyTranslations = $agency->translations()->where('language_id', $agency->language_id)->get();
                if ($agencyTranslations->count() < 1) {
                    foreach ($translations as $key => $translation) {
                        $agency->translations()->updateOrCreate([
                            'agency_id' => $agency->id,
                            'language_id' => $agency->language_id,
                            'translation_id' => $key,
                        ], [
                            'translated_value' => $translation,
                        ]);
                    }
                }
            }
            return ApiResponse::success([], 'Saved!', 200);
        } else {
            return ApiResponse::error([], 'Invalid langauage selected', 422);
        }
    }

    public function getGuestPassword()
    {
        $agency = agency();
        if ($agency->has_site_password) {
            return view('guest-password');
        }
        return redirect()->intended('/');
    }

    public function setGuestPassword(Request $request)
    {
        $inputPassword = $request->input('password');

        /**
         * get site password from agency
         */
        $password = agency()->site_password;

        if ($inputPassword === $password) {
            session(['guest_session_id' => \Illuminate\Support\Str::uuid()->toString()]);
            return redirect()->intended('/');
        }
        return back()->withErrors(['password' => 'Invalid password']);
    }

    public function storeOnboarding()
    {
        $modal = UserToggle::where('user_id', auth()->id())
            ->where('identifier', UserToggle::$onboarding)
            ->first();

        if ($modal) {
            $modal->value = 'true';
            $modal->save();
        } else {
            UserToggle::create([
                'user_id' => auth()->id(),
                'identifier' => UserToggle::$onboarding,
                'value' => 'true',
                'value_type' => 'bool'
            ]);
        }

        return response()->json([], 204);
    }

    public function verifyNewEmail(Request $request, $id)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired link.');
        }

        $user = User::findOrFail($id);

        // Update the verification timestamp
        $user->email = $user->new_user_email;
        $user->new_user_email = null;
        $user->new_user_email_verified_at = Carbon::now();
        $user->save();

        return redirect('/')->with('success', 'New email address verified successfully!');
    }

    public function getTranslationText(Request $request)
    {
        $agency = userAgency();
        $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
            $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
        }])->where('keywords', 'like', "%$request->search%")->get();
        $translated = [];
        $untranslated = [];
        foreach ($translations as $translation) {
            $agencyTranslation = $translation->agencyTranslations->first();
            if ($agencyTranslation && $agencyTranslation->translated_value) {
                $translated[] = [
                    'keyword' => $translation->keywords,
                    'translation' => $agencyTranslation->translated_value,
                ];
            } else {
                $untranslated[] = [
                    'keyword' => $translation->keywords,
                    'translation' => null,
                ];
            }
        }
        $translatedPaginated   = $this->paginateCollection(collect($translated), $request->input('translated_page', 1), 20);
        $untranslatedPaginated = $this->paginateCollection(collect($untranslated), $request->input('untranslated_page', 1), 20);
        $translatedPaginated   = $this->formatPaginator($translatedPaginated);
        $untranslatedPaginated = $this->formatPaginator($untranslatedPaginated);
        return ApiResponse::success(compact('translatedPaginated', 'untranslatedPaginated'), 'success', 200);
    }

    /**
     * Paginate a collection manually.
     *
     * @param Collection $collection
     * @param int $currentPage
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    protected function paginateCollection(Collection $collection, $currentPage, $perPage)
    {
        $currentPageItems = $collection->forPage($currentPage, $perPage);
        return new LengthAwarePaginator(
            $currentPageItems->values(),
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * Format the paginator to include meta and links sections.
     *
     * @param LengthAwarePaginator $paginator
     * @return array
     */
    protected function formatPaginator(LengthAwarePaginator $paginator)
    {
        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'from' => $paginator->firstItem(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ],
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
        ];
    }

    public function storeCurrentTranslation(Request $request)
    {
        $agency = userAgency();
        $translation = Translation::whereRaw('BINARY keywords = ?', $request->keyword)->first();
        if ($translation) {
            try {
                DB::beginTransaction();
                $agency->translations()->updateOrCreate([
                    'agency_id' => $agency->id,
                    'language_id' => $agency->language_id,
                    'translation_id' => $translation->id,
                ], [
                    'translated_value' => $request->translated_value,
                ]);
                $translationCacheService = new TranslationCacheService();
                $translationCacheService->updateCache($translation);
                DB::commit();
            } catch (\Exception $exception) {
                DB::rollBack();
                return ApiResponse::error([], $exception->getMessage(), 200);
            }
        }
        return ApiResponse::success([], 'Saved!', 200);
    }
}
