<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'username' => $this->generateUniqueUsername($data['name'], $data['email']),
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Generate a unique username from name and email.
     *
     * @param  string  $name
     * @param  string  $email
     * @return string
     */
    private function generateUniqueUsername($name, $email)
    {
        // Nettoyer le nom pour créer une base de username
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));

        // Si le nom est trop court, utiliser une partie de l'email
        if (strlen($baseUsername) < 3) {
            $emailParts = explode('@', $email);
            $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $emailParts[0]));
        }

        // Si toujours trop court, ajouter des caractères
        if (strlen($baseUsername) < 3) {
            $baseUsername .= 'user';
        }

        $username = $baseUsername;
        $counter = 1;

        // Vérifier si le username existe déjà et ajouter un numéro si nécessaire
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;

            // Limite de sécurité pour éviter une boucle infinie
            if ($counter > 100) {
                $username = $baseUsername . time();
                break;
            }
        }

        return $username;
    }
}
