<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        // Método que valida las credenciales y autentica al usuario
        // https://laravel.com/docs/10.x/authentication#authenticating-users
        if (Auth::attempt($credentials, $remember)) {
            // Regenerar sesión para web
            if (!$request->expectsJson()) {
                $request->session()->regenerate();
            }

            $user = Auth::user();
            /** @var \App\Models\User $user */
            $jwt = $user->createJwtToken($request);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Sesión iniciada correctamente.', 
                    'token' => $jwt
                ], 200);
            } else {
                // Guardamos el token en la sesión
                session(['jwt_token' => $jwt]);
                return redirect()->intended('/proyectos')
                    ->with('success', 'Sesión iniciada correctamente.');
            }
        }

        return request()->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Credenciales inválidas'], 422)
            : redirect()->back()
                ->withErrors(['general' => 'Credenciales inválidas.',])
                ->onlyInput('email'); // mantiene el correo ingresado en el input
    }

    public function me(Request $request)
    {
        // Obtener el JWT decodificado desde el middleware
        $jwt = $request->attributes->get('jwt');

        if (!$jwt) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        // Devolver los datos directamente del token
        return response()->json([
            'id'    => $jwt->sub,
            'name'  => $jwt->name,
            'email' => $jwt->email,
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            // 'password_confirmation' => 'required',
        ]);

        $user = User::create($data);

        if (!$request->expectsJson()) {
            // Método para iniciar sesión automáticamente después del registro
            // El problema es que no genera el token JWT
            // Probar despues con libreria JWT Tymon a ver si se puede automatizar
            Auth::login($user);
            
            $user = Auth::user();
            /** @var \App\Models\User $user */
            $jwt = $user->createJwtToken($request);

            session(['jwt_token' => $jwt]);

            event(new Registered($user));
        }

        return request()->expectsJson()
            ? response()->json(['success' => true, 'user' => $user], 201)
            : redirect()->route('verification.notice');
    }

    // public function update(Request $request)
    // {
    //     $request->validate([
    //         'current_password' => ['required', 'string'],
    //         'password' => ['required', 'string', 'confirmed'],
    //     ]);

    //     $user = $request->user();

    //     // Verifica que la contraseña actual sea correcta
    //     if (!Hash::check($request->current_password, $user->password)) {
    //         return back()->withErrors(['current_password' => 'Contraseña incorrecta']);
    //     }

    //     // Actualiza la contraseña
    //     $user->password = bcrypt($request->password);
    //     $user->save();

    //     // Cierra las sesiones en otros dispositivos
    //     Auth::logoutOtherDevices($request->current_password);

    //     return back()->with('status', 'Contraseña actualizada correctamente');
    // }

    public function destroy(Request $request)
    {
        $token = $request->bearerToken() ?? Session::get('jwt_token');
        $jwt = $request->attributes->get('jwt');

        if ($token && $jwt) {
            $user = \App\Models\User::find($jwt->sub);
            if ($user) {
                $user->revokeJwt($token);
            }
        }

        Auth::logout();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Sesión cerrada correctamente']);
        } else {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            Session::forget('jwt_token');
            return redirect('/');
        }
    }
}
