<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminInsightPageController extends Controller
{
    /**
     * List all dynamic insight & article pages
     */
    public function index()
    {
        $insightPages = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])
        ->where('template', 'Insight')
        ->orWhere('id', 'like', 'insight-%')
        ->orWhere('id', 'like', 'ins-art-%')
        ->orderBy('created_at', 'desc')
        ->get();

        return view('admin.insights.pages.index', compact('insightPages'));
    }

    /**
     * Show form to create a new dynamic article/insight page
     */
    public function create()
    {
        $page = new Page([
            'status' => 'Published',
            'template' => 'Insight',
            'author' => 'FS Advisory Research Desk',
        ]);

        $hero = [
            'title' => '',
            'subtitle' => 'MARKET OUTLOOK',
            'body' => '',
            'image' => '/insight_hero.png',
            'read_time' => '5 MIN READ',
            'published_date' => now()->format('F Y'),
            'buttonText' => 'BOOK STRATEGY SESSION',
            'buttonUrl' => '#booking-modal',
            'secondaryButtonText' => 'EXPLORE ALL INSIGHTS',
            'secondaryButtonUrl' => '/insights',
        ];

        $contentBlock = [
            'title' => 'Executive Analysis & Market Overview',
            'subtitle' => 'IN-DEPTH RESEARCH SCOPE',
            'body' => '',
        ];

        $faq = [
            'heading' => 'Frequently Asked Questions',
            'subtitle' => 'ARTICLE & TOPIC QUESTIONS',
            'is_visible' => true,
            'items' => [
                [
                    'question' => 'What methodology was used in this market insight report?',
                    'answer' => 'Our research combines proprietary transaction data from the Dubai Land Department (DLD), developer project milestones, and macroeconomic indicators verified by our advisory team.',
                ],
                [
                    'question' => 'How can I request a tailored portfolio analysis based on this insight?',
                    'answer' => 'You can request a bespoke private consultation with our research and investment team by scheduling a strategic consultation.',
                ],
            ],
        ];

        return view('admin.insights.pages.form', compact('page', 'hero', 'contentBlock', 'faq'));
    }

    /**
     * Store new dynamic insight article page
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'slug' => 'nullable|string|max:255',
            'status' => 'required|string|in:Published,Draft',
            'author' => 'nullable|string|max:150',
            'read_time' => 'nullable|string|max:50',
            'published_date' => 'nullable|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',

            // Hero section
            'hero_title' => 'nullable|string',
            'hero_subtitle' => 'nullable|string',
            'hero_body' => 'nullable|string',
            'hero_image' => 'nullable|string',
            'hero_image_file' => 'nullable|image|max:12288',
            'hero_button_text' => 'nullable|string|max:100',
            'hero_button_url' => 'nullable|string|max:255',
            'hero_secondary_button_text' => 'nullable|string|max:100',
            'hero_secondary_button_url' => 'nullable|string|max:255',

            // Content editor
            'content_title' => 'nullable|string',
            'content_subtitle' => 'nullable|string',
            'content_body' => 'nullable|string',

            // FAQs section
            'faq_heading' => 'nullable|string|max:255',
            'faq_subtitle' => 'nullable|string|max:255',
            'faq_is_visible' => 'nullable',
            'faq_items' => 'nullable|array',

            // FAQs section
            'faq_heading' => 'nullable|string|max:255',
            'faq_subtitle' => 'nullable|string|max:255',
            'faq_is_visible' => 'nullable',
            'faq_items' => 'nullable|array',
        ]);

        // Clean & unique slug
        $baseSlug = Str::slug($validated['slug'] ?: $validated['title']);
        $slug = $baseSlug;
        $count = 1;
        while (Page::where('template', 'Insight')->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $pageId = 'insight-' . $slug . '-' . time();
        $category = $validated['category'] ?: ($validated['hero_subtitle'] ?: 'MARKET INSIGHT');

        // 1. Create Page
        $page = Page::create([
            'id' => $pageId,
            'page_name' => $validated['title'],
            'title' => $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'],
            'template' => 'Insight',
            'is_fixed' => false,
            'author' => $validated['author'] ?: 'FS Advisory Research Desk',
            'last_edited' => now()->format('Y-m-d H:i:s'),
            'meta_title' => $validated['meta_title'] ?: ($validated['title'] . ' | FS Advisory Dubai Insights'),
            'meta_description' => $validated['meta_description'] ?: ($validated['hero_body'] ?: ('Read in-depth market intelligence on ' . $validated['title'] . ' from FS Real Estate Advisory.')),
            'meta_keywords' => $validated['meta_keywords'] ?: ($validated['title'] . ', dubai property report, uae real estate insights, ' . strtolower($category)),
            'canonical_url' => 'https://fsadvisory.ae/insights/' . ltrim($slug, '/'),
            'global_sections' => $request->input('global_sections', []),
        ]);

        // 2. Handle Hero Image File Upload
        $heroImagePath = $validated['hero_image'] ?: '/insight_hero.png';
        if ($request->hasFile('hero_image_file')) {
            $file = $request->file('hero_image_file');
            if ($file->isValid()) {
                $destPath = public_path('uploads/hero');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0755, true);
                }
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                $fileName = time() . '_' . $cleanName . '.' . $ext;
                $file->move($destPath, $fileName);
                $heroImagePath = '/uploads/hero/' . $fileName;
            }
        }

        // 3. Create Hero Block
        $heroContent = [
            'heading' => $validated['hero_title'] ?: $validated['title'],
            'title' => $validated['hero_title'] ?: $validated['title'],
            'subtitle' => strtoupper($category),
            'category' => strtoupper($category),
            'body' => $validated['hero_body'] ?: '',
            'image' => $heroImagePath,
            'images' => [
                ['url' => $heroImagePath, 'alt' => $validated['title']],
            ],
            'read_time' => $validated['read_time'] ?: '5 MIN READ',
            'published_date' => $validated['published_date'] ?: now()->format('F Y'),
            'buttonText' => $validated['hero_button_text'] ?: 'BOOK STRATEGY SESSION',
            'buttonUrl' => $validated['hero_button_url'] ?: '#booking-modal',
            'secondaryButtonText' => $validated['hero_secondary_button_text'] ?: 'EXPLORE ALL INSIGHTS',
            'secondaryButtonUrl' => $validated['hero_secondary_button_url'] ?: '/insights',
        ];

        PageBlock::create([
            'id' => 'ins-' . $slug . '-hero',
            'page_id' => $page->id,
            'type' => 'InsightHeroSection',
            'section_key' => 'ins-hero',
            'is_visible' => true,
            'order' => 1,
            'content' => $heroContent,
        ]);

        // 4. Create Content Block (Summernote Rich WYSIWYG)
        $contentBlockData = [
            'heading' => $validated['content_title'] ?: 'Executive Analysis & Market Overview',
            'title' => $validated['content_title'] ?: 'Executive Analysis & Market Overview',
            'subtitle' => $validated['content_subtitle'] ?: 'IN-DEPTH RESEARCH SCOPE',
            'body' => $validated['content_body'] ?: '',
        ];

        PageBlock::create([
            'id' => 'ins-' . $slug . '-content',
            'page_id' => $page->id,
            'type' => 'InsightContentSection',
            'section_key' => 'ins-content',
            'is_visible' => true,
            'order' => 2,
            'content' => $contentBlockData,
        ]);

        // 5. Create FAQ Block
        $faqItems = [];
        if ($request->has('faq_items') && is_array($request->input('faq_items'))) {
            foreach ($request->input('faq_items') as $fItem) {
                $q = trim(strip_tags($fItem['question'] ?? ''));
                $a = trim($fItem['answer'] ?? '');
                if ($q !== '' || $a !== '') {
                    $faqItems[] = [
                        'question' => $q,
                        'answer' => $a,
                        'title' => $q,
                        'text' => $a,
                    ];
                }
            }
        }

        PageBlock::create([
            'id' => 'ins-' . $slug . '-faqs',
            'page_id' => $page->id,
            'type' => 'FaqSection',
            'section_key' => 'FaqSection',
            'is_visible' => $request->boolean('faq_is_visible', true),
            'order' => 3,
            'content' => [
                'sectionName' => 'FAQs',
                'heading' => $request->input('faq_heading') ?: 'Frequently Asked Questions',
                'subtitle' => $request->input('faq_subtitle') ?: 'ARTICLE & TOPIC QUESTIONS',
                'items' => $faqItems,
            ],
        ]);

        return redirect()->route('admin.insights.pages.index')->with('success', "Article '{$page->title}' created successfully.");
    }

    /**
     * Show form to edit an existing dynamic article/insight page
     */
    public function edit($id)
    {
        $page = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])->findOrFail($id);

        $heroBlock = $page->blocks->firstWhere('type', 'InsightHeroSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-hero')
            ?? $page->blocks->first();

        $contentBlockModel = $page->blocks->firstWhere('type', 'InsightContentSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-content')
            ?? $page->blocks->skip(1)->first();

        $faqBlock = $page->blocks->firstWhere('type', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-faqs');

        $hero = $heroBlock ? ($heroBlock->content ?? []) : [];
        $contentBlock = $contentBlockModel ? ($contentBlockModel->content ?? []) : [];
        $faq = $faqBlock ? [
            'heading' => $faqBlock->content['heading'] ?? 'Frequently Asked Questions',
            'subtitle' => $faqBlock->content['subtitle'] ?? 'ARTICLE & TOPIC QUESTIONS',
            'is_visible' => $faqBlock->is_visible ?? true,
            'items' => $faqBlock->content['items'] ?? [],
        ] : [
            'heading' => 'Frequently Asked Questions',
            'subtitle' => 'ARTICLE & TOPIC QUESTIONS',
            'is_visible' => true,
            'items' => [
                [
                    'question' => 'What methodology was used in this market insight report?',
                    'answer' => 'Our research combines proprietary transaction data from the Dubai Land Department (DLD), developer project milestones, and macroeconomic indicators verified by our advisory team.',
                ],
                [
                    'question' => 'How can I request a tailored portfolio analysis based on this insight?',
                    'answer' => 'You can request a bespoke private consultation with our research and investment team by scheduling a strategic consultation.',
                ],
            ],
        ];

        return view('admin.insights.pages.form', compact('page', 'hero', 'contentBlock', 'faq'));
    }

    /**
     * Update existing dynamic article/insight page
     */
    public function update(Request $request, $id)
    {
        $page = Page::with('blocks')->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'slug' => 'nullable|string|max:255',
            'status' => 'required|string|in:Published,Draft',
            'author' => 'nullable|string|max:150',
            'read_time' => 'nullable|string|max:50',
            'published_date' => 'nullable|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',

            // Hero section
            'hero_title' => 'nullable|string',
            'hero_subtitle' => 'nullable|string',
            'hero_body' => 'nullable|string',
            'hero_image' => 'nullable|string',
            'hero_image_file' => 'nullable|image|max:12288',
            'hero_button_text' => 'nullable|string|max:100',
            'hero_button_url' => 'nullable|string|max:255',
            'hero_secondary_button_text' => 'nullable|string|max:100',
            'hero_secondary_button_url' => 'nullable|string|max:255',

            // Content editor
            'content_title' => 'nullable|string',
            'content_subtitle' => 'nullable|string',
            'content_body' => 'nullable|string',

            // FAQs section
            'faq_heading' => 'nullable|string|max:255',
            'faq_subtitle' => 'nullable|string|max:255',
            'faq_is_visible' => 'nullable',
            'faq_items' => 'nullable|array',
        ]);

        // Keep or update slug safely
        if (!empty($validated['slug']) && $validated['slug'] !== $page->slug) {
            $baseSlug = Str::slug($validated['slug']);
            $slug = $baseSlug;
            $count = 1;
            while (Page::where('template', 'Insight')->where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            $page->slug = $slug;
        }

        $category = $validated['category'] ?: ($validated['hero_subtitle'] ?: 'MARKET INSIGHT');

        // 1. Update Page
        $page->page_name = $validated['title'];
        $page->title = $validated['title'];
        $page->status = $validated['status'];
        $page->author = $validated['author'] ?: ($page->author ?: 'FS Advisory Research Desk');
        $page->last_edited = now()->format('Y-m-d H:i:s');
        $page->meta_title = $validated['meta_title'] ?: ($validated['title'] . ' | FS Advisory Dubai Insights');
        $page->meta_description = $validated['meta_description'] ?: ($validated['hero_body'] ?: ('Read in-depth market intelligence on ' . $validated['title'] . ' from FS Real Estate Advisory.'));
        $page->meta_keywords = $validated['meta_keywords'] ?: ($validated['title'] . ', dubai property report, uae real estate insights, ' . strtolower($category));
        $page->canonical_url = 'https://fsadvisory.ae/insights/' . ltrim($page->slug, '/');
        $page->global_sections = $request->input('global_sections', []);
        $page->save();

        // 2. Handle Hero Image File Upload
        $heroImagePath = $validated['hero_image'] ?: '/insight_hero.png';
        if ($request->hasFile('hero_image_file')) {
            $file = $request->file('hero_image_file');
            if ($file->isValid()) {
                $destPath = public_path('uploads/hero');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0755, true);
                }
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                $fileName = time() . '_' . $cleanName . '.' . $ext;
                $file->move($destPath, $fileName);
                $heroImagePath = '/uploads/hero/' . $fileName;
            }
        }

        // 3. Update or Create Hero Block
        $heroBlock = $page->blocks->firstWhere('type', 'InsightHeroSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-hero')
            ?? $page->blocks->first();

        $rawHeroBody = (string) ($validated['hero_body'] ?? '');
        $heroTextOnly = trim(strip_tags($rawHeroBody, '<img><iframe><video><audio><svg>'));
        $heroHasMedia = (bool) preg_match('/<(img|iframe|video|audio|svg)/i', $rawHeroBody);
        $heroBodyClean = (!$heroHasMedia && $heroTextOnly === '') ? '' : $rawHeroBody;

        $heroData = [
            'heading' => $validated['hero_title'] ?: $validated['title'],
            'title' => $validated['hero_title'] ?: $validated['title'],
            'subtitle' => strtoupper($category),
            'category' => strtoupper($category),
            'body' => $heroBodyClean,
            'image' => $heroImagePath,
            'images' => [
                ['url' => $heroImagePath, 'alt' => $validated['title']],
            ],
            'read_time' => $validated['read_time'] ?: '5 MIN READ',
            'published_date' => $validated['published_date'] ?: now()->format('F Y'),
            'buttonText' => $validated['hero_button_text'] ?: 'BOOK STRATEGY SESSION',
            'buttonUrl' => $validated['hero_button_url'] ?: '#booking-modal',
            'secondaryButtonText' => $validated['hero_secondary_button_text'] ?: 'EXPLORE ALL INSIGHTS',
            'secondaryButtonUrl' => $validated['hero_secondary_button_url'] ?: '/insights',
        ];

        if ($heroBlock) {
            $heroBlock->content = $heroData;
            $heroBlock->save();
        } else {
            PageBlock::create([
                'id' => 'ins-' . $page->slug . '-hero',
                'page_id' => $page->id,
                'type' => 'InsightHeroSection',
                'section_key' => 'ins-hero',
                'is_visible' => true,
                'order' => 1,
                'content' => $heroData,
            ]);
        }

        // 4. Update or Create Content Block
        $contentBlock = $page->blocks->firstWhere('type', 'InsightContentSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-content')
            ?? $page->blocks->skip(1)->first();

        $rawContentBody = (string) ($validated['content_body'] ?? '');
        $contentTextOnly = trim(strip_tags($rawContentBody, '<img><iframe><video><audio><svg>'));
        $contentHasMedia = (bool) preg_match('/<(img|iframe|video|audio|svg)/i', $rawContentBody);
        $contentBodyClean = (!$contentHasMedia && $contentTextOnly === '') ? '' : $rawContentBody;

        $contentData = [
            'heading' => $validated['content_title'] ?: 'Executive Analysis & Market Overview',
            'title' => $validated['content_title'] ?: 'Executive Analysis & Market Overview',
            'subtitle' => $validated['content_subtitle'] ?: 'IN-DEPTH RESEARCH SCOPE',
            'body' => $contentBodyClean,
        ];

        if ($contentBlock) {
            $contentBlock->content = $contentData;
            $contentBlock->save();
        } else {
            PageBlock::create([
                'id' => 'ins-' . $page->slug . '-content',
                'page_id' => $page->id,
                'type' => 'InsightContentSection',
                'section_key' => 'ins-content',
                'is_visible' => true,
                'order' => 2,
                'content' => $contentData,
            ]);
        }

        // 5. Update or Create FAQ Block
        $faqBlock = $page->blocks->firstWhere('type', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-faqs');

        $faqItems = [];
        if ($request->has('faq_items') && is_array($request->input('faq_items'))) {
            foreach ($request->input('faq_items') as $fItem) {
                $q = trim(strip_tags($fItem['question'] ?? ''));
                $a = trim($fItem['answer'] ?? '');
                if ($q !== '' || $a !== '') {
                    $faqItems[] = [
                        'question' => $q,
                        'answer' => $a,
                        'title' => $q,
                        'text' => $a,
                    ];
                }
            }
        }

        $faqContent = [
            'sectionName' => 'FAQs',
            'heading' => $request->input('faq_heading') ?: 'Frequently Asked Questions',
            'subtitle' => $request->input('faq_subtitle') ?: 'ARTICLE & TOPIC QUESTIONS',
            'items' => $faqItems,
        ];
        $faqVisible = $request->boolean('faq_is_visible', true);

        if ($faqBlock) {
            $faqBlock->update([
                'content' => $faqContent,
                'is_visible' => $faqVisible,
                'order' => 3,
            ]);
        } else {
            PageBlock::create([
                'id' => 'ins-' . $page->slug . '-faqs',
                'page_id' => $page->id,
                'type' => 'FaqSection',
                'section_key' => 'FaqSection',
                'is_visible' => $faqVisible,
                'order' => 3,
                'content' => $faqContent,
            ]);
        }

        $redirectParams = ['id' => $page->id];
        if ($request->filled('active_tab')) {
            $redirectParams['tab'] = $request->input('active_tab');
        }

        return redirect()->route('admin.insights.pages.edit', $redirectParams)->with('success', "Article '{$page->title}' updated successfully.");
    }

    /**
     * Delete dynamic article page
     */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $title = $page->title;

        // Delete associated blocks
        PageBlock::where('page_id', $page->id)->delete();
        $page->delete();

        return redirect()->route('admin.insights.pages.index')->with('success', "Article '{$title}' deleted successfully.");
    }
}
