<?php

use function Pest\Laravel\get;

it('returns a successful response for spotify interface', function () {
    get(route('shop.spotify.index'))
        ->assertOk();
});

it('should see the spotify interface elements', function () {
    $response = get(route('shop.spotify.index'));

    $response->assertOk()
        ->assertSeeText('Your Library')
        ->assertSeeText('Playlist')
        ->assertSeeText('Ecommerce')
        ->assertSeeText('Explore Premium');
});
