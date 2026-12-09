<?php
namespace App\Http\Controllers;
use App\Models\Category; use App\Models\Company; use App\Models\Medicine; use App\Models\Customer; use App\Models\Supplier;
class DashboardController extends Controller { public function dashboard(){ $stats=['medicines'=>Medicine::count(),'categories'=>Category::count(),'companies'=>Company::count(),'customers'=>Customer::count(),'suppliers'=>Supplier::count()]; return view('index',compact('stats')); } public function index(){ return $this->dashboard(); } public function blank(){ return view('blank'); } }
