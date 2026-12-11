<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class AuthController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');

    }

    public function store(LoginRequest $request)
    {

        if (auth()->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput()
            ->withErrors('ایمیل یا رمز عبور اشتباه است.');

    }

    public function logout()
    {
        try{
            auth()->logout();
            return redirect()->route('admin.auth.login');
        }catch (Exception $e){
            Log::error($e->getMessage());
            return back()->withErrors('خطایی پیش آمده است')
                ->withInput();
        }

    }
}
