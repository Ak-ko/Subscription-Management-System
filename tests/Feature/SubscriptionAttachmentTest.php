<?php

use App\Livewire\Subscriptions\Index;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function minimalPdfContent(): string
{
    return <<<'PDF'
%PDF-1.4
1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj
2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj
3 0 obj<</Type/Page/MediaBox[0 0 200 200]/Parent 2 0 R>>endobj
xref
0 4
0000000000 65535 f
trailer<</Size 4/Root 1 0 R>>
startxref
0
%%EOF
PDF;
}

test('subscription pdf attachments are stored as pdf', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $platform = Platform::factory()->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('openCreateModal')
        ->set('subscriptionUserId', $user->id)
        ->set('platform_id', $platform->id)
        ->set('subscribed_at', now()->format('Y-m-d\TH:i'))
        ->set('paid_amount', '19.99')
        ->set('subscribe_concurrency', 'monthly')
        ->set('attachmentFile', UploadedFile::fake()->createWithContent('invoice.pdf', minimalPdfContent(), 'application/pdf'))
        ->call('save')
        ->assertHasNoErrors();

    $subscription = Subscription::query()->first();

    expect($subscription)->not->toBeNull()
        ->and($subscription->attachment)->toEndWith('.pdf');

    Storage::disk('public')->assertExists($subscription->attachment);
});

test('subscription image attachments are stored as webp', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $platform = Platform::factory()->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('openCreateModal')
        ->set('subscriptionUserId', $user->id)
        ->set('platform_id', $platform->id)
        ->set('subscribed_at', now()->format('Y-m-d\TH:i'))
        ->set('paid_amount', '19.99')
        ->set('subscribe_concurrency', 'monthly')
        ->set('attachmentFile', UploadedFile::fake()->image('invoice.jpg', 800, 600))
        ->call('save')
        ->assertHasNoErrors();

    $subscription = Subscription::query()->first();

    expect($subscription->attachment)->toEndWith('.webp');
    Storage::disk('public')->assertExists($subscription->attachment);
});
