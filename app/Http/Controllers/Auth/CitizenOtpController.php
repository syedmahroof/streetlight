<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CitizenOtpController extends Controller
{
    private const DEFAULT_OTP = '8888';

    public function create(): Response
    {
        return Inertia::render('Auth/CitizenLogin');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/', 'max:15'],
        ], [
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number.',
        ]);

        $phone = $request->phone;

        // Invalidate any existing OTPs for this phone
        OtpVerification::where('phone', $phone)->delete();

        // Create new OTP — hardcoded to 8888 until SMS is integrated
        OtpVerification::create([
            'phone'      => $phone,
            'otp'        => self::DEFAULT_OTP,
            'expires_at' => now()->addMinutes(10),
        ]);

        // TODO: Send real SMS via provider (e.g. MSG91, Twilio)
        // SmsService::send($phone, "Your JanaShabdam OTP is " . self::DEFAULT_OTP);

        return back()->with('otp_sent', true)->with('otp_phone', $phone);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'otp'   => ['required', 'string', 'size:4'],
            'name'  => ['nullable', 'string', 'max:255'],
        ]);

        $phone = $request->phone;

        $record = OtpVerification::where('phone', $phone)
            ->where('verified', false)
            ->latest()
            ->first();

        if (! $record || $record->isExpired() || $record->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP. Please try again.']);
        }

        $record->update(['verified' => true]);

        // Find or create citizen user by phone
        $user = User::firstOrCreate(
            ['phone' => $phone],
            [
                'name'   => $request->name ?: 'Citizen ' . substr($phone, -4),
                'role'   => 'citizen',
                'locale' => 'en',
            ]
        );

        // Update name if provided and it was auto-generated
        if ($request->name && str_starts_with($user->name, 'Citizen ')) {
            $user->update(['name' => $request->name]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }
}
