<?php

namespace App\Services;

class GoogleService
{
    public $client = null;

    public function __construct()
    {
        $client = new \Google\Client([
            'application_name' => env('APP_NAME'),
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uri' => env('GOOGLE_REDIRECT_URL'),
            'access_type' => 'offline',
        ]);

        $client->setScopes([
            \Google\Service\Directory::ADMIN_DIRECTORY_USER,
            \Google\Service\Directory::ADMIN_DIRECTORY_GROUP,
        ]);

        $tokenPath = storage_path('google/token.json');
        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);
        }

        // If there is no previous token or it's expired.

        if ($client->isAccessTokenExpired()) {

            // Refresh the token if possible, else fetch a new one.
            if ($client->getRefreshToken()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            } else {

                // TODO: show the google auth prompt only for super admin users.
                $isAdmin = false;

                if (!$isAdmin) {
                    throw new \Exception('Please contact the IT office! Google Admin Auth required.');
                }

                // Request authorization from the user.
                $authUrl = $client->createAuthUrl();
                printf("Open the following link in your browser:<br>\n%s\n", $authUrl);

                $code = request()->input('code');
                if ($code) {
                    $authCode = trim($code);

                    // Exchange authorization code for an access token.
                    $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
                    $client->setAccessToken($accessToken);
                    if (!file_exists(dirname($tokenPath))) {
                        mkdir(dirname($tokenPath), 0700, true);
                    }
                    // Save the token to a file.
                    file_put_contents($tokenPath, json_encode($client->getAccessToken()));
                }
                die();
            }
        }

        $this->client = $client;
        return $this->client;
    }

    public function getClient()
    {
        return $this->client;
    }
}
