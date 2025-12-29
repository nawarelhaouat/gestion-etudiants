<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirebaseService;

class ResetPasswordController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function showResetForm(Request $request, $token = null)
    {
        // Vérifier si le token est valide
        $verifyResult = $this->firebase->verifyPasswordResetCode($token);
        
        if (!$verifyResult['success']) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Le lien de réinitialisation est invalide ou a expiré.']);
        }

        return view('auth.reset-password', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $result = $this->firebase->confirmPasswordReset(
            $request->token,
            $request->password
        );

        if ($result['success']) {
            return redirect()->route('login')
                ->with('status', $result['message']);
        }

        return back()->withErrors(['email' => $result['message']]);
    }
}