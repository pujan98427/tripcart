<?php

namespace App\Services\Email;

class BrevoListService
{

    public static function getList($api_key)
    {
        $url = "https://api.brevo.com/v3/contacts/lists?limit=50&offset=0";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'api-key: ' . $api_key,
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            return 'cURL Error: ' . curl_error($ch);
        } else {
            $responseData = json_decode($response, true);
            $list_ids = [];
            if ($responseData && isset($responseData['lists'])) {
                foreach ($responseData['lists'] as $key => $list) {
                    $list_ids[$list['id']] = $list['name'];
                }
                $offset = intdiv($responseData['count'], 50);
                if ($offset > 0) {
                    for ($i = 0; $i < $offset; $i++) {
                        $offset_value = 50 + ($i * 50);
                        $url = "https://api.brevo.com/v3/contacts/lists?limit=50&offset=" . $offset_value;
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            'api-key: ' . $api_key,
                        ]);
                        $response = curl_exec($ch);
                        if ($response === false) {
                            return 'cURL Error: ' . curl_error($ch);
                        } else {
                            $responseData = json_decode($response, true);
                            foreach ($responseData['lists'] as $key => $list) {
                                $list_ids[$list['id']] = $list['name'];
                            }
                        }
                    }
                }
            }
            return $list_ids;
        }
    }
}
