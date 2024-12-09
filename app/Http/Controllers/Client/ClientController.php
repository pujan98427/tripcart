<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client\ClientUser;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
        return $this->login();
    }

    /**
     * Display the login view.
     *
     * @return string
     */
    public function login()
    {
        return view('client.auth.login');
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
     * Display the set password view for the given token.
     *
     * @param string $rememberToken
     * @return \Illuminate\Http\RedirectResponse|string
     */
    public function setPassword(string $rememberToken)
    {
        try {
            $client = ClientUser::select('name','email','remember_token')->where('remember_token', $rememberToken)->first();
            if ($client) {
                return view('client.auth.set-password',compact('client'));
            }
        } catch (\Exception $e) {
            $this->logError('Error verifying client token', [
                'remember_token' => $rememberToken,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->to($this->useAgencyHomePage());
    }

    public function savePassword(Request $request, $remember_token){
        // Log the request data for debugging (optional)
        Log::info($request->all());
        dd($remember_token);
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
