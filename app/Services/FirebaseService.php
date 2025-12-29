<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;

class FirebaseService
{
    protected $auth;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials.file'))
            ->withProjectId(config('firebase.project_id'));

        $this->auth = $factory->createAuth();
    }

    public function sendPasswordResetEmail($email)
    {
        try {
            $this->auth->sendPasswordResetLink($email);
            return ['success' => true, 'message' => 'Email de réinitialisation envoyé.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function verifyPasswordResetCode($code)
    {
        try {
            $this->auth->verifyPasswordResetCode($code);
            return ['success' => true];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function confirmPasswordReset($code, $newPassword)
    {
        try {
            $this->auth->confirmPasswordReset($code, $newPassword);
            return ['success' => true, 'message' => 'Mot de passe réinitialisé avec succès.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function getUserByEmail($email)
    {
        try {
            $user = $this->auth->getUserByEmail($email);
            return ['success' => true, 'user' => $user];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}