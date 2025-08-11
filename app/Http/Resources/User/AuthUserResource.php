<?php

namespace App\Http\Resources\User;

use App\Enums\UserType;
use App\Http\Resources\AgencyResourceMin;
use App\Http\Resources\TimezoneResource;
use App\Models\Agency;
use App\Models\UserToggle;
use App\Services\EncipherService;
use App\Traits\AgencyHomePage;
use App\Traits\Avatarable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

class AuthUserResource extends JsonResource
{
    use Avatarable, AgencyHomePage;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $agency = Agency::find($this->agency_id);
        $is_webhook_message_visible = false;
        if ($agency) {
            $is_webhook_message_visible = $agency->webhooks()
                ->where('is_active', true)
                ->where('is_message_visible', true)
                ->exists();
        }

        // Permissions
        $permissionsArray = (object)[
            'permissions' => [],
            'roles' => [],
        ];
        if ($agency) {
            $permissionsArray->permissions = auth()->check()
                ? auth()->user()->permissions()->where('agency_id', $agency->id)->pluck('name')->toArray()
                : [];
            // Add travel_admin if user is agency owner
            if ($this->id === $agency->user_id) {
                $permissionsArray->permissions[] = UserType::TRAVELADMIN;
            }
        }

        $isDefaultPassword = Hash::check(config('travel-sass.default_password'), $this->password);
        $defaultTrialDays = config('travel-sass.trip_cart_user_expired_days');
        $trial_remaining_days = 0;

        $getTrialEndDate = function ($trialEndsAt) {
            return Carbon::parse(
                is_string($trialEndsAt)
                    ? $trialEndsAt
                    : $trialEndsAt->format('Y-m-d')
            )->startOfDay();
        };

        $is_trial_expired = false;
        $trial_ends_time = null;
        $trial_remaining_milliseconds = null;

        // Trial logic
        if ($agency) {
            if ($agency->trial_ends_at) {
                $trialEndDate = $getTrialEndDate($agency->trial_ends_at);
                $daysLeft = Carbon::now()->startOfDay()->diffInDays($trialEndDate, false);
                $trial_remaining_days = max(0, $daysLeft);
                $is_trial_expired = Carbon::parse($agency->trial_ends_at)->isPast();
                if (!$is_trial_expired && $trial_remaining_days === 0) {
                    $trial_ends_time = Carbon::parse($agency->trial_ends_at)->diffForHumans();
                    $trial_remaining_milliseconds = Carbon::parse($agency->trial_ends_at)->diffInMilliseconds(Carbon::now());
                }
            } else {
                $trial_remaining_days = $defaultTrialDays;
                $agency->update([
                    'trial_ends_at' => now()->addDays($defaultTrialDays)
                ]);
            }
        } else {
            if ($this->trial_ends_at) {
                $trialEndDate = $getTrialEndDate($this->trial_ends_at);
                $daysLeft = Carbon::now()->startOfDay()->diffInDays($trialEndDate, false);
                $trial_remaining_days = max(0, $daysLeft);
            } else {
                $trial_remaining_days = $defaultTrialDays;
                $this->update([
                    'trial_ends_at' => now()->addDays($defaultTrialDays)
                ]);
            }
        }

        $hasSubscription = $this->agencySubscriptions()->exists();
        $subscription_remaining_days = 0;
        $subscription_ends_time = null;
        $subscription_remaining_milliseconds = null;

        // Subscription logic
        if ($this->is_subscribed) {
            $currentSubscription = $this->currentSubscription;
            if ($currentSubscription && $currentSubscription->expires_at) {
                $subscriptionEndDate = $getTrialEndDate($currentSubscription->expires_at);
                $daysLeft = Carbon::now()->startOfDay()->diffInDays($subscriptionEndDate, false);
                $subscription_remaining_days = max(0, $daysLeft);
                $is_subscription_expired = Carbon::parse($currentSubscription->expires_at)->isPast();
                if (!$is_subscription_expired && $subscription_remaining_days <= 1) {
                    $subscription_ends_time = Carbon::parse($currentSubscription->expires_at)->diffForHumans();
                    $subscription_remaining_milliseconds = Carbon::parse($currentSubscription->expires_at)->diffInMilliseconds(Carbon::now());
                }
            }
        }

        return [
            'id' => $this->id,
            '_agency_key' => sha1($this->agency_id),
            'username' => $this->slug,
            'name' => trim($this->first_name . ' ' . $this->last_name),
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'email_verified' => (bool) $this->email_verified_at,
            'new_user_email' => $this->new_user_email,
            'new_user_email_verified' => (bool) $this->new_user_email_verified_at,
            'avatar' => $this->avatarable($this->avatar),
            'agency_configured' => $agency ? (bool)$agency->is_configured : false,
            'signature' => EncipherService::encipher(config('travel-sass.signature'), $this->user_type),
            'domain' => $agency ? $agency->domain : '',
            'has_custom_domain' => $agency ? (bool)$agency->has_custom_domain : false,
            'custom_domain' => $agency ? $agency->custom_domain : '',
            'currency' => $agency ? formatUserCurrency() : '',
            'agency_domain' => $this->useAgencyHomePage($agency),
            'subdomain_url' => $agency?->getSubDomainAttribute(),
            'bio' => $this->bio,
            'facebook_link' => $this->facebook_link,
            'instagram_link' => $this->instagram_link,
            'twitter_link' => $this->twitter_link,
            'linkedin_link' => $this->linkedin_link,
            'youtube_link' => $this->youtube_link,
            'timezone_id' => $this->timezone_id,
            'designation' => $this->designation,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user_type' => $this->user_type,
            'is_trial_expired' => $is_trial_expired,
            'trial_remaining_milliseconds' => $trial_remaining_milliseconds,
            'trial_ends_time' => $trial_ends_time,
            'is_subscribed' => $this->is_subscribed,
            'has_subscription' => $hasSubscription,
            'is_active' => $this->is_active,
            'agency' => new AgencyResource($agency),
            'timezone' => new TimezoneResource($this->timezone),
            'permissions' => $permissionsArray,
            'is_default_password' => $isDefaultPassword,
            'trial_remaining_days' => $trial_remaining_days,
            'setup_widget_complete' => $agency ? (bool)$agency->setup_widget_complete : false,
            'hide' => $this->toggleType(),
            'plansAndUsages' => agencyUsages($this->agency_id),
            'agencies' => AgencyResourceMin::collection($this->agencies),
            'subscription_remaining_milliseconds' => $subscription_remaining_milliseconds,
            'subscription_remaining_days' => $subscription_remaining_days,
            'subscription_ends_time' => $subscription_ends_time,
            'is_webhook_message_visible' => $is_webhook_message_visible,
        ];
    }

    /**
     * Get toggle fields for the user.
     *
     * @return array
     */
    private function toggleType(): array
    {
        $toggles = UserToggle::where('user_id', $this->id)->get();

        if ($toggles->isEmpty()) {
            return [
                'onboarding' => false,
            ];
        }

        $hiddenFields = [];
        foreach ($toggles as $toggle) {
            if ($toggle->identifier === UserToggle::$onboarding) {
                $hiddenFields['onboarding'] = $toggle->value === 'true';
            }
        }

        return $hiddenFields;
    }
}
