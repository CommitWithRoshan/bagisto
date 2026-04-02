<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Webkul\Category\Models\Category;
use Webkul\Category\Models\CategoryTranslation;
use Webkul\Core\Models\Channel;
use Webkul\Product\Models\Product;

uses(RefreshDatabase::class);

it('returns a successful response for the spotify interface', function () {
    // Create a channel as it is required by many parts of Bagisto
    $channel = Channel::factory()->create([
        'code' => 'default',
        'hostname' => 'localhost',
    ]);

    $this->get(route('shop.spotify.index'))
        ->assertStatus(200);
});
