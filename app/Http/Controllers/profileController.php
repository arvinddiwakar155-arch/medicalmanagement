<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Storage;
class profileController extends Controller {
 public function profile(){ return view('profile',['user'=>auth()->user()]); }
 public function update(Request $r){ $user=auth()->user(); $d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email,'.$user->id,'phone'=>'nullable|string|max:20','designation'=>'nullable|string|max:100','avatar'=>'nullable|image|max:2048']); if($r->hasFile('avatar')){ if($user->avatar) Storage::disk('public')->delete($user->avatar); $d['avatar']=$r->file('avatar')->store('avatars','public'); } $user->update($d); return back()->with('success','Profile updated successfully.'); }
}
