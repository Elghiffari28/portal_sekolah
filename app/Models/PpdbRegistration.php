<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PpdbRegistration extends Model {
    protected $fillable = ['student_name','birth_place','birth_date','gender','father_name','mother_name','phone','email','address','previous_school','status','notes'];
}
