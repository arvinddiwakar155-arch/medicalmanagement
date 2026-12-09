<?php
namespace App\Http\Controllers;
use App\Models\Supplier; use Illuminate\Http\Request;
class SupplierController extends Controller {
 public function suppliers(){ $suppliers=Supplier::latest()->get(); return view('suppliers',compact('suppliers')); }
 public function store(Request $r){ $d=$r->validate(['company_name'=>'required|string|max:255','gst_number'=>'nullable|string|max:30','contact_person'=>'required|string|max:255','email'=>'required|email|max:255','phone'=>'required|string|max:20','total_supply'=>'nullable|numeric|min:0','status'=>'required|string','address'=>'nullable|string']); Supplier::create($d); return back()->with('success','Supplier saved successfully.'); }
 public function update(Request $r,$id){ $d=$r->validate(['company_name'=>'required|string|max:255','gst_number'=>'nullable|string|max:30','contact_person'=>'required|string|max:255','email'=>'required|email|max:255','phone'=>'required|string|max:20','total_supply'=>'nullable|numeric|min:0','status'=>'required|string','address'=>'nullable|string']); Supplier::findOrFail($id)->update($d); return back()->with('success','Supplier updated successfully.'); }
 public function destroy($id){ Supplier::findOrFail($id)->delete(); return back()->with('success','Supplier deleted successfully.'); }
}
