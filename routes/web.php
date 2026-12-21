<?php

use App\Http\Controllers\WeddingAuthController;
use App\Http\Controllers\WeddingBuilderController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\WeddingPhotoController;
use App\Http\Controllers\WeddingAudioController;
use App\Http\Controllers\WeddingRsvpController;
use App\Http\Controllers\InvitationPremiumController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebutController;
use App\Http\Controllers\DebutRsvpController;

Route::get('/upgrade/{slug}', [InvitationPremiumController::class, 'show'])->name('premium.show');
Route::post('/webhooks/stripe/wwyt', [InvitationPremiumController::class, 'webhook'])
    ->middleware('throttle:180,1')->name('premium.webhook');
Route::middleware('auth')->group(function () {
    Route::post('/upgrade/{slug}/checkout', [InvitationPremiumController::class, 'checkout'])
        ->middleware('throttle:12,1')->name('premium.checkout');
    Route::get('/upgrade/{slug}/success', [InvitationPremiumController::class, 'success'])
        ->name('premium.success');
});
Route::get('/', [WeddingBuilderController::class, 'home'])->name('home');
Route::get('/wwyt-assets/island-bloom.webp', static function () {
    return response()->file(resource_path('images/island-bloom.webp'), [
        'Content-Type' => 'image/webp',
        'Cache-Control' => 'public, max-age=604800',
    ]);
});
// Serve the first-party audio engine through Laravel. On Hostinger, the
// Laravel project and the public_html web root can be separate directories;
// asset('js/...') may otherwise 404 even when the preview Blade is current.
Route::get('/wwyt-assets/wedding-audio.js', static function () {
    $path = base_path('public/js/wedding-audio.js');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/javascript; charset=UTF-8',
        'Cache-Control' => 'public, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->name('wedding.audio.script');
Route::get('/wedding-invitation-templates', [MarketingController::class, 'templates'])->name('marketing.templates');
Route::get('/wedding-invitation-templates/{slug}', [MarketingController::class, 'templateDetail'])
    ->where('slug', '[a-z0-9-]+')->name('marketing.templateDetail');
Route::get('/templates/{slug}/preview', [MarketingController::class, 'templatePreview'])
    ->where('slug', '[a-z0-9-]+')->name('marketing.templatePreview');
Route::get('/privacy', fn () => app(MarketingController::class)->legal('privacy'))->name('marketing.privacy');
Route::get('/terms', fn () => app(MarketingController::class)->legal('terms'))->name('marketing.terms');
Route::get('/sitemap.xml', [MarketingController::class, 'sitemap'])->name('marketing.sitemap');
Route::get('/debut-invitation-templates', [DebutController::class, 'catalog'])->name('debut.catalog');
Route::get('/templates/debut/{slug}/preview', [DebutController::class, 'preview'])->name('debut.preview');
Route::get('/i/{slug}/debut-photos/{slot}', [DebutController::class, 'photo'])->name('debut.photo');
Route::middleware('auth')->group(function () {
    Route::get('/templates/debut/{slug}', [DebutController::class, 'editor'])->name('debut.editor');
    Route::post('/templates/debut/{slug}', [DebutController::class, 'publish'])->middleware('throttle:12,1')->name('debut.publish');
    Route::get('/app/debut/{website}/edit', [DebutController::class, 'edit'])->name('debut.edit');
    Route::put('/app/debut/{website}', [DebutController::class, 'update'])->middleware('throttle:12,1')->name('debut.update');
});
Route::get('/{page}', [MarketingController::class, 'landing'])
    ->whereIn('page', array_keys(config('marketing_pages', [])))
    ->name('marketing.landing');
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->middleware('throttle:20,1')->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->middleware('throttle:20,1')->name('auth.google.callback');
Route::get('/robots.txt', [MarketingController::class, 'robots'])->name('marketing.robots');
Route::post('/templates/wedding/{slug}/photos', [WeddingPhotoController::class, 'upload'])
    ->middleware('throttle:16,1')->name('wedding.photos.upload');
Route::get('/templates/wedding/{slug}/photos/{slot}', [WeddingPhotoController::class, 'draft'])
    ->name('wedding.photos.draft');
Route::delete('/templates/wedding/{slug}/photos/{slot}', [WeddingPhotoController::class, 'removeDraft'])
    ->middleware('throttle:30,1')->name('wedding.photos.removeDraft');
Route::middleware('auth')->group(function () {
    Route::get('/app/invitations/{website}/photos', [WeddingPhotoController::class, 'manage'])
        ->name('wedding.photos.manage');
    Route::post('/app/invitations/{website}/photos', [WeddingPhotoController::class, 'replace'])
        ->middleware('throttle:16,1')->name('wedding.photos.replace');
    Route::delete('/app/invitations/{website}/photos/{slot}', [WeddingPhotoController::class, 'remove'])
        ->name('wedding.photos.remove');
});
// Two distinct premium tracks: opening sequence and post-opening ambience.
Route::middleware('auth')->group(function () {
    Route::post('/templates/wedding/{slug}/audio', [WeddingAudioController::class, 'upload'])
        ->middleware('throttle:12,1')->name('wedding.audio.upload');
    Route::get('/templates/wedding/{slug}/audio/{slot}', [WeddingAudioController::class, 'draft'])
        ->name('wedding.audio.draft');
    Route::delete('/templates/wedding/{slug}/audio/{slot}', [WeddingAudioController::class, 'remove'])
        ->middleware('throttle:24,1')->name('wedding.audio.remove');
});
Route::middleware('auth')->group(function () {
    Route::get('/app/invitations/{website}/music', [WeddingAudioController::class, 'manage'])
        ->name('wedding.audio.manage');
    Route::post('/app/invitations/{website}/music', [WeddingAudioController::class, 'update'])
        ->middleware('throttle:12,1')->name('wedding.audio.update');
    Route::get('/app/invitations/{website}/music/{slot}', [WeddingAudioController::class, 'ownerPreview'])
        ->name('wedding.audio.ownerPreview');
});
Route::get('/i/{slug}/audio/{slot}', [WeddingAudioController::class, 'publicAudio'])
    ->middleware('throttle:180,1')->name('wedding.audio.site');
Route::get('/i/{slug}/photos/{slot}', [WeddingPhotoController::class, 'publicPhoto'])
    ->name('wedding.photos.site');
Route::get('/templates/wedding/{slug}/generate-message', [WeddingBuilderController::class, 'generateMessage'])
    ->middleware('throttle:45,1')->name('wedding.messages.generate');
Route::get('/templates/wedding/{slug}', [WeddingBuilderController::class, 'editor'])->name('wedding.editor');
Route::post('/templates/wedding/{slug}/cancel', [WeddingBuilderController::class, 'cancel'])->name('wedding.cancel');
Route::post('/templates/wedding/{slug}/publish', [WeddingBuilderController::class, 'publish'])
    ->middleware('throttle:12,1')->name('wedding.publish');

Route::get('/register', [WeddingAuthController::class, 'registration'])->name('wedding.register');
Route::post('/register', [WeddingAuthController::class, 'register'])->middleware('throttle:6,1')->name('wedding.register.submit');
Route::get('/login', [WeddingAuthController::class, 'loginForm'])->name('login');
Route::post('/login', [WeddingAuthController::class, 'login'])->middleware('throttle:6,1')->name('wedding.login.submit');
Route::post('/logout', [WeddingAuthController::class, 'logout'])->middleware('auth')->name('wedding.logout');

Route::get('/invitation-slug-availability', [WeddingBuilderController::class, 'slugAvailability'])
    ->middleware('throttle:30,1')->name('wedding.slugAvailability');
Route::get('/i/{slug}/qr.svg', [WeddingBuilderController::class, 'qrCode'])
    ->middleware('throttle:90,1')->name('wedding.qr');
Route::post('/i/{slug}/debut-rsvp', [DebutRsvpController::class, 'store'])
    ->middleware('throttle:6,1')->name('debut.rsvp.store');
Route::post('/i/{slug}/rsvp', [WeddingRsvpController::class, 'store'])
    ->middleware('throttle:6,1')->name('wedding.rsvp.store');
Route::middleware('auth')->get('/app/invitations/{website}/rsvps', [WeddingRsvpController::class, 'manage'])
    ->name('wedding.rsvps.manage');
Route::middleware('auth')->get('/app/invitations/{website}/rsvps/{response}/delete', [WeddingRsvpController::class, 'confirmDelete'])
    ->whereNumber('response')->name('wedding.rsvps.confirmDelete');
Route::middleware('auth')->delete('/app/invitations/{website}/rsvps/{response}', [WeddingRsvpController::class, 'destroy'])
    ->whereNumber('response')->name('wedding.rsvps.destroy');
Route::get('/i/{slug}', [WeddingBuilderController::class, 'show'])->name('wedding.show');
