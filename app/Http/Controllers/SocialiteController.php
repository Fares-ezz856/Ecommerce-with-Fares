<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /**
     *
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**

     */
    public function callback()
    {

        $user = Socialite::driver('google')->stateless()
            ->setHttpClient(
                new \GuzzleHttp\Client(['verify' => false])
            )->user();


        $usermodel = User::firstOrCreate([
            'provider_id'   => $user->getId(),
            'provider_name' => 'google'
        ], [
            'name'          => $user->getName() ?? $user->getNickname(),
            'email'         => $user->getEmail(),
            'provider_id'   => $user->getId(),
            'provider_name' => 'google',
        ]);

        Auth::login($usermodel);

        // $user=Socialite::driver('google')->user();
        // dd($user);


        return redirect()->route('index');
    }

    /**
     *
     */
    public function redirectgithub()
    {
        return Socialite::driver('github')
            ->with(['prompt' => 'select_account']) // تنطبق أيضاً على GitHub إذا كنت تريد اختيار الحساب
            ->redirect();
    }

    /**
     * استقبال بيانات المستخدم من GitHub
     */
    public function callbackgithub()
    {
        $user = Socialite::driver('github')->stateless()
            ->setHttpClient(
                new \GuzzleHttp\Client(['verify' => false])
            )->user();

        $usermodel = User::firstOrCreate([
            'provider_id'   => $user->getId(),
            'provider_name' => 'github'
        ], [
            'name'          => $user->getName() ?? $user->getNickname(),
            'email'         => $user->getEmail(),
            'provider_id'   => $user->getId(),
            'provider_name' => 'github',
        ]);

        Auth::login($usermodel);

        return redirect()->route('index');
    }
}
