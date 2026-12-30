<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminServicePageController extends Controller
{
    protected string $entityLabel = 'Service';
    protected string $entityPlural = 'Services';
    protected string $templateName = 'Service';
    protected string $idPrefix = 'service-';
    protected string $blockPrefix = 'svc-';
    protected string $routePrefix = 'admin.services.pages';
    protected string $urlPrefix = '/services';
    protected string $defaultSecondaryText = 'EXPLORE SERVICES';
    protected string $defaultSecondaryUrl = '/services';
    protected string $defaultHeroSubtitle = 'PREMIER ADVISORY DISCIPLINE';
    protected string $defaultFaqSubtitle = 'SERVICE INQUIRIES & DETAILS';
    protected ?string $mainCmsRoute = 'admin.services.index';
    protected array $mainCmsRouteParams = [];

    protected function getEntityConfig(): array
    {
        return [
            'label' => $this->entityLabel,
            'plural' => $this->entityPlural,
            'template' => $this->templateName,
            'routePrefix' => $this->routePrefix,
            'urlPrefix' => $this->urlPrefix,
            'defaultSecondaryText' => $this->defaultSecondaryText,
            'defaultSecondaryUrl' => $this->defaultSecondaryUrl,
            'defaultHeroSubtitle' => $this->defaultHeroSubtitle,
            'defaultFaqSubtitle' => $this->defaultFaqSubtitle,
            'mainCmsRoute' => $this->mainCmsRoute,
            'mainCmsRouteParams' => $this->mainCmsRouteParams,
        ];
    }

    /**
     * List all dynamic pages
     */
    public function index()
    {
        if ($this->templateName === 'Tool') {
            $toolsMainPage = Page::where('id', 'core-tools')->orWhere('slug', 'tools')->first();
            if ((!$toolsMainPage || !PageBlock::where('page_id', $toolsMainPage->id)->where('id', 'tools-banner')->exists()) && class_exists(\Database\Seeders\ToolsMainPageSeeder::class)) {
                (new \Database\Seeders\ToolsMainPageSeeder())->run();
            }
        } elseif ($this->templateName === 'Overseas') {
            $overseasMainPage = Page::where('id', 'core-overseas')->orWhere('slug', 'overseas')->first();
            if ((!$overseasMainPage || !PageBlock::where('page_id', $overseasMainPage->id)->where('section_key', 'ServicesStepsSection')->exists()) && class_exists(\Database\Seeders\OverseasMainPageSeeder::class)) {
                (new \Database\Seeders\OverseasMainPageSeeder())->run();
            }
        }

        $servicePages = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])
        ->where(function ($q) {
            $q->where('template', $this->templateName)
              ->orWhere('id', 'like', $this->idPrefix . '%');
            if ($this->blockPrefix !== $this->idPrefix) {
                $q->orWhere('id', 'like', $this->blockPrefix . '%');
            }
        })
        ->orderBy('created_at', 'desc')
        ->get();

        $entityConfig = $this->getEntityConfig();

        return view('admin.services.pages.index', compact('servicePages', 'entityConfig'));
    }

    /**
     * Show form to create a new dynamic page
     */
    public function create()
    {
        $isTool = in_array($this->templateName, ['Tool', 'Overseas'], true);
        $page = new Page([
            'status' => 'Published',
            'template' => $this->templateName,
            'author' => 'FS Advisory Admin',
        ]);

        $isOverseas = $this->templateName === 'Overseas';

        $hero = $isTool ? [
            'title' => '',
            'subtitle' => '',
            'body' => '',
            'image' => '',
            'buttonText' => $isOverseas ? 'BOOK STRATEGY SESSION' : '',
            'buttonUrl' => $isOverseas ? '#booking-modal' : '',
            'secondaryButtonText' => $isOverseas ? 'Talk to FS Advisory' : '',
            'secondaryButtonUrl' => $isOverseas ? 'https://wa.me/971524474422' : '',
            'is_visible' => true,
        ] : [
            'title' => '',
            'subtitle' => $this->defaultHeroSubtitle,
            'body' => '',
            'image' => '/servicehero.png',
            'buttonText' => 'BOOK STRATEGY SESSION',
            'buttonUrl' => '#booking-modal',
            'secondaryButtonText' => $this->defaultSecondaryText,
            'secondaryButtonUrl' => $this->defaultSecondaryUrl,
            'is_visible' => true,
        ];

        $contentBlock = $isTool ? [
            'title' => '',
            'subtitle' => '',
            'body' => '',
            'is_visible' => true,
            'sections' => [],
        ] : [
            'title' => 'Overview & Strategic Methodology',
            'subtitle' => 'IN-DEPTH ADVISORY SCOPE',
            'body' => '',
            'is_visible' => true,
        ];

        $faq = $isTool ? [
            'heading' => '',
            'subtitle' => '',
            'is_visible' => true,
            'items' => [],
        ] : [
            'heading' => 'Frequently Asked Questions',
            'subtitle' => $this->defaultFaqSubtitle,
            'is_visible' => true,
            'items' => [
                [
                    'question' => 'What does this advisory ' . strtolower($this->entityLabel) . ' encompass?',
                    'answer' => 'Our ' . strtolower($this->entityLabel) . ' encompasses tailored strategic advisory, end-to-end documentation assistance, and direct representation with key authorities across Dubai and the UAE.',
                ],
                [
                    'question' => 'How can I schedule a consultation with an FS Advisory partner?',
                    'answer' => 'You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.',
                ],
            ],
        ];

        $entityConfig = $this->getEntityConfig();

        return view('admin.services.pages.form', compact('page', 'hero', 'contentBlock', 'faq', 'entityConfig'));
    }

    /**
     * Store new dynamic service page
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'status' => 'required|string|in:Published,Draft',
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

        // Clean & unique slug
        $baseSlug = Str::slug($validated['slug'] ?: $validated['title']);
        $slug = $baseSlug;
        $count = 1;
        while (Page::where('template', $this->templateName)->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $pageId = $this->idPrefix . $slug . '-' . time();

        // 1. Create Page
        $page = Page::create([
            'id' => $pageId,
            'page_name' => $validated['title'],
            'title' => $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'],
            'template' => $this->templateName,
            'is_fixed' => false,
            'author' => 'FS Advisory Admin',
            'last_edited' => now()->format('Y-m-d H:i:s'),
            'meta_title' => $validated['meta_title'] ?: ($validated['title'] . ' | FS Real Estate Advisory Dubai'),
            'meta_description' => $validated['meta_description'] ?: ('Explore comprehensive ' . $validated['title'] . ' solutions engineered for high-net-worth investors across Dubai and the UAE.'),
            'meta_keywords' => $validated['meta_keywords'] ?: ($validated['title'] . ', dubai real estate, luxury property advisory, fs advisory'),
            'canonical_url' => 'https://fsadvisory.ae' . $this->urlPrefix . '/' . ltrim($slug, '/'),
            'global_sections' => $request->input('global_sections', []),
        ]);

        $isTool = in_array($this->templateName, ['Tool', 'Overseas'], true);

        // 2. Handle Hero Image File Upload
        $heroImagePath = trim((string) ($validated['hero_image'] ?? ($isTool ? '' : '/servicehero.png')));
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
            'subtitle' => $validated['hero_subtitle'] ?? ($isTool ? '' : $this->defaultHeroSubtitle),
            'body' => $validated['hero_body'] ?: '',
            'image' => $heroImagePath,
            'images' => $heroImagePath !== '' ? [
                ['url' => $heroImagePath, 'alt' => $validated['title']],
            ] : [],
            'buttonText' => $validated['hero_button_text'] ?? ($isTool ? '' : 'BOOK STRATEGY SESSION'),
            'buttonUrl' => $validated['hero_button_url'] ?? ($isTool ? '' : '#booking-modal'),
            'secondaryButtonText' => $validated['hero_secondary_button_text'] ?? ($isTool ? '' : $this->defaultSecondaryText),
            'secondaryButtonUrl' => $validated['hero_secondary_button_url'] ?? ($isTool ? '' : $this->defaultSecondaryUrl),
        ];

        PageBlock::create([
            'id' => $this->blockPrefix . $slug . '-hero',
            'page_id' => $page->id,
            'type' => 'ServiceHeroSection',
            'section_key' => 'serv-hero',
            'is_visible' => $request->boolean('hero_is_visible', true),
            'order' => 1,
            'content' => $heroContent,
        ]);

        // 4. Create Content Block (Summernote Rich HTML + Structured Service Sections)
        $contentBlockData = [
            'heading' => $validated['content_title'] ?? ($isTool ? '' : 'Overview & Strategic Methodology'),
            'title' => $validated['content_title'] ?? ($isTool ? '' : 'Overview & Strategic Methodology'),
            'subtitle' => $validated['content_subtitle'] ?? ($isTool ? '' : 'IN-DEPTH ADVISORY SCOPE'),
            'body' => $validated['content_body'] ?: '',
            'sections' => $this->extractServiceSections($request),
        ];

        PageBlock::create([
            'id' => $this->blockPrefix . $slug . '-content',
            'page_id' => $page->id,
            'type' => 'ServiceContentSection',
            'section_key' => 'serv-content',
            'is_visible' => $request->boolean('content_is_visible', true),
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
            'id' => $this->blockPrefix . $slug . '-faqs',
            'page_id' => $page->id,
            'type' => 'FaqSection',
            'section_key' => 'FaqSection',
            'is_visible' => $request->boolean('faq_is_visible', true),
            'order' => 3,
            'content' => [
                'sectionName' => 'FAQs',
                'heading' => $request->input('faq_heading') ?: 'Frequently Asked Questions',
                'subtitle' => $request->input('faq_subtitle') ?: $this->defaultFaqSubtitle,
                'items' => $faqItems,
            ],
        ]);

        $redirectParams = ['id' => $page->id];
        if ($request->filled('active_tab')) {
            $redirectParams['tab'] = $request->input('active_tab');
        }

        return redirect()->route($this->routePrefix . '.edit', $redirectParams)->with('success', "{$this->entityLabel} page '{$page->title}' created successfully.");
    }

    /**
     * Show form to edit existing dynamic service page
     */
    public function edit($id)
    {
        $page = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])->findOrFail($id);

        $heroBlock = $page->blocks->firstWhere('type', 'ServiceHeroSection') 
            ?? $page->blocks->firstWhere('section_key', 'serv-hero')
            ?? $page->blocks->first();

        $contentBlockModel = $page->blocks->firstWhere('type', 'ServiceContentSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-content')
            ?? $page->blocks->skip(1)->first();

        $hero = $heroBlock ? array_merge($heroBlock->content ?? [], ['is_visible' => $heroBlock->is_visible ?? true]) : [
            'title' => $page->title,
            'subtitle' => $this->defaultHeroSubtitle,
            'body' => '',
            'image' => '/servicehero.png',
            'buttonText' => 'BOOK STRATEGY SESSION',
            'buttonUrl' => '#booking-modal',
            'secondaryButtonText' => $this->defaultSecondaryText,
            'secondaryButtonUrl' => $this->defaultSecondaryUrl,
            'is_visible' => true,
        ];

        $contentBlock = $contentBlockModel ? array_merge($contentBlockModel->content ?? [], ['is_visible' => $contentBlockModel->is_visible ?? true]) : [
            'title' => 'Overview & Strategic Methodology',
            'subtitle' => 'IN-DEPTH ADVISORY SCOPE',
            'body' => '',
            'is_visible' => true,
        ];

        $faqBlock = $page->blocks->firstWhere('type', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-faqs');

        $faq = $faqBlock ? [
            'heading' => $faqBlock->content['heading'] ?? 'Frequently Asked Questions',
            'subtitle' => $faqBlock->content['subtitle'] ?? $this->defaultFaqSubtitle,
            'is_visible' => $faqBlock->is_visible ?? true,
            'items' => $faqBlock->content['items'] ?? [],
        ] : [
            'heading' => 'Frequently Asked Questions',
            'subtitle' => $this->defaultFaqSubtitle,
            'is_visible' => true,
            'items' => [
                [
                    'question' => 'What does this ' . $page->title . ' ' . strtolower($this->entityLabel) . ' include?',
                    'answer' => 'Our ' . strtolower($this->entityLabel) . ' encompasses tailored strategic advisory, end-to-end documentation assistance, and direct representation with key authorities across Dubai and the UAE.',
                ],
                [
                    'question' => 'How can I schedule a consultation with an FS Advisory partner?',
                    'answer' => 'You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.',
                ],
            ],
        ];

        $entityConfig = $this->getEntityConfig();

        return view('admin.services.pages.form', compact('page', 'hero', 'contentBlock', 'faq', 'entityConfig'));
    }

    /**
     * Update existing dynamic service page
     */
    public function update(Request $request, $id)
    {
        $page = Page::with('blocks')->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'status' => 'required|string|in:Published,Draft',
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

        // Clean slug
        $newSlug = Str::slug($validated['slug'] ?: $validated['title']);
        if ($newSlug !== $page->slug) {
            $baseSlug = $newSlug;
            $count = 1;
            while (Page::where('template', $this->templateName)->where('slug', $newSlug)->where('id', '!=', $page->id)->exists()) {
                $newSlug = $baseSlug . '-' . $count;
                $count++;
            }
        }

        // 1. Update Page
        $page->update([
            'page_name' => $validated['title'],
            'title' => $validated['title'],
            'slug' => $newSlug,
            'status' => $validated['status'],
            'last_edited' => now()->format('Y-m-d H:i:s'),
            'meta_title' => $validated['meta_title'] ?: ($validated['title'] . ' | FS Real Estate Advisory Dubai'),
            'meta_description' => $validated['meta_description'] ?: ('Comprehensive ' . $validated['title'] . ' solutions engineered for high-net-worth investors across Dubai and the UAE.'),
            'meta_keywords' => $validated['meta_keywords'] ?: ($validated['title'] . ', dubai real estate, luxury property advisory'),
            'canonical_url' => 'https://fsadvisory.ae' . $this->urlPrefix . '/' . ltrim($newSlug, '/'),
            'global_sections' => $request->input('global_sections', []),
        ]);

        // 2. Handle Hero Image File Upload
        $heroBlock = $page->blocks->firstWhere('type', 'ServiceHeroSection') 
            ?? $page->blocks->firstWhere('section_key', 'serv-hero');

        $heroContent = $heroBlock ? ($heroBlock->content ?? []) : [];
        $heroImagePath = array_key_exists('hero_image', $validated)
            ? trim((string) ($validated['hero_image'] ?? ''))
            : ($heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? ''));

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

        $isTool = in_array($this->templateName, ['Tool', 'Overseas'], true);
        $heroContent['heading'] = $validated['hero_title'] ?: $validated['title'];
        $heroContent['title'] = $validated['hero_title'] ?: $validated['title'];
        $heroContent['subtitle'] = $validated['hero_subtitle'] ?? ($isTool ? '' : $this->defaultHeroSubtitle);
        $rawHeroBody = (string) ($validated['hero_body'] ?? '');
        $heroTextOnly = trim(strip_tags($rawHeroBody, '<img><iframe><video><audio><svg>'));
        $heroHasMedia = (bool) preg_match('/<(img|iframe|video|audio|svg)/i', $rawHeroBody);
        $heroContent['body'] = (!$heroHasMedia && $heroTextOnly === '') ? '' : $rawHeroBody;
        $heroContent['image'] = $heroImagePath;
        $heroContent['images'] = $heroImagePath !== '' ? [
            ['url' => $heroImagePath, 'alt' => $validated['title']],
        ] : [];
        $heroContent['buttonText'] = $validated['hero_button_text'] ?? ($isTool ? '' : 'BOOK STRATEGY SESSION');
        $heroContent['buttonUrl'] = $validated['hero_button_url'] ?? ($isTool ? '' : '#booking-modal');
        $heroContent['secondaryButtonText'] = $validated['hero_secondary_button_text'] ?? ($isTool ? '' : $this->defaultSecondaryText);
        $heroContent['secondaryButtonUrl'] = $validated['hero_secondary_button_url'] ?? ($isTool ? '' : $this->defaultSecondaryUrl);

        $heroVisible = $request->boolean('hero_is_visible', true);
        if ($heroBlock) {
            $heroBlock->update([
                'content' => $heroContent,
                'is_visible' => $heroVisible,
                'order' => 1,
            ]);
        } else {
            PageBlock::create([
                'id' => $this->blockPrefix . $newSlug . '-hero',
                'page_id' => $page->id,
                'type' => 'ServiceHeroSection',
                'section_key' => 'serv-hero',
                'is_visible' => $heroVisible,
                'order' => 1,
                'content' => $heroContent,
            ]);
        }

        // 3. Update Content Block
        $contentBlockModel = $page->blocks->firstWhere('type', 'ServiceContentSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-content');

        $contentBlockData = $contentBlockModel ? ($contentBlockModel->content ?? []) : [];
        $contentBlockData['heading'] = $validated['content_title'] ?? ($isTool ? '' : 'Overview & Strategic Methodology');
        $contentBlockData['title'] = $validated['content_title'] ?? ($isTool ? '' : 'Overview & Strategic Methodology');
        $contentBlockData['subtitle'] = $validated['content_subtitle'] ?? ($isTool ? '' : 'IN-DEPTH ADVISORY SCOPE');
        $rawContentBody = (string) ($validated['content_body'] ?? '');
        $contentTextOnly = trim(strip_tags($rawContentBody, '<img><iframe><video><audio><svg>'));
        $contentHasMedia = (bool) preg_match('/<(img|iframe|video|audio|svg)/i', $rawContentBody);
        $contentBlockData['body'] = (!$contentHasMedia && $contentTextOnly === '') ? '' : $rawContentBody;
        if ($request->has('sections') && is_array($request->input('sections'))) {
            $contentBlockData['sections'] = $this->extractServiceSections($request, $contentBlockData['sections'] ?? []);
        }

        $contentVisible = $request->boolean('content_is_visible', true);
        if ($contentBlockModel) {
            $contentBlockModel->update([
                'content' => $contentBlockData,
                'is_visible' => $contentVisible,
                'order' => 2,
            ]);
        } else {
            PageBlock::create([
                'id' => $this->blockPrefix . $newSlug . '-content',
                'page_id' => $page->id,
                'type' => 'ServiceContentSection',
                'section_key' => 'serv-content',
                'is_visible' => $contentVisible,
                'order' => 2,
                'content' => $contentBlockData,
            ]);
        }

        // 4. Update or Create FAQ Block
        $faqBlock = $page->blocks->firstWhere('type', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-faqs');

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
            'subtitle' => $request->input('faq_subtitle') ?: $this->defaultFaqSubtitle,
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
                'id' => $this->blockPrefix . $newSlug . '-faqs',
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

        return redirect()->route($this->routePrefix . '.edit', $redirectParams)->with('success', "{$this->entityLabel} page '{$page->title}' updated successfully.");
    }

    /**
     * Delete dynamic page
     */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $title = $page->title;

        // Cascade delete blocks
        $page->blocks()->delete();
        $page->delete();

        return redirect()->route($this->routePrefix . '.index')->with('success', "{$this->entityLabel} page '{$title}' deleted successfully.");
    }

    /**
     * Extract structured Service Detail sections (Process, Coverage, Trust, Pillars, Banner) from request.
     */
    protected function extractServiceSections(Request $request, array $existing = []): array
    {
        $input = $request->input('sections', []);
        if (!is_array($input) || empty($input)) {
            return $existing;
        }

        $sections = $existing;

        if (isset($input['process']) && is_array($input['process'])) {
            $sections['process'] = [
                'is_visible' => filter_var($input['process']['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'eyebrow' => trim((string) ($input['process']['eyebrow'] ?? '')),
                'heading' => trim((string) ($input['process']['heading'] ?? '')),
                'subtitle' => trim((string) ($input['process']['subtitle'] ?? '')),
                'items' => array_values(array_map(function ($it, $idx) {
                    return [
                        'step' => trim((string) ($it['step'] ?? sprintf('%02d', $idx + 1))),
                        'title' => trim((string) ($it['title'] ?? '')),
                        'text' => trim((string) ($it['text'] ?? '')),
                        'featured' => $idx === 1,
                    ];
                }, $input['process']['items'] ?? [], array_keys($input['process']['items'] ?? []))),
            ];
        }

        if (isset($input['coverage']) && is_array($input['coverage'])) {
            $sections['coverage'] = [
                'is_visible' => filter_var($input['coverage']['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'eyebrow' => trim((string) ($input['coverage']['eyebrow'] ?? '')),
                'heading' => trim((string) ($input['coverage']['heading'] ?? '')),
                'subtitle' => trim((string) ($input['coverage']['subtitle'] ?? '')),
                'items' => array_values(array_map(function ($it) {
                    return [
                        'title' => trim((string) ($it['title'] ?? '')),
                        'text' => trim((string) ($it['text'] ?? '')),
                    ];
                }, $input['coverage']['items'] ?? [])),
            ];
        }

        if (isset($input['trust']) && is_array($input['trust'])) {
            $trustImg = trim((string) ($input['trust']['image'] ?? ($existing['trust']['image'] ?? '')));
            if ($request->hasFile('trust_image_file')) {
                $file = $request->file('trust_image_file');
                if ($file->isValid()) {
                    $destPath = public_path('uploads/services');
                    if (!file_exists($destPath)) {
                        mkdir($destPath, 0755, true);
                    }
                    $ext = $file->getClientOriginalExtension() ?: 'jpg';
                    $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                    $fileName = time() . '_trust_' . $cleanName . '.' . $ext;
                    $file->move($destPath, $fileName);
                    $trustImg = '/uploads/services/' . $fileName;
                }
            }

            $sections['trust'] = [
                'is_visible' => filter_var($input['trust']['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'eyebrow' => trim((string) ($input['trust']['eyebrow'] ?? '')),
                'heading' => trim((string) ($input['trust']['heading'] ?? '')),
                'body' => trim((string) ($input['trust']['body'] ?? '')),
                'buttonText' => trim((string) ($input['trust']['buttonText'] ?? 'Book Strategy Session')),
                'image' => $trustImg,
                'stats' => array_values(array_map(function ($st) {
                    return [
                        'figure' => trim((string) ($st['figure'] ?? '')),
                        'label' => trim((string) ($st['label'] ?? '')),
                    ];
                }, $input['trust']['stats'] ?? [])),
            ];
        }

        if (isset($input['pillars']) && is_array($input['pillars'])) {
            $sections['pillars'] = [
                'is_visible' => filter_var($input['pillars']['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'items' => array_values(array_map(function ($it) {
                    return [
                        'title' => trim((string) ($it['title'] ?? '')),
                        'text' => trim((string) ($it['text'] ?? '')),
                    ];
                }, $input['pillars']['items'] ?? [])),
            ];
        }

        if (isset($input['banner']) && is_array($input['banner'])) {
            $bannerImg = trim((string) ($input['banner']['image'] ?? ($existing['banner']['image'] ?? '')));
            if ($request->hasFile('banner_image_file')) {
                $file = $request->file('banner_image_file');
                if ($file->isValid()) {
                    $destPath = public_path('uploads/services');
                    if (!file_exists($destPath)) {
                        mkdir($destPath, 0755, true);
                    }
                    $ext = $file->getClientOriginalExtension() ?: 'jpg';
                    $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                    $fileName = time() . '_banner_' . $cleanName . '.' . $ext;
                    $file->move($destPath, $fileName);
                    $bannerImg = '/uploads/services/' . $fileName;
                }
            }
            $sections['banner'] = [
                'heading' => trim((string) ($input['banner']['heading'] ?? '')),
                'subtitle' => trim((string) ($input['banner']['subtitle'] ?? '')),
                'buttonText' => trim((string) ($input['banner']['buttonText'] ?? 'Book Strategy Session')),
                'image' => $bannerImg,
            ];
        }

        return $sections;
    }
}
