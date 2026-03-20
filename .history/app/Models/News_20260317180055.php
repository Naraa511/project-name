<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'name',
        'content',
        'image',
        'department_id',
        'news_type_id',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // News → Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // News → NewsType
    public function newsType()
    {
        return $this->belongsTo(NewsType::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // Зөвхөн нийтлэгдсэн мэдээ
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /*
    |--------------------------------------------------------------------------
    | Auto logic (published_at)
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::saving(function ($news) {
            // publish үед автоматаар огноо тавих
            if ($news->published_at === null && request('publish')) {
                $news->published_at = now();
            }
        });
    }
}
