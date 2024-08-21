<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GoogleService;
use Illuminate\Support\Facades\Mail;
use App\Mail\TokenRefreshNotification;
use Exception;

class RefreshGoogleToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google:refresh-token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh the Google token daily';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $googleService = new GoogleService(true); // Skip token validity check
            $client = $googleService->getClient();
            
            if ($client->isAccessTokenExpired()) {
                $message = 'Access token is expired. Please authenticate again using the link in the impersonate view.';
                $this->sendErrorEmail($message);

                $refreshToken = $client->getRefreshToken();
                if ($refreshToken) {
                    $accessTokenResponse = $client->fetchAccessTokenWithRefreshToken($refreshToken);
                    if (isset($accessTokenResponse['error'])) {
                        $message = 'Failed to refresh token: ' . json_encode($accessTokenResponse);
                        $this->error($message);
                        $this->sendErrorEmail($message);
                        return 1; // Error code
                    } else {
                        $googleService->saveAccessToken($accessTokenResponse);
                        $this->info('Google token refreshed successfully.');
                        return 0; // Success code
                    }
                } else {
                    $message = 'No refresh token available.';
                    $this->error($message);
                    $this->sendErrorEmail($message);
                    return 1; // Error code
                }
            } else {
                $this->info('Google token is still valid.');
                return 0; // Success code
            }
        } catch (Exception $e) {
            $message = 'An error occurred: ' . $e->getMessage();
            $this->error($message);
            $this->sendErrorEmail($message);
            return 1; // Error code
        }
    }

    /**
     * Send error message email.
     *
     * @return void
     */
    private function sendErrorEmail($message)
    {
        Mail::mailer('bis')->to('emiraka@beder.edu.al')->send(new TokenRefreshNotification($message));
    }
}
