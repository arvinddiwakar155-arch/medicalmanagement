<?php
namespace App\Http\Controllers;
use App\Models\Customer; use Illuminate\Http\Request;
class CustmoersController extends Controller {
 public function customers(){ $customers=Customer::latest()->get(); return view('customers',compact('customers')); }
 public function store(Request $r){ $d=$r->validate(['name'=>'required|string|max:255','gender'=>'nullable|string','phone'=>'required|string|max:20','email'=>'nullable|email|max:255','age'=>'nullable|integer|min:0','total_purchase'=>'nullable|numeric|min:0','status'=>'required|string','address'=>'nullable|string']); Customer::create($d); return back()->with('success','Customer saved successfully.'); }
 public function update(Request $r,$id){ $d=$r->validate(['name'=>'required|string|max:255','gender'=>'nullable|string','phone'=>'required|string|max:20','email'=>'nullable|email|max:255','age'=>'nullable|integer|min:0','total_purchase'=>'nullable|numeric|min:0','status'=>'required|string','address'=>'nullable|string']); Customer::findOrFail($id)->update($d); return back()->with('success','Customer updated successfully.'); }
 public function destroy($id){ Customer::findOrFail($id)->delete(); return back()->with('success','Customer deleted successfully.'); }
}
