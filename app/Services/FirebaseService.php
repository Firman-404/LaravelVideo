<?php

namespace App\Services;

use Kreait\Firebase\Factory;

class FirebaseService
{
    protected $firebase;

    public function __construct()
    {
        $this->firebase = (new Factory)
            ->withServiceAccount(storage_path('app/firebase/firebase_credentials.json'));
    }

    public function getFirestore()
    {
        return $this->firebase->createFirestore()->database();
    }

    public function getAuth()
    {
        return $this->firebase->createAuth();
    }
}
