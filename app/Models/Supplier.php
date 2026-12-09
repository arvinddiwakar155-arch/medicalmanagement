<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Supplier extends Model { protected $fillable=['company_name','gst_number','contact_person','email','phone','total_supply','status','address']; }
