<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticlePicture extends Model
{
    public $timestamps = false;
    protected $table = 'articles_pictures';

    protected $fillable = [
        'article_id',
        'filename',
        'sort_order',
        'uploaded_at',
        'color_tag',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
