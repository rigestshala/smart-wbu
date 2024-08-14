<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\GoogleService;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->handleAuthCredentialRefresh();
        $this->middleware('guest')->except('logout');
    }


    /**
     * Redirect the user to the Google authentication page.
    *
    * @return \Illuminate\Http\Response
    */
    public function redirectGoogleAuth()
    {
        return Socialite::driver('google')->redirect();
    }


    private function handleAuthCredentialRefresh()
    {
        $request = request()->input();
        $scopes = explode(" ", $request['scope'] ?? '');

        $hasRefreshAccessTokenScopes = collect([
            \Google\Service\Directory::ADMIN_DIRECTORY_USER,
            \Google\Service\Directory::ADMIN_DIRECTORY_GROUP,
        ])->intersect($scopes)->count() === 2;

        if(!$hasRefreshAccessTokenScopes) return;

        $code = $request['code'] ?? null;
        return (new GoogleService(true))->saveNewAccessToken($code);
    }
    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\Response
     */
    public function googleCallback()
    {        
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            app('sentry')->captureException($e);
            return $e->getMessage();
        }

        $superadmins = explode(',', env('SUPERADMINS'));
        if( in_array($googleUser->email, $superadmins))
        {
            session()->put('superadmin', true);
            return redirect()->route('impersonate');
        }


        $user = User::firstWhere('email', $googleUser->email);
        if($user)
        {
            Auth::login($user);
            return redirect()->route('home');
        }

        return redirect()->route('login')->with([
            'error' => "This google account was not recognized by system. Please try another account!",
        ]);

        // //only for registration process
        // $allowedEmails = [
        //     'ekaziu@beder.edu.al',
        //     'ierbas@beder.edu.al',
        //     'asalillari@beder.edu.al',
        //     'bdemaj@beder.edu.al',
        //     'edema@beder.edu.al',
        //     'gkaba@beder.edu.al',
        //     'gkarik@beder.edu.al',
        //     'okola@beder.edu.al',
        //     'ehoxhaj@beder.edu.al',
        //     'ilamaj@beder.edu.al',
        //     'sshimaj@beder.edu.al',
        //     'emiraka@beder.edu.al',
        //     'rshala@beder.edu.al',
        // ];

        // if (in_array($googleUser->email, $allowedEmails)) { //only for registration process
        
        //     $superadmins = explode(',', env('SUPERADMINS'));
        //     if( in_array($googleUser->email, $superadmins))
        //     {
        //         session()->put('superadmin', true);
        //         return redirect()->route('impersonate');
        //     }

            
        
        //     // $user = User::firstWhere('email', $googleUser->email);
        //     // if($user)
        //     // {
        //     //     Auth::login($user);
        //     //     return redirect()->route('home');
        //     // }


        //     return redirect()->route('login')->with([
        //         'error' => "This google account was not recognized by system. Please try another account!",
        //     ]);
        // } else { //only for registration process
        //     return redirect()->route('login')->with([
        //         'error' => "You are not authorized to access this application.",
        //     ]);
        // }
       
    }
}
