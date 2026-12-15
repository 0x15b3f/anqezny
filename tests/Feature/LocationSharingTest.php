<?php

namespace Tests\Feature;

use App\Models\AssistanceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationSharingTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $rescueProviderUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->customer = User::where('email', 'ahmed@anqezny.local')->firstOrFail();
        $this->rescueProviderUser = User::where('email', 'rescue@anqezny.local')->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'vehicle' => 'شيفروليه أوبترا 2019',
            'problem' => 'بطارية',
            'details' => 'العربية مش بتدور وسمعت صوت طقطقة',
            'location' => 'شارع الجيش، المنصورة',
        ], $overrides);
    }

    public function test_rescue_request_saves_the_gps_coordinates_it_receives(): void
    {
        $this->actingAs($this->customer)
            ->post(route('rescue.store'), $this->payload([
                'latitude' => '30.0444200',
                'longitude' => '31.2357120',
            ]))
            ->assertRedirect(route('my-bookings'));

        $rescue = AssistanceRequest::where('customer_id', $this->customer->id)->latest('id')->firstOrFail();

        $this->assertEqualsWithDelta(30.04442, (float) $rescue->latitude, 0.0000001);
        $this->assertEqualsWithDelta(31.235712, (float) $rescue->longitude, 0.0000001);
    }

    public function test_rescue_request_still_works_when_the_customer_does_not_share_a_location(): void
    {
        $this->actingAs($this->customer)
            ->post(route('rescue.store'), $this->payload())
            ->assertRedirect(route('my-bookings'));

        $rescue = AssistanceRequest::where('customer_id', $this->customer->id)->latest('id')->firstOrFail();

        $this->assertNull($rescue->latitude);
        $this->assertNull($rescue->longitude);
        $this->assertSame('شارع الجيش، المنصورة', $rescue->location_text);
    }

    public function test_coordinates_outside_the_valid_range_are_rejected(): void
    {
        $before = AssistanceRequest::count();

        $this->actingAs($this->customer)
            ->post(route('rescue.store'), $this->payload([
                'latitude' => '120',
                'longitude' => '31.2357',
            ]))
            ->assertSessionHasErrors('latitude');

        $this->actingAs($this->customer)
            ->post(route('rescue.store'), $this->payload([
                'latitude' => '30.0444',
                'longitude' => '240',
            ]))
            ->assertSessionHasErrors('longitude');

        $this->assertSame($before, AssistanceRequest::count(), 'طلب بإحداثيات غير صحيحة لم يكن يجب أن يُحفظ');
    }

    public function test_the_rescue_page_loads_the_openstreetmap_picker(): void
    {
        $this->actingAs($this->customer)
            ->get(route('rescue'))
            ->assertOk()
            ->assertSee('id="rescueMap"', false)
            ->assertSee('assets/vendor/leaflet/leaflet.js', false)
            ->assertSee('assets/js/map-picker.js', false)
            ->assertSee('لم يتم تحديد الموقع بعد', false);
    }

    public function test_the_provider_sees_the_map_link_for_a_request_that_carries_coordinates(): void
    {
        $this->actingAs($this->customer)->post(route('rescue.store'), $this->payload([
            'latitude' => '30.0444200',
            'longitude' => '31.2357120',
        ]));

        $this->actingAs($this->rescueProviderUser)
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertSee('map-link', false)
            ->assertSee('openstreetmap.org', false)
            ->assertSee('30.04442', false)
            ->assertSee('31.23571', false);
    }

    public function test_the_provider_sees_no_map_link_when_the_request_has_no_coordinates(): void
    {
        $this->actingAs($this->customer)->post(route('rescue.store'), $this->payload());

        $this->actingAs($this->rescueProviderUser)
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertDontSee('openstreetmap.org', false);
    }

    public function test_the_customer_sees_the_map_link_in_my_bookings(): void
    {
        $this->actingAs($this->customer)->post(route('rescue.store'), $this->payload([
            'latitude' => '30.0444200',
            'longitude' => '31.2357120',
        ]));

        $this->actingAs($this->customer)
            ->get(route('my-bookings'))
            ->assertOk()
            ->assertSee('openstreetmap.org', false);
    }

    public function test_the_admin_dashboard_shows_the_map_link(): void
    {
        $this->actingAs($this->customer)->post(route('rescue.store'), $this->payload([
            'latitude' => '30.0444200',
            'longitude' => '31.2357120',
        ]));

        $admin = User::where('email', 'admin@anqezny.local')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('openstreetmap.org', false);
    }
}
