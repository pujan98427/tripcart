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
    public function clientAccount()
    {
        $this->login();
    }

    public function login()
    {
        return 'login view';
    }

    public function verifyEmail($slug)
    {
        try {
            $client = ClientUser::whereNull('email_verified_at')->where('slug', $slug)->first();
            if ($client) {
                $rememberToken = sha1($slug."".strval(strtotime(now())));
                $client->update(['email_verified_at' => now(), 'remember_token' => $rememberToken]);
                return redirect()->to(route('client.set.password', $rememberToken));
            }
        } catch (\Exception $e) {
            Log::error('Error verifying client email', [
                'slug' => $slug,
                'error' => $e->getMessage(),
            ]);
        }
        return redirect()->to($this->useAgencyHomePage());
    }
    public function setPassword($rememberToken)
    {
        try {
            $client = ClientUser::where('remember_token', $rememberToken)->first();
            if ($client) {
                return 'set password view';
            }
        } catch (\Exception $e) {
            Log::error('Error verifying client email', [
                'remember_token' => $rememberToken,
                'error' => $e->getMessage(),
            ]);
        }
        return redirect()->to($this->useAgencyHomePage());
    }
}
