<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Alumni extends Model {
    protected $fillable = ['name','graduation_year','current_school','photo','story','is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
