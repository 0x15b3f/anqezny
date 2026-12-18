<?php

namespace Tests\Feature;

use App\Models\Provider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NearbyCentersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_every_seeded_place_has_a_gps_location(): void
    {
        $this->assertSame(0, Provider::whereNull('latitude')->orWhereNull('longitude')->count());

        foreach (Provider::all() as $provider) {
            $this->assertTrue($provider->hasLocation(), $provider->business_name.' بلا إحداثيات');
        }
    }

    public function test_centers_page_shows_coordinates_and_map_link(): void
    {
        $this->get('/centers')
            ->assertOk()
            ->assertSee('مركز أوتو كير')
            ->assertSee('الموقع على الخريطة')
            ->assertSee('31.03713, 31.39429');
    }

    public function test_nearest_filter_orders_results_by_distance_from_visitor(): void
    {
        // نقطة في جديلة: أقرب مركز لها «كار إلكتريك»، وأبعدها «مركز أوتو كير» في شارع الجيش.
        $body = $this->get('/centers?lat=31.0594&lng=31.4086')->assertOk()->getContent();

        $this->assertStringContainsString('يبعد', $body);
        $this->assertLessThan(strpos($body, 'مركز أوتو كير'), strpos($body, 'كار إلكتريك'));
    }

    public function test_nearest_filter_puts_places_without_coordinates_last(): void
    {
        Provider::where('business_name', 'مركز الصفا')->update(['latitude' => null, 'longitude' => null]);

        $body = $this->get('/centers?lat=31.0594&lng=31.4086')->assertOk()->getContent();

        $this->assertGreaterThan(strpos($body, 'كار إلكتريك'), strpos($body, 'مركز الصفا'));
        $this->assertStringContainsString('لم يُسجَّل موقع GPS', $body);
    }

    public function test_invalid_coordinates_fall_back_to_the_default_order(): void
    {
        $this->get('/centers?lat=abc&lng=999')
            ->assertOk()
            ->assertDontSee('يبعد')
            ->assertSee('مركز أوتو كير');
    }

    public function test_provider_page_shows_the_map_coordinates_and_directions(): void
    {
        $provider = Provider::where('business_name', 'مركز أوتو كير')->firstOrFail();

        $this->get('/centers/'.$provider->id)
            ->assertOk()
            ->assertSee('موقع المركز')
            ->assertSee('providerMap')
            ->assertSee('الاتجاهات إلى المركز')
            ->assertSee('31.03713, 31.39429')
            ->assertSee('موقع تقريبي');
    }

    public function test_services_page_renders_the_map_with_every_center(): void
    {
        $body = $this->get('/centers')->assertOk()->getContent();

        $this->assertStringContainsString('id="centersMap"', $body);
        $this->assertStringContainsString('id="nearbyList"', $body);

        preg_match('/<script type="application\/json" id="centersMapData">(.*?)<\/script>/s', $body, $m);
        $this->assertNotEmpty($m, 'بيانات نقاط الخريطة غير موجودة في الصفحة');
        $points = json_decode($m[1], true);

        $this->assertCount(6, $points);
        foreach ($points as $point) {
            $this->assertNotEmpty($point['name']);
            $this->assertNotSame(0.0, (float) $point['lat']);
            $this->assertNotSame(0.0, (float) $point['lng']);
            $this->assertStringContainsString('/centers/', $point['url']);
        }
    }

    public function test_map_is_centered_on_the_visitor_when_location_is_known(): void
    {
        $this->get('/centers?lat=31.0594&lng=31.4086')
            ->assertOk()
            ->assertSee('data-user-lat="31.0594"', false)
            ->assertSee('data-user-lng="31.4086"', false)
            ->assertSee('موقعك الحالي بالبرتقالي');
    }
}
