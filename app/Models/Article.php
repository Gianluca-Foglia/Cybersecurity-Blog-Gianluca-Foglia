<?php

namespace App\Models;

use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Article extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'title', 'subtitle', 'body', 'image', 'user_id', 'category_id', 'is_accepted', 'slug'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class);
    }

    public function toSearchableArray(){
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'body' => $this->body,
            'category' => $this->category,
        ];
    }
    
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function readDuration(){
        $totalWords = Str::wordCount($this->body);
        $minutesToRead = round($totalWords / 200);
        return intval($minutesToRead);
    }



protected static function booted()
{
    static::created(function ($article) {
        Log::info('Articolo creato', [
            'article_id' => $article->id,
            'user_id' => Auth::id() ?? null,
            'ip' => request()->ip(),
        ]);
    });

    static::updated(function ($article) {
        Log::info('Articolo modificato', [
            'article_id' => $article->id,
            'user_id' => Auth::id() ?? null,
            'ip' => request()->ip(),
            'changes' => $article->getChanges(),
        ]);
    });

    static::deleted(function ($article) {
        Log::info('Articolo eliminato', [
            'article_id' => $article->id,
            'user_id' => Auth::id() ?? null,
            'ip' => request()->ip(),
        ]);
    });
}

}
