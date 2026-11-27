<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\SendOtpMail;

class UserController extends Controller
{
    public function home(){
        return view('home');
    }

    public function dashboard(){
        return view('dashboard');
    }

    public function login(){
        return view('auth.login');
    }

    public function loginStore(Request $req){
        $validate = $req->validate([
            'email'=> ['required', 'email'],
            'password'=> ['required'],
        ]);

        $user = User::where('email', $validate['email'])->whereNotNull('email_verified_at')->first();

        if(!$user || !Hash::check($validate['password'], $user->password)){
            return redirect()->back()->with('error', 'Incorrect email or password');
        }

        Auth::login($user);

        $req->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Loggedin Successfully');
    }

    public function register(){
        return view('auth.register');
    }

    public function registerStore(Request $req){
       $validate = $req->validate([
            'name'=> ['required', 'string', 'min:3'],
            'email'=> ['required', 'email'],
            'password'=> ['required', 'min:6'],
        ]);

        $userExist = User::where('email', $validate['email'])->whereNotNull('email_verified_at')->first();

        if($userExist){
            return redirect()->back()->with('error', 'Email already in used');
        }

        $user = User::where('email', $validate['email'])->first();

        if(!$user){
            $user = new User();
            $user->name = $validate['name'];
            $user->email = $validate['email'];
        }

        $otp = random_int(100000, 999999);

        $user->password = Hash::make($validate['password']);
        $user->otp = Hash::make((string) $otp);
        $user->otp_expire_at = now()->addMinutes(2);
        $user->save();

        $req->session()->regenerate();

        session(['verify_email'=> $validate['email']]);

        Mail::to($validate['email'])->send(new SendOtpMail((string) $otp));

        return redirect()->route('verify.otp')->with('success', 'OTP sent to your email');
    }

    public function forgotPass(){
        return view('auth.forgot-password');
    }

    public function forgotPassStore(Request $req){
        $validate = $req->validate([
            'email'=> ['required', 'email']
        ]);

        $userExist = User::where('email', $validate['email'])->whereNotNull('email_verified_at')->first();
        if(!$userExist){
            return redirect()->back()->with('error', 'Invalid email');
        }

        $otp = random_int(100000, 999999);
        $userExist->otp = Hash::make((string) $otp);
        $userExist->otp_expire_at = now()->addMinutes(2);
        $userExist->save();

        session(['forgot_pass'=> $userExist->email]);

        Mail::to($userExist->email)->send(new SendOtpMail((string) $otp));

        return redirect()->route('forgot.otp')->with('success', 'OTP sent to your email');
    }

    public function verifyRegisterOtp(){
        if(!session()->has('verify_email')){
            return redirect()->back();
        }

        return view('auth.verify-otp');
    }

    public function verifyRegisterOtpStore(Request $req){
        $validate = $req->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $email = session('verify_email');

        if (!$email) {
            return redirect()->route('register');
        }

        $user = User::where('email', $email)->first();

        if(!$user){
            return redirect()->back()->with('error', 'Invalid Email');
        }

        if(!$user->otp || !$user->otp_expire_at || !Hash::check($validate['otp'], $user->otp) || $user->otp_expire_at->isPast()){
            return redirect()->back()->with('error', 'Invalid or expired otp');
        }

        $user->email_verified_at = now();
        $user->otp = null;
        $user->otp_expire_at = null;
        $user->save();

        session()->forget('verify_email');

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Email verified successfully');
    }

    public function verifyForgotPassOtp(){
        if(!session()->has('forgot_pass') || session()->has('isResetPass')){
            return redirect()->back();
        }

        return view('auth.forgot-otp');
    }

    public function verifyForgotPassOtpStore(Request $req){
        $validate = $req->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $email = session('forgot_pass');

        if (!$email) {
            return redirect()->route('forgot.password');
        }

        $user = User::where('email', $email)->whereNotNull('email_verified_at')->first();

        if(!$user){
            return redirect()->back()->with('error', 'Invalid email');
        }

        if(!$user->otp || !$user->otp_expire_at || !Hash::check($validate['otp'], $user->otp) || $user->otp_expire_at->isPast()){
            return redirect()->back()->with('error', 'Inavlid or expired otp');
        }

        $user->otp = null;
        $user->otp_expire_at = null;
        $user->password_expire_at = now()->addMinutes(2);
        $user->save();

        session(['isResetPass'=> true]);

        return redirect()->route('reset.password')->with('success', 'Reset Password withing 2 Minutes');
    }

    public function resendOtp(Request $req){
        $email = session('verify_email') ?? session('forgot_pass');

        if (!$email) {
            return redirect()->route('register')->with('error', 'Session expired. Please try again.');;
        }

        $user = User::where('email', $email)->first();

        if(!$user){
            return redirect()->route('register')->with('error', 'User not found');;
        }

        $otp = random_int(100000, 999999);
        $user->otp = Hash::make((string) $otp);
        $user->otp_expire_at = now()->addMinutes(2);
        $user->save();

        Mail::to($user->email)->send(new SendOtpMail((string) $otp));

        return redirect()->back()->with('success', 'OTP resend successfully');
    }

    public function resetPass(){
        if(!session()->has('isResetPass') || !session()->has('forgot_pass')){
            return redirect()->back();
        }
        return view('auth.reset-password');
    }

    public function resetPassStore(Request $req){
        $validate = $req->validate([
            'password'=> ['required', 'min:6', 'confirmed']
        ]);

        $email = session('forgot_pass');

        if (!$email) {
            return redirect()->route('forgot.password');
        }

        $user = User::where('email', $email)->whereNotNull('email_verified_at')->first();

        if(!$user){
            return redirect()->back()->with('error', 'Invalid email');
        }

        if(!$user->password_expire_at || $user->password_expire_at->isPast()){
            session()->forget(['forgot_pass', 'isResetPass']);
            return redirect()->route('forgot.password')->with('error', 'Time expired');
        }

        $user->password = Hash::make($validate['password']);
        $user->password_expire_at = null;
        $user->save();

        session()->forget(['forgot_pass', 'isResetPass']);

        return redirect()->route('login')->with('success', 'Password reset successfully');
    }

    public function logout(Request $req){
        Auth::logout();

        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully');
    }
}
