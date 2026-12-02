<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GlobalSection;

class GlobalSectionSeeder extends Seeder
{
    /**
     * Run database seeds for initial Global Sections.
     */
    public function run(): void
    {
        $sections = [
            [
                'name' => 'Home - Key Statistics Bar',
                'section_key' => 'home-stats',
                'category' => 'Home Page',
                'screenshot' => '/section-previews/home-stats.png',
                'blade_view' => 'partials.global_sections.home-stats',
                'description' => '4-item luxury metrics counter bar displaying Families Advised, Transaction Value, Client-First Approach, and Experience.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Home - Who We Are (3 Core Pillars)',
                'section_key' => 'home-whoweare',
                'category' => 'Home Page',
                'screenshot' => '/whoweare.png',
                'blade_view' => 'partials.global_sections.home-whoweare',
                'description' => 'Our Core Foundation section with 3 value pillars: Goal-Focused, Market Insight, and Independent Advice.',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Home - Client Reviews Carousel',
                'section_key' => 'home-reviews',
                'category' => 'Home Page',
                'screenshot' => '/servicehero.png',
                'blade_view' => 'partials.global_sections.home-reviews',
                'description' => 'Interactive 5-star verified client testimonials carousel with client avatars, ratings, and quotes.',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Home - Buyer FAQs Accordion',
                'section_key' => 'home-faqs',
                'category' => 'Home Page',
                'screenshot' => '/buyer guide.png',
                'blade_view' => 'partials.global_sections.home-faqs',
                'description' => 'Two-column interactive expandable FAQ accordion addressing payment plans, Golden Visas, off-plan laws, and DLD compliance.',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'About - 4 Core Values',
                'section_key' => 'about-values',
                'category' => 'About Page',
                'screenshot' => '/about_hero.png',
                'blade_view' => 'partials.global_sections.about-values',
                'description' => '4 luxury cards highlighting Client First, Integrity, Excellence, and Long-Term Thinking values.',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Advisory - 5-Step Process Framework',
                'section_key' => 'advisory-framework',
                'category' => 'Advisory Page',
                'screenshot' => '/advisoryhero.png',
                'blade_view' => 'partials.global_sections.advisory-framework',
                'description' => '5-step strategic acquisition process: Understand, Analyses, Curate, Advise, and Support.',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Global Strategy Consultation Banner',
                'section_key' => 'consultation-banner',
                'category' => 'Global Elements',
                'screenshot' => '/strategy_banner_bg.jpg',
                'blade_view' => 'partials.global_sections.consultation-banner',
                'description' => 'Full-width luxury consultation booking callout banner with direct modal launch trigger.',
                'order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($sections as $sec) {
            GlobalSection::updateOrCreate(
                ['section_key' => $sec['section_key']],
                $sec
            );
        }
    }
}
