<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsType extends Model
{
    protected $table = 'news_types'; // optional (Laravel өөрөө ойлгоно)

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];
    public function news()
    {
        return $this->hasMany(News::class);
    }
}
