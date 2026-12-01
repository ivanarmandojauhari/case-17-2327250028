<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageServicesTest extends TestCase
{
    public function test_homepage_displays_a_photo_for_each_service(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        foreach (['cuci-ac', 'isi-freon', 'bongkar-pasang', 'perbaikan'] as $service) {
            $response->assertSee(asset("images/services/{$service}.jpg"), false);
        }
    }
}
