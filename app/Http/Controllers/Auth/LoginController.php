<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Akses_usr;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    public function login(Request $request)
    {
        try {
            //Validasi
            $rules = [
                'email_nidn' => 'required',
                'password' => 'required',
            ];

            $messages = [
                'email_nidn.required' => 'E-Mail / NIDN harus di isi.',
                'password.required' => 'Password harus di isi.',
            ];

            $this->validate($request, $rules, $messages);

            $password = $request->password;
            
            //Cek User menggunakan email
            $email = $request->email_nidn;
            $usr = User::where('email', $email)->first();

            if(!$usr){
                //cek user menggunakan nidn
                $nidn = $request->email_nidn;
                $usr = User::where('nidn', $nidn)->first();
            }

            //untuk pengecekan email apakah ada disistem atau database
            if (!$usr) { //Jika tidak ada
                
                return redirect()->route('login')->with('error_login3', 'E-Mail / NIDN tidak terdaftar.');
            } else { //Jika ada
                if ($usr->email_verified_at == null) { // Jika belum verifikasi
                    return redirect()->route('login')->with('error_login2', 'Akun anda belum di verifikasi.');
                } else {
                    $email = $usr->email;
                    
                    Auth::attempt([
                        'email' => $email,
                        'password' => $password,
                    ]);
      
                    //penyamaan email, password pada database
                    if (Auth::check()) { // jika ada
                        $id_usr = Auth::user()->id_usr;

                        $role_usr = \DB::select("SELECT ru.id_role,r.role
                                                FROM role_usr as ru
                                                LEFT JOIN role as r ON r.id_role = ru.id_role
                                                WHERE ru.id_usr=$id_usr AND ru.deleted_at is null ");
                        
                        if ($role_usr) {
                            Session::put('role', $role_usr[0]);
                            return redirect()->route('page_dashboard');
                        } {
                            return redirect()->route('page_home');
                        }
                    } else { //jika tidak ada
                        return redirect()->route('login')->with('error_login', 'Gagal Login. Pastikan E-Mail / NIDN dan Password telah sesuai.');
                    }
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
