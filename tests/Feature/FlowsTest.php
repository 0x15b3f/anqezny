<?php

namespace Tests\Feature;

use App\Models\AssistanceRequest;
use App\Models\Booking;
use App\Models\Part;
use App\Models\PartOrder;
use App\Models\Provider;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlowsTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->customer = User::where('email', 'ahmed@anqezny.local')->firstOrFail();
    }

    public function test_public_pages_render_with_real_data(): void
    {
        $this->get('/')->assertOk()->assertSee('أنقذني');
        $this->get('/centers')->assertOk()->assertSee('مركز أوتو كير');
        $this->get('/parts')->assertOk()->assertSee('تيل فرامل أمامي');
        $this->get('/reviews')->assertOk();
        $this->get('/assistant')->assertOk();
        $this->get('/rescue')->assertOk();
    }

    public function test_customer_can_book_a_service(): void
    {
        $provider = Provider::where('business_name', 'مركز أوتو كير')->firstOrFail();
        $service = $provider->allServices()->first();

        $this->actingAs($this->customer)
            ->post(route('centers.book.store', $provider), [
                'car' => 'شيفروليه أوبترا 2019',
                'service_id' => $service->id,
                'date' => now()->addDays(3)->toDateString(),
                'time' => '12:30',
                'notes' => 'صوت في الفرامل',
            ])->assertRedirect(route('my-bookings'));

        $booking = Booking::where('customer_id', $this->customer->id)->latest('id')->firstOrFail();
        $this->assertSame('requested', $booking->booking_status);
        $this->assertStringStartsWith('BK-', $booking->booking_number);
        $this->assertSame($provider->id, $booking->provider_id);
    }

    public function test_customer_can_inquire_about_a_part(): void
    {
        $part = Part::firstOrFail();
        $before = PartOrder::count();

        $this->actingAs($this->customer)
            ->post(route('parts.inquire', $part), ['quantity' => 2, 'notes' => 'لنيسان صني'])
            ->assertRedirect(route('my-bookings'));

        $this->assertDatabaseHas('anqezny_part_orders', [
            'customer_id' => $this->customer->id, 'part_id' => $part->id, 'quantity' => 2, 'order_status' => 'requested',
        ]);
        $this->assertSame($before + 1, PartOrder::count());
    }

    public function test_rescue_request_is_created_and_assigned_to_rescue_provider(): void
    {
        $this->actingAs($this->customer)
            ->post(route('rescue.store'), [
                'vehicle' => 'شيفروليه أوبترا 2019',
                'problem' => 'بطارية',
                'details' => 'العربية مش بتدور وسمعت صوت طقطقة',
                'location' => 'شارع الجيش، المنصورة',
            ])->assertRedirect(route('my-bookings'));

        $rescue = AssistanceRequest::where('customer_id', $this->customer->id)->latest('id')->firstOrFail();
        $this->assertNotNull($rescue->assigned_provider_id);
        $this->assertSame('rescue', $rescue->provider->provider_type);
    }

    public function test_complaint_and_review_are_saved_with_expected_status(): void
    {
        $this->actingAs($this->customer)->post(route('complaints.store'), [
            'complaint_type' => 'مشكلة في مقدم الخدمة',
            'details' => 'لم يتم الالتزام بالسعر المتفق عليه عند الحجز',
        ])->assertRedirect();

        $this->assertDatabaseHas('anqezny_complaints', ['customer_id' => $this->customer->id, 'status' => 'new']);

        $provider = Provider::where('business_name', 'مركز الصفا')->firstOrFail();
        $this->actingAs($this->customer)->post(route('reviews.store'), [
            'provider_id' => $provider->id, 'rating' => 5, 'comment' => 'خدمة سريعة وسعر واضح',
        ])->assertRedirect();

        $this->assertSame('pending', Review::latest('id')->first()->status);
    }

    public function test_provider_can_update_booking_status(): void
    {
        $providerUser = User::where('email', 'provider1@anqezny.local')->firstOrFail();
        $booking = Booking::where('provider_id', $providerUser->provider->id)->firstOrFail();

        $this->actingAs($providerUser)
            ->post(route('provider.bookings.status', $booking), ['status' => 'completed'])
            ->assertRedirect();

        $this->assertSame('completed', $booking->fresh()->booking_status);
    }

    public function test_admin_can_approve_a_pending_provider(): void
    {
        $this->post('/register', [
            'full_name' => 'محمود سيد',
            'email' => 'mahmoud@example.com',
            'phone' => '01233445566',
            'account_type' => 'center',
            'business_name' => 'مركز المحمود',
            'password' => 'Mahmoud@2026',
            'password_confirmation' => 'Mahmoud@2026',
        ]);

        $pending = Provider::where('business_name', 'مركز المحمود')->firstOrFail();
        $admin = User::where('email', 'admin@anqezny.local')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.providers.status', $pending), ['status' => 'approved'])->assertRedirect();

        $this->assertSame('approved', $pending->fresh()->approval_status);
        $this->assertSame('active', $pending->user->fresh()->account_status);
    }

    public function test_assistant_returns_guidance(): void
    {
        $this->postJson(route('assistant.ask'), ['message' => 'العربية بتسخن جامد'])
            ->assertOk()->assertJsonStructure(['answer']);
    }

    public function test_admin_export_returns_csv(): void
    {
        $admin = User::where('email', 'admin@anqezny.local')->firstOrFail();
        $response = $this->actingAs($admin)->get(route('admin.export', 'bookings'));
        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_complaint_page_requires_customer_account(): void
    {
        $providerUser = User::where('email', 'provider1@anqezny.local')->firstOrFail();
        $this->actingAs($providerUser)->get('/complaints')->assertForbidden();
    }
}
