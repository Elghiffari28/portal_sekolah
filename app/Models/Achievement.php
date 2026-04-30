<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model {
    protected $fillable = ['title','student_name','class','category','level','year','image','description','is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
