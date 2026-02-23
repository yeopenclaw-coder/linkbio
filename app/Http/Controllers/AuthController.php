<?php namespace App\Http\Controllers; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use App\Models\User;
class AuthController extends Controller {
    public function showLogin() { return view('login'); }
    public function login(Request $request) { if (Auth::attempt($request->validate(['email'=>'required','password'=>'required']))) { return redirect('/dashboard'); } return back()->withErrors(['email'=>'Invalid']); }
    public function showRegister() { return view('register'); }
    public function register(Request $request) { $u = User::create($request->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:8|confirmed']) + ['password' => bcrypt($request->password)]); Auth::login($u); return redirect('/dashboard'); }
    public function logout(Request $request) { Auth::logout(); return redirect('/'); }
}
