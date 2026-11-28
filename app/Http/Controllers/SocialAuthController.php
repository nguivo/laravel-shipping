<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    // Redirect user to the Facebook authentication page
    public function redirectToProvider()
    {
        return Socialite::driver('facebook')->redirect();
    }

    // Obtain the user information from Facebook
    public function handleProviderCallback()
    {
        $facebookUser = Socialite::driver('facebook')->user();

        // you can now use $facebookUser->token, $facebookUser->getName(), etc

        // Implement your logic to find or create a local user record here.

        // For demonstration, simply return the user data

        return response()->json($facebookUser);
    }

}
