<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Page;
use App\Models\PageBlock;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            $pages = Page::where('slug', '!=', 'home')->get();

            foreach ($pages as $page) {
                $hasBlock = PageBlock::where('page_id', $page->id)
                    ->where(function ($q) {
                        $q->whereIn('section_key', ['FullContentSection', 'page-content', 'main-content'])
                          ->orWhereIn('type', ['FullContentSection', 'ContentSection']);
                    })
                    ->exists();

                if (!$hasBlock) {
                    $maxOrder = PageBlock::where('page_id', $page->id)->max('order') ?? 0;
                    PageBlock::create([
                        'id' => 'block-' . $page->slug . '-fullcontent',
                        'page_id' => $page->id,
                        'type' => 'FullContentSection',
                        'section_key' => 'FullContentSection',
                        'is_visible' => true,
                        'order' => $maxOrder + 1,
                        'content' => [
                            'sectionName' => 'Full In-Depth Content',
                            'heading' => $page->page_name ?? $page->title,
                            'title' => $page->page_name ?? $page->title,
                            'subtitle' => 'IN-DEPTH OVERVIEW & INSIGHTS',
                            'body' => '',
                        ],
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Safe fallback during installation or initial database setup
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            PageBlock::where('section_key', 'FullContentSection')
                ->where('type', 'FullContentSection')
                ->delete();
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }
};

