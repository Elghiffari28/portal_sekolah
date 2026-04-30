<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GalleryVideo extends Model {
    protected $fillable = ['title','youtube_url','thumbnail','description','sort_order','is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function getYoutubeIdAttribute() {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->youtube_url, $m);
        return $m[1] ?? null;
    }
    public function getThumbnailUrlAttribute() {
        $id = $this->youtube_id;
        return $id ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
    }
}
