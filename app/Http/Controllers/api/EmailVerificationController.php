<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class EmailVerificationController extends Controller
{
    // GET /email/verify/{id}/{hash}
    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()?->hasVerifiedEmail()) {
            return redirect(config('app.frontend_url', 'http://localhost:5173').'/email-verified?already=1');
        }

        if ($request->user() && $request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        // For API links (no session), you can validate signed URL manually and then lookup the user:
        // If you prefer the session-based approach, protect with 'auth' middleware and hit from logged-in state.

        return redirect(config('app.frontend_url', 'http://localhost:5173').'/email-verified?success=1');
    }

    // POST /email/verification-notification (auth required)
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email already verified'], 200);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Verification link sent'], 202);
    }
}
