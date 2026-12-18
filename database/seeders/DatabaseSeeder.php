<?php

namespace Database\Seeders;

use App\Models\AssistanceRequest;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\CustomerCar;
use App\Models\Part;
use App\Models\PartOrder;
use App\Models\PartSupplier;
use App\Models\Provider;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    private const PASS = 'Anqezny@2026';

    public function run(): void
    {
        DB::table('projects')->updateOrInsert(['id' => 1], [
            'code' => 'anqezny', 'name_ar' => 'أنقذني', 'status' => 'active', 'created_at' => now(),
        ]);

        $roles = [
            ['role_code' => 'customer', 'role_name_ar' => 'عميل'],
            ['role_code' => 'provider', 'role_name_ar' => 'مقدم خدمة'],
            ['role_code' => 'admin', 'role_name_ar' => 'إدارة'],
        ];
        foreach ($roles as $role) {
            Role::updateOrCreate(['project_id' => 1, 'role_code' => $role['role_code']], $role + ['project_id' => 1]);
        }

        $admin = $this->user('إسماعيل محمد', 'admin@anqezny.local', '01000000001', 'active', 'admin');
        $customer = $this->user('أحمد محمد', 'ahmed@anqezny.local', '01012345678', 'active', 'customer');
        $customer2 = $this->user('منى عبد الله', 'mona@anqezny.local', '01123456789', 'active', 'customer');

        CustomerCar::updateOrCreate(
            ['customer_id' => $customer->id, 'label' => 'شيفروليه أوبترا 2019'],
            ['make' => 'شيفروليه', 'model' => 'أوبترا', 'year' => 2019]
        );
        CustomerCar::updateOrCreate(
            ['customer_id' => $customer->id, 'label' => 'نيسان صني 2021'],
            ['make' => 'نيسان', 'model' => 'صني', 'year' => 2021]
        );

        // إحداثيات الأماكن مأخوذة من خرائط OpenStreetMap المفتوحة على مستوى الحي أو الشارع
        // المذكور في عنوان كل مركز (Nominatim / Overpass، ديسمبر ٢٠٢٦)، لأن هذه مراكز تجريبية
        // وليست عناوين ميدانية موثّقة، فدقتها «تقريبية» ومعلَنة كذلك في الواجهة.
        $garages = [
            ['مركز أوتو كير', 'service_center', 'المنصورة', 'شارع الجيش', '01012345678', [
                ['ميكانيكا', 250], ['كهرباء', 300], ['زيوت وفلاتر', 220],
            ], [31.0371271, 31.3942917]],
            ['مركز المهندس لصيانة السيارات', 'service_center', 'حي الجامعة', 'شارع الجمهورية', '01123456789', [
                ['ميكانيكا', 300], ['فرامل', 260],
            ], [31.0418410, 31.3543664]],
            ['تاير بلس المنصورة', 'workshop', 'المشاية', 'المشاية السفلية', '01234567890', [
                ['إطارات', 150], ['ترصيص', 120],
            ], [31.0472786, 31.3687609]],
            ['كار إلكتريك', 'workshop', 'جديلة', 'جديلة', '01512345678', [
                ['كهرباء', 200], ['بطاريات', 180],
            ], [31.0594440, 31.4086110]],
            ['مركز الصفا', 'service_center', 'توريل', 'شارع قناة السويس', '01098765432', [
                ['زيوت وفلاتر', 180], ['صيانة دورية', 240],
            ], [31.0560892, 31.4042080]],
            ['ورشة النور', 'workshop', 'سندوب', 'سندوب', '01198765432', [
                ['ميكانيكا عامة', 220], ['عفشة', 280],
            ], [31.0228593, 31.3834904]],
        ];

        $providerModels = [];
        foreach ($garages as $i => [$name, $type, $area, $address, $phone, $services, $coords]) {
            $user = $this->user($name, 'provider'.($i + 1).'@anqezny.local', $phone, 'active', 'provider');
            $provider = Provider::updateOrCreate(['user_id' => $user->id], [
                'provider_type' => $type, 'business_name' => $name, 'governorate' => 'الدقهلية',
                'area' => $area, 'address' => $address, 'phone' => $phone, 'approval_status' => 'approved',
                'service_radius_km' => 15,
                'latitude' => $coords[0], 'longitude' => $coords[1], 'location_precision' => 'approximate',
            ]);
            $providerModels[] = $provider;
            foreach ($services as [$serviceName, $price]) {
                $provider->allServices()->updateOrCreate(
                    ['service_name' => $serviceName],
                    ['base_price' => $price, 'active' => true, 'description' => $serviceName.' داخل '.$area]
                );
            }
        }

        $rescueUser = $this->user('إنقاذ الدلتا', 'rescue@anqezny.local', '01234567891', 'active', 'provider');
        $rescueProvider = Provider::updateOrCreate(['user_id' => $rescueUser->id], [
            'provider_type' => 'rescue', 'business_name' => 'إنقاذ الدلتا لخدمات الطريق', 'governorate' => 'الدقهلية',
            'area' => 'المنصورة', 'address' => 'طريق المنصورة - طلخا', 'phone' => '01234567891',
            'approval_status' => 'approved', 'service_radius_km' => 40,
            'latitude' => 31.0654327, 'longitude' => 31.3515501, 'location_precision' => 'approximate',
        ]);

        $suppliers = [
            ['متجر قطع الغيار الحديثة', 'المنصورة', '01011112222', [31.0375660, 31.3864900], [
                ['تيل فرامل أمامي', 'هيونداي', 'هيونداي إلنترا HD', 850, 'available'],
                ['سير مجموعة', 'هيونداي', 'هيونداي إلنترا HD', 620, 'available'],
                ['فلتر هواء', 'تويوتا', 'تويوتا كورولا', 260, 'limited'],
            ]],
            ['مؤسسة الأمان لقطع الغيار', 'طلخا', '01033334444', [31.0522251, 31.3731608], [
                ['فلتر زيت', 'هيونداي', 'هيونداي إلنترا / كيا سيراتو', 180, 'available'],
                ['بطارية 70 أمبير', 'نيسان', 'نيسان صني / شيفروليه أوبترا', 2450, 'limited'],
                ['طقم دبرياج', 'فيات', 'فيات تيبو', 3900, 'on_order'],
            ]],
        ];

        $partModels = [];
        foreach ($suppliers as $i => [$business, $area, $phone, $coords, $parts]) {
            $user = $this->user($business, 'supplier'.($i + 1).'@anqezny.local', $phone, 'active', 'provider');
            Provider::updateOrCreate(['user_id' => $user->id], [
                'provider_type' => 'spare_parts', 'business_name' => $business, 'governorate' => 'الدقهلية',
                'area' => $area, 'phone' => $phone, 'approval_status' => 'approved',
                'latitude' => $coords[0], 'longitude' => $coords[1], 'location_precision' => 'approximate',
            ]);
            $supplier = PartSupplier::updateOrCreate(['user_id' => $user->id], [
                'business_name' => $business, 'governorate' => 'الدقهلية', 'area' => $area,
                'phone' => $phone, 'approval_status' => 'approved',
            ]);
            foreach ($parts as [$name, $make, $models, $price, $availability]) {
                $partModels[] = Part::updateOrCreate(
                    ['supplier_id' => $supplier->id, 'name' => $name],
                    ['car_make' => $make, 'compatible_models' => $models, 'price' => $price, 'availability' => $availability, 'active' => true]
                );
            }
        }

        $reviews = [
            [$customer, 0, 5, 'تجربة جيدة، الالتزام بالموعد كان ممتاز والسعر واضح من البداية.'],
            [$customer2, 0, 4, 'الشغل جيد لكن الانتظار كان أطول من المتوقع.'],
            [$customer, 1, 4, 'تشخيص دقيق للمشكلة وشرح واضح للتكلفة.'],
            [$customer2, 2, 5, 'سرعة في تغيير الإطار والترصيص ممتاز.'],
            [$customer, 4, 5, 'صيانة دورية سريعة وبأسعار معقولة.'],
        ];
        foreach ($reviews as [$user, $idx, $rating, $comment]) {
            Review::updateOrCreate(
                ['customer_id' => $user->id, 'provider_id' => $providerModels[$idx]->id, 'comment' => $comment],
                ['provider_name' => $providerModels[$idx]->business_name, 'rating' => $rating, 'status' => 'approved']
            );
        }
        Review::updateOrCreate(
            ['customer_id' => $customer2->id, 'provider_id' => $providerModels[3]->id, 'comment' => 'أحتاج توضيحًا عن ضمان البطارية.'],
            ['provider_name' => $providerModels[3]->business_name, 'rating' => 3, 'status' => 'pending']
        );

        $booking = Booking::updateOrCreate(['booking_number' => 'BK-'.now()->format('ymd').'-001'], [
            'customer_id' => $customer->id,
            'provider_id' => $providerModels[0]->id,
            'service_id' => $providerModels[0]->allServices()->first()->id,
            'scheduled_at' => now()->addDay()->setTime(11, 0),
            'booking_status' => 'accepted',
            'customer_notes' => 'شيفروليه أوبترا 2019 — صوت في الفرامل الأمامية',
            'total_amount' => 250,
        ]);
        Booking::updateOrCreate(['booking_number' => 'BK-'.now()->format('ymd').'-002'], [
            'customer_id' => $customer2->id,
            'provider_id' => $providerModels[2]->id,
            'service_id' => $providerModels[2]->allServices()->first()->id,
            'scheduled_at' => now()->addDays(2)->setTime(16, 30),
            'booking_status' => 'requested',
            'customer_notes' => 'نيسان صني 2020 — إطار خلفي',
            'total_amount' => 150,
        ]);

        AssistanceRequest::updateOrCreate(['request_number' => 'RS-'.now()->format('ymd').'-001'], [
            'customer_id' => $customer->id,
            'assigned_provider_id' => $rescueProvider->id,
            'vehicle_type' => 'شيفروليه أوبترا 2019',
            'issue_description' => 'بطارية — العربية مش بتدور وسمعت صوت طقطقة',
            'location_text' => 'شارع الجيش، المنصورة',
            'request_status' => 'accepted',
            'accepted_at' => now(),
        ]);

        if (! empty($partModels)) {
            PartOrder::updateOrCreate(
                ['customer_id' => $customer->id, 'part_id' => $partModels[0]->id],
                ['quantity' => 1, 'order_status' => 'confirmed']
            );
        }

        Complaint::updateOrCreate(
            ['customer_id' => $customer2->id, 'details' => 'الحجز اتأخر ساعة عن الموعد المحدد ولم يتم إبلاغي.'],
            [
                'complaint_type' => 'مشكلة في حجز صيانة',
                'provider_name' => $providerModels[2]->business_name,
                'reference' => 'BK-'.now()->format('ymd').'-002',
                'status' => 'reviewing',
                'admin_reply' => 'تم التواصل مع المركز وتأكيد الموعد الجديد، ونعتذر عن التأخير.',
            ]
        );

        $this->command?->info('Seeded: admin, 2 customers, 6 garages, 1 rescue provider, 2 suppliers, '.count($partModels).' parts.');
        $this->command?->info('Demo password for every account: '.self::PASS);
    }

    private function user(string $name, string $email, string $phone, string $status, string $roleCode): User
    {
        $user = User::updateOrCreate(['email' => $email], [
            'full_name' => $name, 'phone' => $phone, 'account_status' => $status, 'password_hash' => self::PASS,
        ]);

        $role = Role::where('project_id', 1)->where('role_code', $roleCode)->firstOrFail();
        $user->roles()->syncWithoutDetaching([$role->id]);

        DB::table('project_memberships')->updateOrInsert(
            ['project_id' => 1, 'user_id' => $user->id],
            ['membership_status' => $status === 'active' ? 'active' : 'pending', 'created_at' => now()]
        );

        return $user;
    }
}

