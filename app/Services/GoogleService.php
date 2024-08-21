<?php

namespace App\Services;

use App\Mail\SendGoogleTokenRefreshLink;
use Illuminate\Support\Facades\Mail;

class GoogleService
{
    public $client = null;
    private $tokenPath = null;

    public function __construct($skipCheckToken = false)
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
        if (!$skipCheckToken) {
            $this->checkTokenValid();
        }
    }

    public function checkTokenValid() {
        if ($this->client->isAccessTokenExpired()) {
            // Refresh the token if possible, else fetch a new one.
            if ($refreshToken = $this->client->getRefreshToken()) {
                $accessTokenResponse = $this->client->fetchAccessTokenWithRefreshToken($refreshToken);
                if (isset($accessTokenResponse['error'])) {
                    $this->refreshAuthentication();
                } else {
                    $this->saveAccessToken($accessTokenResponse);
                }
            } else {
                $this->refreshAuthentication();
            }
        }
    }
    

    public function getClient()
    {
        return $this->client;
    }

    private function refreshAuthentication() {

        // Request authorization from the user.
        $authUrl = $this->client->createAuthUrl();

        Mail::mailer('bis')->bcc('emiraka@beder.edu.al')->send(new SendGoogleTokenRefreshLink($authUrl));

        // Mail::mailer('admission')->raw("Request to auth: <a href=\"$authUrl\">Kliko ketu</a>", function($message)
        // {
        //     $message->from('admissions@beder.edu.al')->subject('AUTH4!');

        //     $message->to('emiraka@beder.edu.al');
        // });
    }

    public function saveNewAccessToken($code)
    {
        if ($code) {
            $authCode = trim($code);
    
            // Exchange authorization code for an access token.
            $accessToken = $this->client->fetchAccessTokenWithAuthCode($authCode);
            
            if (isset($accessToken['error'])) {
                throw new \Exception('Error fetching access token: ' . $accessToken['error_description']);
            } else {
                $this->saveAccessToken($accessToken);
                echo "Successfully saved new token";
            }
        }
    }
    

    public function saveAccessToken($token)
    {
        $this->client->setAccessToken($token);
        if (!file_exists(dirname($this->tokenPath))) {
            mkdir(dirname($this->tokenPath), 0700, true);
        }
        // Save the token to a file.
        file_put_contents($this->tokenPath, json_encode($this->client->getAccessToken()));
    }
}
