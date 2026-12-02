<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\GlobalSection;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ensure Opportunities Key Feature Pillars block exists as Section 4
        $oppPage = Page::where('slug', 'opportunities')->first();
        if ($oppPage) {
            // Update opp-platform so it doesn't collide with Key Pillars
            $platformBlock = PageBlock::find('opp-platform');
            if ($platformBlock) {
                $platContent = $platformBlock->content ?? [];
                $platContent['sectionName'] = '3. Platform Showcase';
                $platformBlock->content = $platContent;
                $platformBlock->order = 3;
                $platformBlock->save();
            }

            // Clean residual items from opp-hero
            $oppHero = PageBlock::find('opp-hero');
            if ($oppHero) {
                $heroContent = $oppHero->content ?? [];
                unset($heroContent['items']);
                $oppHero->content = $heroContent;
                $oppHero->save();
            }

            // Create or update opp-pillars
            $pillarsBlock = PageBlock::find('opp-pillars');
            $defaultPillarsItems = [
                [
                    'title' => 'Expert Analysis',
                    'label' => 'Expert Analysis',
                    'subtitle' => 'Data-Driven Insight',
                    'line1' => 'Data-Driven Insight',
                    'text' => 'For Every Opportunity',
                    'value' => 'For Every Opportunity',
                    'line2' => 'For Every Opportunity',
                    'icon' => '/expert_analysis.png',
                ],
                [
                    'title' => 'Transparent Process',
                    'label' => 'Transparent Process',
                    'subtitle' => 'Clear Information And',
                    'line1' => 'Clear Information And',
                    'text' => 'Complete Transparency.',
                    'value' => 'Complete Transparency.',
                    'line2' => 'Complete Transparency.',
                    'icon' => '/transparent.png',
                ],
                [
                    'title' => 'Better Decisions',
                    'label' => 'Better Decisions',
                    'subtitle' => 'Guidance That Helps You',
                    'line1' => 'Guidance That Helps You',
                    'text' => 'Invest With Confidence',
                    'value' => 'Invest With Confidence',
                    'line2' => 'Invest With Confidence',
                    'icon' => '/better_dec.png',
                ],
            ];

            if (!$pillarsBlock) {
                PageBlock::create([
                    'id' => 'opp-pillars',
                    'page_id' => $oppPage->id,
                    'type' => 'section',
                    'section_key' => 'OpportunitiesPillarsSection',
                    'is_visible' => true,
                    'order' => 4,
                    'content' => [
                        'sectionName' => '4. Key Feature Pillars',
                        'isVisible' => true,
                        'heading' => 'Key Feature Pillars',
                        'title' => 'Key Feature Pillars',
                        'subtitle' => 'OPPORTUNITIES',
                        'items' => $defaultPillarsItems,
                    ],
                ]);
            } else {
                $pContent = $pillarsBlock->content ?? [];
                if (empty($pContent['items'])) {
                    $pContent['items'] = $defaultPillarsItems;
                }
                $pContent['sectionName'] = '4. Key Feature Pillars';
                $pillarsBlock->content = $pContent;
                $pillarsBlock->order = 4;
                $pillarsBlock->save();
            }

            // Re-order fullcontent and faqs
            $fullContent = PageBlock::find('block-opportunities-fullcontent');
            if ($fullContent) {
                $fullContent->order = 5;
                $fullContent->save();
            }

            $faqs = PageBlock::find('block-opportunities-faqs');
            if ($faqs) {
                $faqs->order = 6;
                $faqs->save();
            }
        }

        // 2. Clean Advisory Section #3 (Who We Work With) residual body & subtitle
        $advisoryClients = PageBlock::find('advisory-clients');
        if ($advisoryClients) {
            $acContent = $advisoryClients->content ?? [];
            $acContent['body'] = '';
            $acContent['subtitle'] = '';
            $advisoryClients->content = $acContent;
            $advisoryClients->save();
        }

        // 3. Populate default content for global sections where content is null
        $globalSections = GlobalSection::all();
        foreach ($globalSections as $gs) {
            if (empty($gs->content)) {
                $defaults = GlobalSection::defaultContentFor($gs->section_key);
                if (!empty($defaults)) {
                    $gs->content = $defaults;
                    $gs->save();
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        PageBlock::where('id', 'opp-pillars')->delete();
    }
};

