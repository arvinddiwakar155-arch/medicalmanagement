<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash; use Illuminate\Validation\Rules\Password;
class ChangepasswordController extends Controller {
 public function changePassword(){ return view('change-password'); }
 public function update(Request $r){ $d=$r->validate(['current_password'=>'required','password'=>['required','confirmed',Password::min(8)]]); $user=$r->user(); if(!Hash::check($d['current_password'],$user->password)) return back()->withErrors(['current_password'=>'Current password is incorrect.']); $user->update(['password'=>Hash::make($d['password'])]); return back()->with('success','Password changed successfully.'); }
}
