<?php
namespace App\Http\Controllers;
use App\Models\Category; use App\Models\Company; use App\Models\Medicine; use Illuminate\Http\Request;
class MedicinesController extends Controller {
 public function medicines(){ $category=Category::all(); $company=Company::all(); $allmedicine=Medicine::latest()->get(); return view('medicines',compact('category','company','allmedicine')); }
 private function rules(): array { return ['name'=>'required|string|max:255','genericname'=>'required|string|max:255','category'=>'required|exists:categories,id','company'=>'required|exists:companies,id','batchnumber'=>'required|string|max:100','pprice'=>'required|numeric|min:0','sprice'=>'required|numeric|min:0','stock'=>'required|integer|min:0','expiry'=>'required|string','status'=>'required|in:In Stock,Low Stock,Out of Stock']; }
 public function medicinestore(Request $request){ Medicine::create($request->validate($this->rules())); return back()->with('success','Medicine added successfully.'); }
 public function medicineedit($id){ $medicine=Medicine::findOrFail($id); $category=Category::all(); $company=Company::all(); return view('medicineedit',compact('medicine','category','company')); }
 public function medicineupdate(Request $request,$id){ Medicine::findOrFail($id)->update($request->validate($this->rules())); return redirect()->route('medicines')->with('success','Medicine updated successfully.'); }
 public function medicinedelete($id){ Medicine::findOrFail($id)->delete(); return back()->with('success','Medicine deleted successfully.'); }
}
