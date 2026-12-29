<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ], [
            'email.required' => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'email.email' => 'لطفاً یک ایمیل معتبر وارد کنید.',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $existing = Subscriber::where('email', $email)->exists();

        if (! $existing) {
            Subscriber::create(['email' => $email]);
        }

        $message = $existing
            ? 'شما قبلاً عضو خبرنامه شده‌اید.'
            : setting('newsletter_success', 'عضویت شما در خبرنامهٔ شهدین ثبت شد.');

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('newsletter_status', $message);
    }
}
