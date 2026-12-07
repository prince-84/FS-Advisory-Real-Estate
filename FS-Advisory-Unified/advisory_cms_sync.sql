-- =============================================================================
-- FS Advisory - Isolated Advisory Page CMS Sync (core-advisory ONLY)
-- Safe & non-destructive: does NOT touch any other page, blog, service, or lead.
-- =============================================================================
SET NAMES utf8mb4;

-- 1. Hide legacy Advisory blocks without deleting data
UPDATE `page_blocks` SET `is_visible` = 0 WHERE `page_id` = 'core-advisory' AND `id` IN ('advisory-framework', 'advisory-clients');

-- 2. Order Advisory FullContent (7) & FAQs (8) below the 5 new sections
UPDATE `page_blocks` SET `order` = 7 WHERE `page_id` = 'core-advisory' AND `section_key` = 'FullContentSection';
UPDATE `page_blocks` SET `order` = 8 WHERE `page_id` = 'core-advisory' AND `section_key` = 'FaqSection';

-- 3. Insert/Update the 5 dedicated Advisory CMS blocks
INSERT INTO `page_blocks` (`id`, `page_id`, `type`, `section_key`, `is_visible`, `order`, `content`, `created_at`, `updated_at`) VALUES
('advisory-process', 'core-advisory', 'SECTION', 'AdvisoryProcessSection', 1, 2, '{"subtitle":"How We Help","heading":"Our Property Advisory Process","body":"A clear, structured path from your first enquiry to keys in hand and beyond.","items":[{"badge":"01","title":"Consultation","description":"We understand your budget, purpose and preferred locations."},{"badge":"02","title":"Property Search","description":"We shortlist verified properties that match your criteria."},{"badge":"03","title":"Due Diligence","description":"We check title, developer track record and true market value."},{"badge":"04","title":"Closing & Handover","description":"We coordinate DLD transfers, contracts and ongoing support."}]}', NOW(), NOW()),
('advisory-coverage', 'core-advisory', 'SECTION', 'AdvisoryCoverageSection', 1, 3, '{"subtitle":"What We Cover","heading":"Our Property Advisory Services","body":"Independent advice at every stage of buying, owning or selling a property.","items":[{"title":"Buying Advisory","description":"Finding and securing the right property at the right price."},{"title":"Selling Advisory","description":"Positioning and pricing your property for the best outcome."},{"title":"Leasing Advisory","description":"Sourcing tenants or rental homes on fair, secure terms."},{"title":"Due Diligence","description":"Verifying title, ownership and documentation before you commit."}]}', NOW(), NOW()),
('advisory-trust', 'core-advisory', 'SECTION', 'AdvisoryTrustSection', 1, 4, '{"subtitle":"Why Property Owners Trust Us","heading":"Every recommendation is independent, never commission driven.","body":"We don’t work for a developer or a listing — we work for you. Every property we bring you has been checked against the market, not just the brochure.","buttonText":"Book Strategy Session","buttonUrl":"#booking-modal","image":"","items":[{"title":"250+","description":"Properties Advised"},{"title":"98%","description":"Client Satisfaction"},{"title":"12+","description":"Combined Experience"}]}', NOW(), NOW()),
('advisory-pillars', 'core-advisory', 'SECTION', 'AdvisoryPillarsSection', 1, 5, '{"items":[{"title":"No Sales Pressure","description":"We advise, we don’t push"},{"title":"Verified Listings Only","description":"Every property is checked"},{"title":"Ongoing Support","description":"We stay with you post-purchase"}]}', NOW(), NOW()),
('advisory-banner', 'core-advisory', 'SECTION', 'AdvisoryBannerSection', 1, 6, '{"heading":"Ready to make your next property move?","subtitle":"Book a one-on-one strategy session with our property advisory team.","buttonText":"Book Strategy Session","buttonUrl":"#booking-modal","image":""}', NOW(), NOW())
ON DUPLICATE KEY UPDATE `section_key` = VALUES(`section_key`), `is_visible` = VALUES(`is_visible`), `order` = VALUES(`order`), `updated_at` = VALUES(`updated_at`);
