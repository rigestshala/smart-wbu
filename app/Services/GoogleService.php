<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class GoogleService
{
    public $client = null;
    private $tokenPath = null;

    public function __construct()
    {
        $this->client = new \Google\Client([
            'application_name' => env('APP_NAME'),
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uri' => env('GOOGLE_REDIRECT_URL'),
            'access_type' => 'offline',
        ]);

        $this->client->setScopes([
            \Google\Service\Directory::ADMIN_DIRECTORY_USER,
            \Google\Service\Directory::ADMIN_DIRECTORY_GROUP,
        ]);

        $this->tokenPath = storage_path('google/token.json');
        if (file_exists($this->tokenPath)) {
            $accessToken = json_decode(file_get_contents($this->tokenPath), true);
            $this->client->setAccessToken($accessToken);
        }

        // If there is no previous token or it's expired.

        if ($this->client->isAccessTokenExpired()) {

            // Refresh the token if possible, else fetch a new one.
            if ($refreshToken = $this->client->getRefreshToken()) {
                $accessTokenResponse = $this->client->fetchAccessTokenWithRefreshToken($refreshToken);
                if(isset($res['error'])) $this->refreshAuthentication();
                else $this->saveAccessToken($accessTokenResponse);
            } else {
                $this->refreshAuthentication();
            }
        }

        return $this->client;
    }

    public function getClient()
    {
        return $this->client;
    }

    private function refreshAuthentication() {

        // Request authorization from the user.
        $authUrl = $this->client->createAuthUrl();

        Mail::mailer('admission')->raw("Request to auth: <a href=\"$authUrl\">Kliko ketu</a>", function($message)
        {
            $message->from('admissions@beder.edu.al')->subject('AUTH!');

            $message->to('emiraka@beder.edu.al');
        });
    }

    public function saveNewAccessToken($code)
    {
        if ($code) {
            $authCode = trim($code);

            // Exchange authorization code for an access token.
            $accessToken = $this->client->fetchAccessTokenWithAuthCode($authCode);
            $this->saveAccessToken($accessToken);
        }
    }

    private function saveAccessToken($token)
    {
        $this->client->setAccessToken($token);
        if (!file_exists(dirname($this->tokenPath))) {
            mkdir(dirname($this->tokenPath), 0700, true);
        }
        // Save the token to a file.
        file_put_contents($this->tokenPath, json_encode($this->client->getAccessToken()));
    }
}
