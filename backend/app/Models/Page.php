<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'slug',
        'status',
        'template',
        'is_fixed',
        'author',
        'last_edited',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
    ];

    protected $casts = [
        'is_fixed' => 'boolean',
    ];

    public function blocks()
    {
        return $this->hasMany(PageBlock::class, 'page_id', 'id')->orderBy('order', 'asc');
    }
}
