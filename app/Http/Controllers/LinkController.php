<?php namespace App\Http\Controllers; use App\Models\Link; use Illuminate\Http\Request;
class LinkController extends Controller {
    public function landing() { return view('landing'); }
    public function profile($username) { $user = \App\Models\User::where('name', $username)->first(); abort_if(!$user, 404); $links = $user->links; return view('profile', compact('user', 'links')); }
    public function dashboard() { $links = auth()->user()->links; return view('dashboard', compact('links')); }
    public function store(Request $request) { auth()->user()->links()->create($request->all()); return back()->with('success', 'Link hinzugefügt!'); }
    public function destroy(Link $link) { $link->delete(); return back(); }
}
