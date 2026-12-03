<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GlobalSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminGlobalSectionController extends Controller
{
    /**
     * Display a listing of all global sections.
     */
    public function index(Request $request)
    {
        $query = GlobalSection::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $term = '%' . trim($request->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('section_key', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }

        $sections = $query->orderBy('order', 'asc')->orderBy('created_at', 'desc')->get();
        $categories = GlobalSection::distinct()->pluck('category')->filter()->values();

        return view('admin.global_sections.index', compact('sections', 'categories'));
    }

    /**
     * Show form for creating a new global section.
     */
    public function create()
    {
        $section = new GlobalSection([
            'is_active' => true,
            'category' => 'Home Page',
            'order' => 0,
        ]);
        $content = [];

        return view('admin.global_sections.form', compact('section', 'content'));
    }

    /**
     * Store a newly created global section.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section_key' => 'nullable|string|max:100|unique:global_sections,section_key',
            'category' => 'nullable|string|max:100',
            'screenshot' => 'nullable|string',
            'screenshot_file' => 'nullable|image|max:12288',
            'blade_view' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $baseKey = !empty($validated['section_key'])
            ? Str::slug($validated['section_key'])
            : Str::slug($validated['name']);

        if (empty($baseKey)) {
            $baseKey = 'section-' . time();
        }

        $key = $baseKey;
        $counter = 1;
        while (GlobalSection::where('section_key', $key)->exists()) {
            $key = $baseKey . '-' . $counter++;
        }

        // Handle Screenshot File Upload
        $screenshotPath = $validated['screenshot'] ?? null;
        if ($request->hasFile('screenshot_file')) {
            $file = $request->file('screenshot_file');
            if ($file->isValid()) {
                $destPath = public_path('uploads/global-sections');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0755, true);
                }
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                $fileName = time() . '_' . $cleanName . '.' . $ext;
                $file->move($destPath, $fileName);
                $screenshotPath = '/uploads/global-sections/' . $fileName;
            }
        }

        // Auto-resolve Blade View based on section name/key if not explicitly passed
        $bladeView = !empty($validated['blade_view']) 
            ? $validated['blade_view'] 
            : $this->resolveBladeView($validated['name'], $key);

        // Process Content & Dynamic Repeater
        $defaultContent = GlobalSection::defaultContentFor($key);
        $content = $this->processContentFromRequest($request, $defaultContent);

        $section = GlobalSection::create([
            'name' => $validated['name'],
            'section_key' => $key,
            'category' => !empty($validated['category']) ? $validated['category'] : 'General',
            'screenshot' => $screenshotPath,
            'blade_view' => $bladeView,
            'description' => $validated['description'] ?? '',
            'content' => $content,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.global-sections.index')
            ->with('success', "Global Section '{$section->name}' created successfully.");
    }

    /**
     * Show form for editing an existing global section in modal/drawer.
     */
    public function modalForm($id)
    {
        $section = GlobalSection::where('id', $id)->orWhere('section_key', $id)->firstOrFail();
        $content = $section->effective_content;

        return view('admin.global_sections.modal_form', compact('section', 'content'));
    }

    /**
     * Show form for editing an existing global section.
     */
    public function edit($id)
    {
        $section = GlobalSection::where('id', $id)->orWhere('section_key', $id)->firstOrFail();
        $content = $section->effective_content;

        return view('admin.global_sections.form', compact('section', 'content'));
    }

    /**
     * Update existing global section.
     */
    public function update(Request $request, $id)
    {
        $section = GlobalSection::where('id', $id)->orWhere('section_key', $id)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section_key' => 'nullable|string|max:100|unique:global_sections,section_key,' . $section->id,
            'category' => 'nullable|string|max:100',
            'screenshot' => 'nullable|string',
            'screenshot_file' => 'nullable|image|max:12288',
            'blade_view' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $baseKey = !empty($validated['section_key'])
            ? Str::slug($validated['section_key'])
            : ($section->section_key ?: Str::slug($validated['name']));

        if (empty($baseKey)) {
            $baseKey = 'section-' . $section->id;
        }

        $key = $baseKey;
        $counter = 1;
        while (GlobalSection::where('section_key', $key)->where('id', '!=', $section->id)->exists()) {
            $key = $baseKey . '-' . $counter++;
        }

        // Handle Screenshot File Upload
        $screenshotPath = ($validated['screenshot'] ?? null) ?: $section->screenshot;
        if ($request->hasFile('screenshot_file')) {
            $file = $request->file('screenshot_file');
            if ($file->isValid()) {
                $destPath = public_path('uploads/global-sections');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0755, true);
                }
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                $fileName = time() . '_' . $cleanName . '.' . $ext;
                $file->move($destPath, $fileName);
                $screenshotPath = '/uploads/global-sections/' . $fileName;
            }
        }

        $bladeView = !empty($validated['blade_view'])
            ? $validated['blade_view']
            : ($section->blade_view ?: $this->resolveBladeView($validated['name'], $key));

        // Process Content & Dynamic Repeater
        $existingContent = $section->effective_content;
        $content = $this->processContentFromRequest($request, $existingContent);

        $section->name = $validated['name'];
        $section->section_key = $key;
        $section->category = !empty($validated['category']) ? $validated['category'] : ($section->category ?: 'General');
        $section->screenshot = $screenshotPath;
        $section->blade_view = $bladeView;
        $section->description = $validated['description'] ?? ($section->description ?? '');
        $section->content = $content;
        $section->order = (int) ($validated['order'] ?? ($section->order ?? 0));
        $section->is_active = $request->boolean('is_active', true);
        $section->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Global Section '{$section->name}' updated successfully.",
                'section' => [
                    'id' => $section->id,
                    'name' => $section->name,
                    'section_key' => $section->section_key,
                    'category' => $section->category,
                    'screenshot' => $section->screenshot_url,
                ]
            ]);
        }

        return redirect()->route('admin.global-sections.index')
            ->with('success', "Global Section '{$section->name}' updated successfully.");
    }

    /**
     * Process content attributes and dynamic repeater items from request.
     */
    protected function processContentFromRequest(Request $request, array $existingContent = []): array
    {
        $content = $existingContent;

        if ($request->has('heading')) {
            $content['heading'] = trim((string) $request->input('heading'));
            $content['title'] = $content['heading'];
        }
        if ($request->has('subtitle')) {
            $content['subtitle'] = trim((string) $request->input('subtitle'));
        }
        if ($request->has('body')) {
            $rawBody = (string) $request->input('body');
            $textOnly = trim(strip_tags($rawBody, '<img><iframe><video><audio><svg>'));
            $hasMedia = (bool) preg_match('/<(img|iframe|video|audio|svg)/i', $rawBody);
            $content['body'] = (!$hasMedia && $textOnly === '') ? '' : $rawBody;
        }
        if ($request->has('buttonText')) {
            $content['buttonText'] = trim((string) $request->input('buttonText'));
        }
        if ($request->has('buttonUrl')) {
            $content['buttonUrl'] = trim((string) $request->input('buttonUrl'));
        }
        if ($request->has('secondaryButtonText')) {
            $content['secondaryButtonText'] = trim((string) $request->input('secondaryButtonText'));
        }
        if ($request->has('secondaryButtonUrl')) {
            $content['secondaryButtonUrl'] = trim((string) $request->input('secondaryButtonUrl'));
        }

        // Section Showcase Image Upload / URL
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            if ($file->isValid()) {
                $destPath = public_path('uploads/global-sections');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0755, true);
                }
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                $fileName = time() . '_img_' . $cleanName . '.' . $ext;
                $file->move($destPath, $fileName);
                $content['image'] = '/uploads/global-sections/' . $fileName;
            }
        } elseif ($request->filled('image')) {
            $content['image'] = trim((string) $request->input('image'));
        }

        // Dynamic Filters (for Luxury Properties)
        if ($request->has('filters') && is_array($request->input('filters'))) {
            $content['filters'] = array_values(array_filter(array_map(function ($f) {
                return trim(strip_tags((string) $f));
            }, $request->input('filters')), function ($f) {
                return $f !== '';
            }));
        }

        // Dynamic Items / Cards / Repeater
        if ($request->has('items') && is_array($request->input('items'))) {
            $savedItems = [];
            $existingItems = $content['items'] ?? [];

            foreach ($request->input('items') as $idx => $it) {
                $existingIt = $existingItems[$idx] ?? [];
                $title = trim((string) ($it['title'] ?? $it['figure'] ?? $it['label'] ?? ''));
                $subtitle = trim((string) ($it['subtitle'] ?? $it['badge'] ?? ''));
                $badge = trim((string) ($it['badge'] ?? $subtitle));
                $text = trim((string) ($it['text'] ?? $it['description'] ?? $it['value'] ?? $it['answer'] ?? ''));
                $link = trim((string) ($it['link'] ?? $it['url'] ?? ''));
                $score = trim((string) ($it['score'] ?? ''));
                $location = trim((string) ($it['location'] ?? ''));
                $beds = trim((string) ($it['beds'] ?? ''));
                $baths = trim((string) ($it['baths'] ?? ''));
                $area = trim((string) ($it['area'] ?? ''));
                $price = trim((string) ($it['price'] ?? ''));

                $itemImg = trim((string) ($it['image'] ?? $it['icon'] ?? ($existingIt['image'] ?? $existingIt['icon'] ?? '')));
                if ($request->hasFile("items.{$idx}.image_file")) {
                    $f = $request->file("items.{$idx}.image_file");
                    if ($f->isValid()) {
                        $destPath = public_path('uploads/global-sections');
                        if (!file_exists($destPath)) {
                            mkdir($destPath, 0755, true);
                        }
                        $ext = $f->getClientOriginalExtension() ?: 'png';
                        $cleanName = Str::slug(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME));
                        $fileName = time() . '_item_' . $idx . '_' . $cleanName . '.' . $ext;
                        $f->move($destPath, $fileName);
                        $itemImg = '/uploads/global-sections/' . $fileName;
                    }
                }

                if ($title !== '' || $text !== '' || $subtitle !== '' || $itemImg !== '' || $link !== '') {
                    $savedItems[] = [
                        'title' => $title,
                        'figure' => $title,
                        'label' => $title,
                        'subtitle' => $subtitle,
                        'badge' => $badge,
                        'text' => $text,
                        'description' => $text,
                        'value' => $text,
                        'answer' => $text,
                        'score' => $score,
                        'location' => $location,
                        'beds' => $beds,
                        'baths' => $baths,
                        'area' => $area,
                        'price' => $price,
                        'image' => $itemImg,
                        'icon' => $itemImg,
                        'link' => $link,
                        'url' => $link,
                    ];
                }
            }
            $content['items'] = $savedItems;
        }

        return $content;
    }

    /**
     * Helper to auto-resolve matching Blade View from section name or key.
     */
    private function resolveBladeView(string $name, ?string $key = null): string
    {
        $search = strtolower($name . ' ' . ($key ?? ''));
        if (str_contains($search, 'about') && str_contains($search, 'hero')) {
            return 'partials.global_sections.about-hero';
        } elseif (str_contains($search, 'advisory') && str_contains($search, 'hero')) {
            return 'partials.global_sections.advisory-hero';
        } elseif (str_contains($search, 'service') && str_contains($search, 'hero')) {
            return 'partials.global_sections.services-hero';
        } elseif (str_contains($search, 'opportunit') && str_contains($search, 'hero')) {
            return 'partials.global_sections.opportunities-hero';
        } elseif (str_contains($search, 'insight') && str_contains($search, 'hero')) {
            return 'partials.global_sections.insights-hero';
        } elseif (str_contains($search, 'hero')) {
            return 'partials.global_sections.home-hero';
        } elseif (str_contains($search, 'counter') || str_contains($search, 'stat') || str_contains($search, 'figure') || str_contains($search, 'track')) {
            return 'partials.global_sections.home-stats';
        } elseif (str_contains($search, 'who') || str_contains($search, 'pillar')) {
            return 'partials.global_sections.home-whoweare';
        } elseif (str_contains($search, 'review') || str_contains($search, 'testimonial')) {
            return 'partials.global_sections.home-reviews';
        } elseif (str_contains($search, 'faq') || str_contains($search, 'question')) {
            return 'partials.global_sections.home-faqs';
        } elseif (str_contains($search, 'consultation') || str_contains($search, 'strategy') || str_contains($search, 'banner') || str_contains($search, 'session')) {
            return 'partials.global_sections.consultation-banner';
        } elseif (str_contains($search, 'advisory') || str_contains($search, 'framework') || str_contains($search, 'process')) {
            return 'partials.global_sections.advisory-framework';
        } elseif (str_contains($search, 'who we work') || str_contains($search, 'clients') || str_contains($search, 'family') || str_contains($search, 'investor')) {
            return 'partials.global_sections.advisory-whoweworkwith';
        } elseif (str_contains($search, 'discipline') || str_contains($search, 'six') || str_contains($search, 'our service')) {
            return 'partials.global_sections.services-disciplines';
        } elseif (str_contains($search, 'value') || str_contains($search, 'principle')) {
            return 'partials.global_sections.about-values';
        } elseif (str_contains($search, 'market') || str_contains($search, 'city') || str_contains($search, 'location')) {
            return 'partials.global_sections.about-markets';
        } elseif (str_contains($search, 'category') || str_contains($search, 'categories') || str_contains($search, 'explore') || str_contains($search, 'family living') || str_contains($search, 'portfolio')) {
            return 'partials.global_sections.opportunities-categories';
        } elseif (str_contains($search, 'platform') || str_contains($search, 'laptop')) {
            return 'partials.global_sections.opportunities-platform';
        } elseif (str_contains($search, 'feature') || str_contains($search, 'expert analysis') || str_contains($search, 'transparent')) {
            return 'partials.global_sections.opportunities-features';
        } elseif (str_contains($search, 'offplan') || str_contains($search, 'off-plan')) {
            return 'partials.global_sections.home-offplan';
        } elseif (str_contains($search, 'buy-rent') || str_contains($search, 'buy & rent')) {
            return 'partials.global_sections.buy-rent-showcase';
        } elseif (str_contains($search, 'luxury-propert') || str_contains($search, 'luxury propert')) {
            return 'partials.global_sections.luxury-properties';
        } elseif (str_contains($search, 'prompt-consultation') || str_contains($search, 'prompt consultation')) {
            return 'partials.global_sections.prompt-consultation';
        } elseif (str_contains($search, 'blog') || str_contains($search, 'news')) {
            return 'partials.global_sections.blog-news';
        } elseif (str_contains($search, 'article') || str_contains($search, 'report') || str_contains($search, 'outlook') || str_contains($search, 'research') || str_contains($search, 'insight')) {
            return 'partials.global_sections.insights-cards';
        } elseif (str_contains($search, 'featured') || str_contains($search, 'curated') || str_contains($search, 'opportunit') || str_contains($search, 'property') || str_contains($search, 'project')) {
            return 'partials.global_sections.home-opportunities';
        }

        return 'partials.global_sections.' . ($key ?: Str::slug($name));
    }

    /**
     * Delete a global section.
     */
    public function destroy($id)
    {
        $section = GlobalSection::findOrFail($id);
        $name = $section->name;

        // Delete local screenshot if stored in uploads/global-sections/
        if (!empty($section->screenshot) && str_starts_with($section->screenshot, '/uploads/global-sections/')) {
            $localFile = public_path(ltrim($section->screenshot, '/'));
            if (file_exists($localFile)) {
                @unlink($localFile);
            }
        }

        $section->delete();

        return redirect()->route('admin.global-sections.index')
            ->with('success', "Global Section '{$name}' removed successfully.");
    }
}
