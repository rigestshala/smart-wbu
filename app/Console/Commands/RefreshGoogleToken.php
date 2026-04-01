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
                $this->sendNotificationEmail($message);

                $refreshToken = $client->getRefreshToken();
                if ($refreshToken) {
                    $accessTokenResponse = $client->fetchAccessTokenWithRefreshToken($refreshToken);
                    if (isset($accessTokenResponse['error'])) {
                        $message = 'Failed to refresh token: ' . json_encode($accessTokenResponse);
                        $this->error($message);
                        $this->sendNotificationEmail($message);
                        return 1; // Error code
                    } else {
                        $googleService->saveAccessToken($accessTokenResponse);
                        $this->info('Google token refreshed successfully.');
                        return 0; // Success code
                    }
                } else {
                    $message = 'No refresh token available.';
                    $this->error($message);
                    $this->sendNotificationEmail($message);
                    return 1; // Error code
                }
            } else {
                $message = 'Google token is still valid.';
                $this->info($message);
                $this->sendNotificationEmail($message);
                return 0; // Success code
            }
        } catch (Exception $e) {
            $message = 'An error occurred: ' . $e->getMessage();
            $this->error($message);
            $this->sendNotificationEmail($message);
            return 1; // Error code
        }
    }

    /**
     * Send notification email with the given message.
     *
     * @return void
     */
    private function sendNotificationEmail($message)
    {
        Mail::mailer('bis')->to('rigest.shala@wbu.edu.al')->send(new TokenRefreshNotification($message));
    }
}
