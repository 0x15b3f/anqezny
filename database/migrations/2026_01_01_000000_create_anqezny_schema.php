<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // الجداول المشتركة كما وردت في مخطط المشروع
        Schema::create('projects', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->autoIncrement();
            $table->string('code', 30)->unique();
            $table->string('name_ar', 100);
            $table->enum('status', ['active', 'deferred', 'planned'])->default('active');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 180);
            $table->string('email', 190)->unique();
            $table->string('phone', 25)->nullable()->index();
            $table->string('password_hash', 255);
            $table->enum('account_status', ['pending', 'active', 'suspended', 'rejected'])->default('pending')->index();
            $table->dateTime('email_verified_at')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->timestamps();
            $table->rememberToken();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->unsignedSmallInteger('id')->autoIncrement();
            $table->unsignedTinyInteger('project_id');
            $table->string('role_code', 40);
            $table->string('role_name_ar', 100);
            $table->unique(['project_id', 'role_code']);
            $table->foreign('project_id')->references('id')->on('projects');
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedSmallInteger('role_id');
            $table->timestamp('assigned_at')->useCurrent();
            $table->primary(['user_id', 'role_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('role_id')->references('id')->on('roles');
        });

        Schema::create('project_memberships', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('membership_status', ['pending', 'active', 'suspended', 'rejected'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['project_id', 'user_id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('approved_by')->references('id')->on('users');
        });

        Schema::create('project_user_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->json('profile_data')->nullable();
            $table->timestamps();
            $table->unique(['project_id', 'user_id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->text('body');
            $table->dateTime('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'read_at']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->string('entity_type', 80);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('action', 80);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['project_id', 'entity_type', 'entity_id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('actor_user_id')->references('id')->on('users')->setNullOnDelete();
        });

        // جداول أنقذني
        Schema::create('anqezny_providers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->enum('provider_type', ['workshop', 'service_center', 'spare_parts', 'rescue']);
            $table->string('business_name', 180);
            $table->string('governorate', 100);
            $table->string('area', 120)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('phone', 25)->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->decimal('service_radius_km', 8, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('anqezny_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('provider_id');
            $table->string('service_name', 160);
            $table->text('description')->nullable();
            $table->decimal('base_price', 12, 2)->nullable();
            $table->boolean('active')->default(true);
            $table->foreign('provider_id')->references('id')->on('anqezny_providers')->cascadeOnDelete();
        });

        Schema::create('anqezny_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('provider_id');
            $table->unsignedBigInteger('service_id')->nullable();
            $table->string('booking_number', 40)->unique();
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('booking_status', ['requested', 'accepted', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected'])->default('requested');
            $table->text('customer_notes')->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['provider_id', 'scheduled_at', 'booking_status'], 'idx_anq_booking_provider');
            $table->foreign('customer_id')->references('id')->on('users');
            $table->foreign('provider_id')->references('id')->on('anqezny_providers');
            $table->foreign('service_id')->references('id')->on('anqezny_services');
        });

        Schema::create('anqezny_assistance_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('assigned_provider_id')->nullable();
            $table->string('request_number', 40)->unique();
            $table->string('vehicle_type', 80)->nullable();
            $table->text('issue_description');
            $table->string('location_text', 255);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('request_status', ['open', 'assigned', 'accepted', 'on_the_way', 'arrived', 'in_progress', 'completed', 'cancelled'])->default('open');
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['request_status', 'created_at'], 'idx_anq_open_requests');
            $table->index(['assigned_provider_id', 'request_status'], 'idx_anq_assigned_provider');
            $table->foreign('customer_id')->references('id')->on('users');
            $table->foreign('assigned_provider_id')->references('id')->on('anqezny_providers');
        });

        // جداول مكمّلة: سيارات العملاء، الموردون وقطع الغيار، التقييمات، الشكاوى
        Schema::create('anqezny_customer_cars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('label', 120);
            $table->string('make', 60)->nullable();
            $table->string('model', 60)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('plate', 30)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('customer_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('anqezny_part_suppliers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('business_name', 180);
            $table->string('governorate', 100)->default('الدقهلية');
            $table->string('area', 120)->nullable();
            $table->string('phone', 25)->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected', 'suspended'])->default('approved');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('anqezny_parts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');
            $table->string('name', 160);
            $table->string('car_make', 60)->nullable();
            $table->string('compatible_models', 255);
            $table->decimal('price', 12, 2);
            $table->enum('availability', ['available', 'limited', 'on_order', 'out_of_stock'])->default('available');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->foreign('supplier_id')->references('id')->on('anqezny_part_suppliers')->cascadeOnDelete();
        });

        Schema::create('anqezny_part_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('part_id');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->enum('order_status', ['requested', 'confirmed', 'unavailable', 'completed', 'cancelled'])->default('requested');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('customer_id')->references('id')->on('users');
            $table->foreign('part_id')->references('id')->on('anqezny_parts');
        });

        Schema::create('anqezny_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('provider_id')->nullable();
            $table->string('provider_name', 180);
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('customer_id')->references('id')->on('users');
            $table->foreign('provider_id')->references('id')->on('anqezny_providers')->nullOnDelete();
        });

        Schema::create('anqezny_complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('complaint_type', 120);
            $table->string('provider_name', 180)->nullable();
            $table->string('reference', 60)->nullable();
            $table->text('details');
            $table->enum('status', ['new', 'reviewing', 'resolved', 'rejected'])->default('new');
            $table->text('admin_reply')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->foreign('customer_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        foreach ([
            'anqezny_complaints', 'anqezny_reviews', 'anqezny_part_orders', 'anqezny_parts',
            'anqezny_part_suppliers', 'anqezny_customer_cars', 'anqezny_assistance_requests',
            'anqezny_bookings', 'anqezny_services', 'anqezny_providers', 'audit_logs',
            'notifications', 'project_user_profiles', 'project_memberships', 'user_roles',
            'roles', 'users', 'projects',
        ] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
