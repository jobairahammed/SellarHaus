<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

     
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'contact' => ['required', 'string', 'max:20'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'refered_by' => ['nullable', 'string', 'max:10'], // Fix field name
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'contact' => $request->contact,
        'refered_by' => $request->refered_by,
        'password' => Hash::make($request->password),
    ]);

    // ✅ Call referral generator if refer_code exists
    if ($request->filled('refered_by')) {
        $user->generateReferralDetails($request->refered_by);
    }

    event(new Registered($user));

    Auth::login($user);

    return redirect()->route('user.profile');
}



    public function sendOtp(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|confirmed|min:8',
    ]);

    $otp = rand(100000, 999999);

    // Store user data and OTP temporarily
    Session::put('register_data', $request->all());
    Session::put('register_otp', $otp);

    Mail::raw("Your SellerHaus OTP is: $otp", function ($message) use ($request) {
        $message->to($request->email)
                ->subject("Verify Your Email - SellerHaus");
    });

    return response()->json(['status' => 'otp_sent']);
}


public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|numeric',
    ]);

    if ($request->otp == Session::get('register_otp')) {
        $data = Session::get('register_data');

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'contact'  => $data['contact'] ?? null,
            'refered_by' => $data['refered_by'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        // Clear session
        Session::forget(['register_otp', 'register_data']);

        return redirect('/user/profile');
    }

    return back()->withErrors(['otp' => '❌ Incorrect OTP. Please try again.']);
}

}
