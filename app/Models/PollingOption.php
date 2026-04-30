<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PollingOption extends Model {
    protected $fillable = ['polling_id','option','votes'];
    public function polling() { return $this->belongsTo(Polling::class); }
}
