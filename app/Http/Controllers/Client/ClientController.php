<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\EmailRequest;
use App\Http\Requests\Client\PasswordRequest;
use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Http\Resources\SeoMapper;
use App\Mail\AccountCreationNotification;
use App\Models\Client\ClientUser;
use App\Models\EmailIntegration;
use App\Models\EmailSequenceGlobal;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Seo;
use App\Services\Email\AccountEmailTemplateFormattingService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class ClientController extends Controller
{
    use AgencyHomePage;

    /**
     * Show the client account view.
     *
     * @return \Illuminate\Http\Response
     */
    public function clientAccount()
    {
        // Check if the client is already authenticated
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }

        // Store the intended URL only if it's not already stored
        if (!session()->has('url.intended')) {
            session(['url.intended' => url()->full()]);
        }
        $navigations          = agency()->navigationMenuProvider();
        $seoMataHeaders       = $this->seoMetaHeaders();
        $agency               = agency();
        $seo                  = $agency->seo ?? $agency->user->seo;
        $accountSeoDetail     = $seo->seoDetails()
            ->whereHas("seoPageType", function ($q) {
                $q->where('identifier', 'account');
            })->first();
        $page_title           = $accountSeoDetail->title ?? "Traveler Login";
        $page_description     = $accountSeoDetail->description ?? "Please log in if you’ve already made a booking. Your login details were emailed to you after your booking was confirmed.";
        return view('client.auth.login', compact('navigations', 'seoMataHeaders', 'page_title', 'page_description'));
    }

    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        $seoMataHeader  = PageSeoSetting::filterByAgency()->filterByClientUser()->whereNull('seoable_id')->first() ?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByClientUser()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }

    /**
     * Display the forget password view.
     *
     * @return string
     */
    public function forgotPassword()
    {
        $navigations = agency()->navigationMenuProvider();
        return view('client.auth.forget-password', compact('navigations'));
    }
    /**
     * Display the set forget password view.
     *
     * @return string
     */
    public function setForgotPassword($rememberToken)
    {
        return redirect()->route('client.set.password', $rememberToken);
    }

    /**
     * Verify the client's email using the provided slug.
     *
     * @param string $slug
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verifyEmail(string $slug)
    {
        try {
            $client = ClientUser::whereNull('email_verified_at')
                ->where('slug', $slug)
                ->first();

            if ($client) {
                $rememberToken = sha1($slug . now()->timestamp);
                $client->update([
                    'email_verified_at' => now(),
                    'remember_token' => $rememberToken,
                ]);

                return redirect()->route('client.set.password', $rememberToken);
            }
        } catch (\Exception $e) {
            $this->logError('Error verifying client email', ['slug' => $slug, 'error' => $e->getMessage()]);
        }

        return redirect()->to($this->useAgencyHomePage());
    }

    /**
     * Verify the client's email using the provided slug.
     *
     * @param string $slug
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forgotPasswordLinker(EmailRequest $request)
    {
        try {
            $clientUser = ClientUser::with(['agency'])->where(['email' => $request->email, 'agency_id' => agency('id')])->first();
            if ($clientUser) {
                $rememberToken = sha1($clientUser->slug . now()->timestamp);
                $clientUser->update([
                    'remember_token' => $rememberToken,
                ]);
                $agency = agency();
                $userIntegration = EmailIntegration::select([
                    'integration_type', 'sender_name', 'sender_email'
                ])->where('agency_id', $agency->id)->first();
                if ($userIntegration) {
                    if ($userIntegration && $userIntegration->integration_type == 'other') {
                        $smtpConfig                           = $agency->smtp;
                        $sender_information['sender_address'] = $userIntegration->sender_email;
                        $encryption = strtolower($smtpConfig->encryption ?? '');
                        $isSsl = $encryption === 'ssl';
                        $port = isset($smtpConfig->port) ? intval($smtpConfig->port) : ($isSsl ? 465 : 587);
                        $smtpTransport = new EsmtpTransport(
                            $smtpConfig->host,
                            $port,
                            $isSsl
                        );
                        $smtpTransport->setUsername($smtpConfig->username);
                        $smtpTransport->setPassword($smtpConfig->password);
                    } else {
                        // throw new \Exception("Other smtp integration not found");
                        $mail_config = config('travel-sass.secondary_smtp_config');
                        $sender_information['sender_address'] = $mail_config['from_address'];
                        $encryption = strtolower($mail_config['encryption'] ?? '');
                        $isSsl = $encryption === 'ssl';
                        $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);
                        $smtpTransport = new EsmtpTransport(
                            $mail_config['host'],
                            $port,
                            $isSsl
                        );
                        $smtpTransport->setUsername($mail_config['username']);
                        $smtpTransport->setPassword($mail_config['password']);
                    }
                }
                $mailer = new Mailer(
                    'dynamic_smtp',
                    app('view'),
                    $smtpTransport,
                    app('events')
                );
                $emailService = new AccountEmailTemplateFormattingService();
                $emailTemplate = $emailService->getTemplate('forgot-password', (string)$agency->id);
                $url = route('client.set.forgot.password', $clientUser->remember_token);
                $formatedTemplate = $emailService->replaceEmailKeyWords($emailTemplate, $clientUser, $url);
                $email_header_footer_setting = [
                    'header_image'     => null,
                    'header_text'      => $agency->title,
                    'footer_note'      => null,
                    'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                ];
                $globalEmailSequence = null;

                if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agency->id)->with('galleries')->first()) {
                    $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
                    $globalEmailSequence = $globalEmailSequence->resolve();
                }
                $headerImage = $globalEmailSequence ? $globalEmailSequence['image'] : null;
                $footerNote  = $globalEmailSequence ? $globalEmailSequence['footer_note'] : $agency->title;

                $email_header_footer_setting = [
                    'header_image'     => $headerImage,
                    'header_text'      => $agency->title,
                    'footer_note'      => $footerNote,
                    'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                ];
                $sender_information['to_email'] = $clientUser->email;
                $sender_information['user_name'] = $userIntegration->sender_name;
                $sender_information['from_email'] = $userIntegration->sender_email;
                $mailer->to($clientUser->email)->send(new AccountCreationNotification($clientUser->agency, $sender_information, $formatedTemplate, $email_header_footer_setting));
                return response()->json([
                    'status' => 'success',
                    'message' => 'A password reset link has been sent to your email address.'
                ], 200);
            }
            return response()->json([
                'status' => 'error',
                'message' => 'The password has already been updated or the reset link is invalid.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'success',
                'message' => 'An error occurred while sending the password reset link. Please try again later.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the set password view for the given token.
     *
     * @param string $rememberToken
     * @return \Illuminate\Http\RedirectResponse|string
     */
    public function setPassword(string $rememberToken)
    {
        try {
            $client = ClientUser::select('name', 'email', 'remember_token')->where('remember_token', $rememberToken)->first();
            if ($client) {
                $navigations = agency()->navigationMenuProvider();
                return view('client.auth.set-password', compact(['client','navigations']));
            }
        } catch (\Exception $e) {
            $this->logError('Error verifying client token', [
                'remember_token' => $rememberToken,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->to($this->useAgencyHomePage());
    }

    public function savePassword(PasswordRequest $request, $remember_token)
    {
        try {
            $client = ClientUser::where('remember_token', $remember_token)->first();

            if ($client) {
                $client->update([
                    'password' => Hash::make($request->password),
                    'remember_token' => null,
                ]);

                return response()->json([
                    'message' => 'Your password has been successfully updated!',
                    'account' => route('client.account')
                ], 200);
            } else {
                return response()->json([
                    'message' => 'The password has already been updated or the link is invalid.'
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while updating the password. Please try again later.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Log an error message.
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    private function logError(string $message, array $context = []): void
    {
        Log::error($message, $context);
    }
}
