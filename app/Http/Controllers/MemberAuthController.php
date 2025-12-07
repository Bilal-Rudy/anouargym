<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Member;

class MemberAuthController extends Controller
{
    public function showLogin()
    {
        return view('members.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        // البحث على member
        $member = Member::where('email', $request->email)
                        ->where('phone', $request->phone)
                        ->first();

        // إذا لقيناه نعمل login
        if ($member) {
            Auth::guard('member')->login($member); // login بلا password
            return redirect()->route('members.show');
        }

        // إذا ما لقيناهش نرجع خطأ
        return back()->withErrors(['error' => 'Email ou téléphone incorrect']);
    }

    public function logout()
{
    Auth::guard('member')->logout();
    return redirect('/'); // ou redirect()->route('home') si tu as une route nommée
}

}
