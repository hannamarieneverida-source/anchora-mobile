<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reservation extends Model {
 protected $fillable=['reservation_code','guest_name','contact_number','email','reservation_type','accommodation','check_in','check_out','total_amount','status','notes'];
 protected $casts=['check_in'=>'date','check_out'=>'date','total_amount'=>'decimal:2'];
}
