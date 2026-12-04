<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PageBlock extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function booted(): void
    {
        static::creating(function (PageBlock $block) {
            if (empty($block->id)) {
                $block->id = (string) Str::uuid();
            }
        });
    }

    protected $fillable = [
        'id',
        'page_id',
        'type',
        'section_key',
        'is_visible',
        'order',
        'content',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'order' => 'integer',
        'content' => 'array',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }
}
