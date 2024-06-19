<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;

class SendInBlueService
{
    /**
     * Send in blue api key
     *
     * @var string
     */
    public string $apiKey = "";

    public function __construct(
        public int $listId
    ) {
        $this->apiKey = config('travel-sass.send_in_blue_api_key');
    }

    /**
     * Add contacts to send in blue
     *
     * @param string $email
     * @param string $firstName
     * @param string $lastName
     * @return boolean|string
     */
    public function add(string $email, string $firstName, string $lastName): bool|string
    {
        $persistedContact = $this->doesExist($email);
        if ($persistedContact === 'error') {
            return false;
        }

        if ($persistedContact === 'exists') {
            return $this->addToList($email);
        }

        $client = new Client();
        try {
            $response = $client->post('https://api.sendinblue.com/v3/contacts', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'accept' => 'application/json',
                    'api-key' => $this->apiKey
                ],
                'body' => json_encode([
                    'updateEnabled' => false,
                    'email' => $email,
                    'listIds' => [$this->listId],
                    'attributes' => [
                        'FIRSTNAME' => $firstName,
                        'LASTNAME' => $lastName,
                        'CP_JOINED_DATE' => now()->format('Y-m-d'),
                        'CP_ACTIVE_SUBSCRIPTION' => false,
                        'CP_SUBSCRIPTION_PLAN' => 2,
                        'CP_WHEEL_CREATED' => false,
                        'CP_CTA_SET' => false,
                        'CP_EMAIL_OPTIN' => false
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::channel('payment')->info($e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Check wether email already exists in contact or not
     *
     * @param string $email
     * @return string
     */
    public function doesExist(string $email): string
    {
        $client = new Client();
        try {
            $response = $client->get('https://api.sendinblue.com/v3/contacts/' . urlencode($email), [
                'headers' => [
                    'accept' => 'application/json',
                    'api-key' => $this->apiKey
                ]
            ]);

            return 'exists';
        } catch (ClientException $e) {
            if ($e->getResponse()->getStatusCode() === 404) {
                return 'not-exists';
            }
            return "error";
        }
    }

    /**
     * Add contact to specified list
     *
     * @param string $email
     * @return boolean|string
     */
    public function addToList(string $email): bool| string
    {
        $client = new Client();
        try {
            $response = $client->post('https://api.sendinblue.com/v3/contacts/lists/' . $this->listId . '/contacts/add', [
                'headers' => [
                    'accept' => 'application/json',
                    'api-key' => $this->apiKey
                ],
                'form_params' => [
                    'emails' => [
                        $email
                    ]
                ]
            ]);
            return true;
        } catch (ClientException $e) {
            return $e->getMessage();
        }
    }

    /**
     * Update the contact to paid plan
     *
     * @param string $email
     * @return bool|string
     */
    public function updateToPaidPlan(string $email): bool| string
    {
        $client = new Client();
        try {
            $response = $client->put('https://api.brevo.com/v3/contacts/' . urlencode($email), [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'accept' => 'application/json',
                    'api-key' => $this->apiKey
                ],
                'body' => json_encode([
                    'attributes' => [
                        'CP_ACTIVE_SUBSCRIPTION' => true,
                        'CP_SUBSCRIPTION_PLAN' => 3
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::channel('payment')->info($e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Update the contact to free plan
     *
     * @param string $email
     * @return bool|string
     */
    public function downgradeToFreePlan(string $email): bool| string
    {
        $client = new Client();
        try {
            $response = $client->put('https://api.brevo.com/v3/contacts/' . urlencode($email), [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'accept' => 'application/json',
                    'api-key' => $this->apiKey
                ],
                'body' => json_encode([
                    'attributes' => [
                        'CP_ACTIVE_SUBSCRIPTION' => false,
                        'CP_SUBSCRIPTION_PLAN' => 1
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::channel('payment')->info($e->getMessage());
            return $e->getMessage();
        }
    }

    public function updateContact($email, $wheelCreated = false, $ctaCreated = false, $optinCreated = false)
    {
        $client = new Client();
        try {
            $response = $client->put('https://api.brevo.com/v3/contacts/' . urlencode($email), [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'accept' => 'application/json',
                    'api-key' => $this->apiKey
                ],
                'body' => json_encode([
                    'attributes' => [
                        'CP_WHEEL_CREATED' => $wheelCreated,
                        'CP_CTA_SET' => $ctaCreated,
                        'CP_EMAIL_OPTIN' => $optinCreated
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::channel('payment')->info($e->getMessage());
            return $e->getMessage();
        }
    }
}
