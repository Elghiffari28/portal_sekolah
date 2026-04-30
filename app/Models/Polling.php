<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Polling extends Model {
    protected $fillable = ['question','is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function options() { return $this->hasMany(PollingOption::class); }
}
