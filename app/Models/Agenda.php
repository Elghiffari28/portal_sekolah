<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model {
    protected $fillable = ['title','slug','description','location','event_date','event_time','is_active'];
    protected $casts = ['is_active' => 'boolean', 'event_date' => 'date'];
}
