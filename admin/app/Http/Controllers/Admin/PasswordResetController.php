<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetUrl = url('/admin/password/reset/' . $token . '?email=' . urlencode($request->email));

        try {
            Mail::send([], [], function ($message) use ($request, $resetUrl) {
                $message->to($request->email)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('Password Reset - UAF ORIC Admin')
                    ->html(
                        '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;">'
                        . '<div style="background:#15803d;padding:20px;color:white;"><h2 style="margin:0;">Password Reset Request</h2></div>'
                        . '<div style="padding:24px;">'
                        . '<p>You requested a password reset for your UAF ORIC Admin account.</p>'
                        . '<p>Click the button below to reset your password. This link expires in 60 minutes.</p>'
                        . '<a href="' . $resetUrl . '" style="display:inline-block;background:#15803d;color:white;padding:12px 24px;'
                        . 'text-decoration:none;border-radius:6px;margin:16px 0;">Reset Password</a>'
                        . '<p style="color:#6b7280;font-size:13px;">If you did not request this, ignore this email.</p>'
                        . '</div></div>'
                    );
            });
        } catch (\Exception $e) {
            // Log but don't expose mail errors
        }

        return back()->with('status', 'If an account with that email exists, a reset link has been sent.');
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (! $record || ! Hash::check($request->token, $record->token)) {
            return back()->withErrors(['token' => 'Invalid or expired reset token.']);
        }

        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['token' => 'Reset token has expired.']);
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('admin.login')
            ->with('status', 'Password reset successfully. Please login.');
    }
}
