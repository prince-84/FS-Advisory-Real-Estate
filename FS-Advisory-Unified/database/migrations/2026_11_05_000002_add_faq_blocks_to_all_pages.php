<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\Faq;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $pages = Page::with('blocks')->get();

        // Retrieve existing standalone faqs if available
        $existingFaqs = [];
        try {
            $faqs = Faq::where('is_active', true)->orderBy('order', 'asc')->get();
            foreach ($faqs as $f) {
                $existingFaqs[] = [
                    'question' => $f->question,
                    'answer' => $f->answer,
                ];
            }
        } catch (\Throwable $e) {
            $existingFaqs = [];
        }

        if (empty($existingFaqs)) {
            $existingFaqs = [
                [
                    'question' => 'Can foreign nationals purchase freehold property in Dubai?',
                    'answer' => 'Yes, foreign nationals of any nationality can purchase freehold real estate in designated investment areas across Dubai with 100% foreign ownership.',
                ],
                [
                    'question' => 'What are the typical payment structures for off-plan properties?',
                    'answer' => 'Off-plan developments typically feature structured milestone payment plans (such as 60/40, 70/30, or post-handover payment plans spanning 2 to 5 years) linked to construction milestones.',
                ],
                [
                    'question' => 'Are there any property taxes or capital gains taxes in Dubai?',
                    'answer' => 'Dubai does not levy recurring annual property taxes, capital gains tax, or rental income taxes. Investors only pay a one-time Dubai Land Department (DLD) transfer fee of 4%.',
                ],
                [
                    'question' => 'How does the UAE Golden Visa work through real estate investment?',
                    'answer' => 'Investors purchasing properties with a minimum valuation of AED 2,000,000 qualify for the 10-Year Renewable UAE Golden Visa, covering spouses, children, and domestic staff.',
                ],
            ];
        }

        foreach ($pages as $page) {
            $hasFaqBlock = $page->blocks->contains(function ($b) {
                return in_array($b->section_key, ['FaqSection', 'faqs', 'home-buyerguide', 'BuyerGuideHomeSection'])
                    || in_array($b->type, ['FaqSection', 'FaqsSection', 'BuyerGuideHomeSection']);
            });

            if (!$hasFaqBlock) {
                $maxOrder = $page->blocks->max('order') ?? 0;
                $slug = $page->slug ?: 'page';

                $items = ($page->slug === 'home') ? $existingFaqs : [
                    [
                        'question' => 'What advisory services are provided for ' . ($page->page_name ?? $page->title) . '?',
                        'answer' => 'FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.',
                    ],
                    [
                        'question' => 'How can I schedule a consultation with an FS Advisory partner?',
                        'answer' => 'You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.',
                    ],
                ];

                PageBlock::create([
                    'id' => 'block-' . \Illuminate\Support\Str::slug($slug) . '-faqs',
                    'page_id' => $page->id,
                    'type' => 'FaqSection',
                    'section_key' => 'FaqSection',
                    'is_visible' => true,
                    'order' => $maxOrder + 1,
                    'content' => [
                        'sectionName' => 'FAQs',
                        'heading' => 'Frequently Asked Questions',
                        'subtitle' => 'ANSWERS & COMMON INQUIRIES',
                        'items' => $items,
                    ],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        PageBlock::where('type', 'FaqSection')
            ->orWhere('section_key', 'FaqSection')
            ->delete();
    }
};

