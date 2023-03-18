<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\VerifiesidNums;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | idNum Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling idNum verification for any
    | user that recently registered with the application. idNums may also
    | be re-sent if the user didn't receive the original idNum message.
    |
    */

    use VerifiesidNums;

    /**
     * Where to redirect users after verification.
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
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}
