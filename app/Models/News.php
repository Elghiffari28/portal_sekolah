<?php
// ============================================================
// FILE: app/Models/News.php
// ============================================================
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model {
    use HasFactory;
    protected $fillable = ['title','slug','excerpt','content','image','is_published','published_at','user_id'];
    protected $casts = ['is_published' => 'boolean','published_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
}
