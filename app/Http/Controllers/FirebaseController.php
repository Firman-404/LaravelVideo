<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;

class FirebaseController extends Controller
{
    public function store(FirebaseService $firebase)
    {
        $firestore = $firebase->getFirestore();
        $firestore->collection('users')->add([
            'name' => 'Firman',
            'email' => 'firman@example.com'
        ]);

        return response()->json(['message' => 'Data berhasil disimpan ke Firestore']);
    }

    public function register(FirebaseService $firebase)
    {
        $auth = $firebase->getAuth();
        $user = $auth->createUserWithEmailAndPassword('firman@example.com', 'password123');

        return response()->json(['message' => 'User Firebase berhasil dibuat', 'uid' => $user->uid]);
    }
}
