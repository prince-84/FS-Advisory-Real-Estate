<?php

use App\Http\Controllers\Web\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Public SEO-Friendly Frontend & Direct Dynamic Pages)
|--------------------------------------------------------------------------
*/

// Dynamic Search Engine Indexing & Multi-Sitemap Architecture
Route::get('/robots.txt', [FrontendController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [FrontendController::class, 'sitemap'])->name('sitemap');
Route::get('/sitemap/page-sitemap.xml', [FrontendController::class, 'pageSitemap'])->name('sitemap.pages');
Route::get('/sitemap/service-sitemap.xml', [FrontendController::class, 'serviceSitemap'])->name('sitemap.services');
Route::get('/sitemap/tools-sitemap.xml', [FrontendController::class, 'toolSitemap'])->name('sitemap.tools');
Route::get('/sitemap/overseas-sitemap.xml', [FrontendController::class, 'overseasSitemap'])->name('sitemap.overseas');
Route::get('/sitemap/insight-sitemap.xml', [FrontendController::class, 'insightSitemap'])->name('sitemap.insights');
Route::get('/sitemap/insights-sitemap.xml', [FrontendController::class, 'insightSitemap'])->name('sitemap.insights.plural');
Route::get('/sitemap/blog-sitemap.xml', [FrontendController::class, 'insightSitemap'])->name('sitemap.blogs');
Route::get('/sitemap/dynamic-sitemap.xml', [FrontendController::class, 'dynamicSitemap'])->name('sitemap.dynamic');
Route::get('/sitemap/legal-sitemap.xml', [FrontendController::class, 'legalSitemap'])->name('sitemap.legal');
Route::get('/sitemap/{section}.xml', [FrontendController::class, 'subSitemap'])->name('sitemap.sub');

// Core Fixed Website Pages
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/advisory', [FrontendController::class, 'advisory'])->name('advisory');
Route::get('/opportunities', [FrontendController::class, 'opportunities'])->name('opportunities');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/services/{slug}', [FrontendController::class, 'serviceDetail'])->name('services.show');
Route::get('/tools', [FrontendController::class, 'tools'])->name('tools');
Route::get('/tools/{slug}', [FrontendController::class, 'toolDetail'])->name('tools.show');
Route::get('/overseas', [FrontendController::class, 'overseas'])->name('overseas');
Route::get('/overseas/{slug}', [FrontendController::class, 'overseasDetail'])->name('overseas.show');
Route::get('/insights', [FrontendController::class, 'insights'])->name('insights');
Route::get('/insights/{slug}', [FrontendController::class, 'insightDetail'])->name('insights.show');
Route::get('/market-insights', function () {
    return redirect('/insights', 301);
})->name('market-insights');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

// Client Onboarding & KYC
Route::get('/kyc', [FrontendController::class, 'kyc'])->name('kyc');
Route::get('/kyc-form', [FrontendController::class, 'kycForm'])->name('kyc-form');
Route::get('/thank-you', [FrontendController::class, 'thankYou'])->name('thank-you');

// Redirect legacy .html URLs to clean canonical routes (301 Permanent Redirect)
Route::redirect('/index.html', '/', 301);
foreach ([
    '/about.html' => '/about',
    '/services.html' => '/services',
    '/contact.html' => '/contact',
    '/privacy.html' => '/privacy-policy',
    '/kyc-know-your-customer-form.html' => '/kyc',
    '/terms.html' => '/terms-conditions',
    '/cookie-policy.html' => '/cookie-policy',
] as $legacyHtml => $cleanTarget) {
    Route::redirect($legacyHtml, $cleanTarget, 301);
}

// Consultation Booking Submissions (Unified handler with DB save + n8n CRM Webhook)
Route::post('/consultation-booking', [\App\Http\Controllers\Api\Public\PublicConsultationController::class, 'store'])->name('consultation.store');
Route::post('/api/v1/public/consultations', [\App\Http\Controllers\Api\Public\PublicConsultationController::class, 'store'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Admin Panel Web Routes (Blade CMS Dashboard)
use App\Http\Controllers\Web\AdminDashboardController;

// Authentication Fallback Route for Laravel default auth middleware
Route::get('/login', [AdminDashboardController::class, 'showLogin'])->name('login');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminDashboardController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminDashboardController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminDashboardController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'dashboard']);
        Route::get('/pages', [AdminDashboardController::class, 'pages'])->name('admin.pages.index');
        Route::get('/footer', [AdminDashboardController::class, 'footer'])->name('admin.footer.index');
        Route::post('/footer', [AdminDashboardController::class, 'updateFooter'])->name('admin.footer.update');
        Route::get('/pages/create', [AdminDashboardController::class, 'createPage'])->name('admin.pages.create');
        Route::post('/pages', [AdminDashboardController::class, 'storePage'])->name('admin.pages.store');
        Route::get('/pages/{id}/edit', [AdminDashboardController::class, 'editPage'])->name('admin.pages.edit');
        Route::post('/pages/{id}', [AdminDashboardController::class, 'updatePage'])->name('admin.pages.update');
        Route::post('/pages/{id}/delete', [AdminDashboardController::class, 'destroyPage'])->name('admin.pages.destroy');
        Route::get('/services', [AdminDashboardController::class, 'services'])->name('admin.services.index');
        Route::post('/services', [AdminDashboardController::class, 'updateServices'])->name('admin.services.update');

        // Services Dynamic Detail Pages CRUD
        Route::get('/services/pages', [\App\Http\Controllers\Web\AdminServicePageController::class, 'index'])->name('admin.services.pages.index');
        Route::get('/services/pages/create', [\App\Http\Controllers\Web\AdminServicePageController::class, 'create'])->name('admin.services.pages.create');
        Route::post('/services/pages', [\App\Http\Controllers\Web\AdminServicePageController::class, 'store'])->name('admin.services.pages.store');
        Route::get('/services/pages/{id}/edit', [\App\Http\Controllers\Web\AdminServicePageController::class, 'edit'])->name('admin.services.pages.edit');
        Route::post('/services/pages/{id}', [\App\Http\Controllers\Web\AdminServicePageController::class, 'update'])->name('admin.services.pages.update');
        Route::post('/services/pages/{id}/delete', [\App\Http\Controllers\Web\AdminServicePageController::class, 'destroy'])->name('admin.services.pages.destroy');

        // Tools Dynamic Detail Pages CRUD
        Route::get('/tools/pages', [\App\Http\Controllers\Web\AdminToolPageController::class, 'index'])->name('admin.tools.pages.index');
        Route::get('/tools/pages/create', [\App\Http\Controllers\Web\AdminToolPageController::class, 'create'])->name('admin.tools.pages.create');
        Route::post('/tools/pages', [\App\Http\Controllers\Web\AdminToolPageController::class, 'store'])->name('admin.tools.pages.store');
        Route::get('/tools/pages/{id}/edit', [\App\Http\Controllers\Web\AdminToolPageController::class, 'edit'])->name('admin.tools.pages.edit');
        Route::post('/tools/pages/{id}', [\App\Http\Controllers\Web\AdminToolPageController::class, 'update'])->name('admin.tools.pages.update');
        Route::post('/tools/pages/{id}/delete', [\App\Http\Controllers\Web\AdminToolPageController::class, 'destroy'])->name('admin.tools.pages.destroy');

        // Overseas Dynamic Detail Pages CRUD
        Route::get('/overseas/pages', [\App\Http\Controllers\Web\AdminOverseasPageController::class, 'index'])->name('admin.overseas.pages.index');
        Route::get('/overseas/pages/create', [\App\Http\Controllers\Web\AdminOverseasPageController::class, 'create'])->name('admin.overseas.pages.create');
        Route::post('/overseas/pages', [\App\Http\Controllers\Web\AdminOverseasPageController::class, 'store'])->name('admin.overseas.pages.store');
        Route::get('/overseas/pages/{id}/edit', [\App\Http\Controllers\Web\AdminOverseasPageController::class, 'edit'])->name('admin.overseas.pages.edit');
        Route::post('/overseas/pages/{id}', [\App\Http\Controllers\Web\AdminOverseasPageController::class, 'update'])->name('admin.overseas.pages.update');
        Route::post('/overseas/pages/{id}/delete', [\App\Http\Controllers\Web\AdminOverseasPageController::class, 'destroy'])->name('admin.overseas.pages.destroy');

        // Insights Dynamic Detail Pages CRUD
        Route::get('/insights/pages', [\App\Http\Controllers\Web\AdminInsightPageController::class, 'index'])->name('admin.insights.pages.index');
        Route::get('/insights/pages/create', [\App\Http\Controllers\Web\AdminInsightPageController::class, 'create'])->name('admin.insights.pages.create');
        Route::post('/insights/pages', [\App\Http\Controllers\Web\AdminInsightPageController::class, 'store'])->name('admin.insights.pages.store');
        Route::get('/insights/pages/{id}/edit', [\App\Http\Controllers\Web\AdminInsightPageController::class, 'edit'])->name('admin.insights.pages.edit');
        Route::post('/insights/pages/{id}', [\App\Http\Controllers\Web\AdminInsightPageController::class, 'update'])->name('admin.insights.pages.update');
        Route::post('/insights/pages/{id}/delete', [\App\Http\Controllers\Web\AdminInsightPageController::class, 'destroy'])->name('admin.insights.pages.destroy');

        Route::get('/insights', [AdminDashboardController::class, 'insights'])->name('admin.insights.index');
        Route::post('/insights', [AdminDashboardController::class, 'updateInsights'])->name('admin.insights.update');
        Route::get('/consultations', [AdminDashboardController::class, 'consultations'])->name('admin.consultations.index');
        Route::post('/consultations/{id}', [AdminDashboardController::class, 'updateConsultation'])->name('admin.consultations.update');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('admin.settings.index');
        Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('admin.settings.update');
        Route::post('/media/upload', [AdminDashboardController::class, 'uploadMedia'])->name('admin.media.upload');

        // Reviews Management CRUD
        Route::get('/reviews', [\App\Http\Controllers\Web\AdminReviewController::class, 'index'])->name('admin.reviews.index');
        Route::get('/reviews/create', [\App\Http\Controllers\Web\AdminReviewController::class, 'create'])->name('admin.reviews.create');
        Route::post('/reviews', [\App\Http\Controllers\Web\AdminReviewController::class, 'store'])->name('admin.reviews.store');
        Route::get('/reviews/{id}/edit', [\App\Http\Controllers\Web\AdminReviewController::class, 'edit'])->name('admin.reviews.edit');
        Route::post('/reviews/{id}', [\App\Http\Controllers\Web\AdminReviewController::class, 'update'])->name('admin.reviews.update');
        Route::post('/reviews/{id}/delete', [\App\Http\Controllers\Web\AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');

        // FAQs Management CRUD
        Route::get('/faqs', [\App\Http\Controllers\Web\AdminFaqController::class, 'index'])->name('admin.faqs.index');
        Route::get('/faqs/create', [\App\Http\Controllers\Web\AdminFaqController::class, 'create'])->name('admin.faqs.create');
        Route::post('/faqs', [\App\Http\Controllers\Web\AdminFaqController::class, 'store'])->name('admin.faqs.store');
        Route::get('/faqs/{id}/edit', [\App\Http\Controllers\Web\AdminFaqController::class, 'edit'])->name('admin.faqs.edit');
        Route::post('/faqs/{id}', [\App\Http\Controllers\Web\AdminFaqController::class, 'update'])->name('admin.faqs.update');
        Route::post('/faqs/{id}/delete', [\App\Http\Controllers\Web\AdminFaqController::class, 'destroy'])->name('admin.faqs.destroy');

        // Global Sections Management CRUD
        Route::get('/global-sections', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'index'])->name('admin.global-sections.index');
        Route::get('/global-sections/create', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'create'])->name('admin.global-sections.create');
        Route::post('/global-sections', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'store'])->name('admin.global-sections.store');
        Route::get('/global-sections/{id}/modal-form', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'modalForm'])->name('admin.global-sections.modal-form');
        Route::get('/global-sections/{id}/edit', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'edit'])->name('admin.global-sections.edit');
        Route::post('/global-sections/{id}', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'update'])->name('admin.global-sections.update');
        Route::post('/global-sections/{id}/delete', [\App\Http\Controllers\Web\AdminGlobalSectionController::class, 'destroy'])->name('admin.global-sections.destroy');
    });
});

// Dynamic CMS Custom Pages (Catch-All slug at the end)
Route::get('/{slug}', [FrontendController::class, 'dynamic'])->where('slug', '[a-zA-Z0-9\-_]+')->name('page.dynamic');
