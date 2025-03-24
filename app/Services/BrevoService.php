<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;

class BrevoService
{
    /**
     * Bervo api key
     *
     * @var string
     */
    public string $apiKey = "";

    public function __construct(
        public int $listId
    ) {
        $this->apiKey = config('travel-sass.brevo_api_key');
    }

    /**
     * Add contacts to brevo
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
            $response = $client->post('https://api.brevo.com/v3/contacts', [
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
                        'JOINED_DATE' => now()->format('Y-m-d'),
                        'TOUR_CREATED' => false,
                        'WEBSITE_CUSTOMIZED' => false,
                        'PAYMENT_ENABLED' => false,
                        "DOMAIN_CONNECTED" => false,
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::error($e->getMessage());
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
            $response = $client->get('https://api.brevo.com/v3/contacts/' . urlencode($email), [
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
            $response = $client->post('https://api.brevo.com/v3/contacts/lists/' . $this->listId . '/contacts/add', [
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
     * Update the contact to tour created
     *
     * @param string $email
     * @return bool|string
     */
    public function updateTourStatus(string $email): bool| string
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
                        'TOUR_CREATED' => true,
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::error($e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Update the contact to website customized
     *
     * @param string $email
     * @return bool|string
     */
    public function updateWebsiteCustomized(string $email): bool| string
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
                        'WEBSITE_CUSTOMIZED' => true,
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::error($e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Update the contact to payment enabled
     *
     * @param string $email
     * @return bool|string
     */
    public function updatePaymentEnabled(string $email): bool| string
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
                        'PAYMENT_ENABLED' => true,
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::error($e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Update the contact to domain connected
     * 
     * @param string $email
     * @return bool|string
     */
    public function updateDomainConnected(string $email): bool| string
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
                        'DOMAIN_CONNECTED' => true,
                    ]
                ])
            ]);

            return true;
        } catch (ClientException $e) {
            Log::error($e->getMessage());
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
            Log::error($e->getMessage());
            return $e->getMessage();
        }
    }
}
