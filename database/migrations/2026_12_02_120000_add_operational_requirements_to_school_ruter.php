<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('driver_license', 60)->nullable()->after('phone');
            $table->string('school_transport_permit', 60)->nullable()->after('driver_license');
            $table->unsignedSmallInteger('vehicle_capacity')->nullable()->after('school_transport_permit');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['active', 'pending', 'rejected', 'inactive'])
                ->default('active')
                ->change();
        });

        Schema::table('school_routes', function (Blueprint $table) {
            $table->time('departure_time')->nullable()->after('itinerary');
            $table->time('arrival_time')->nullable()->after('departure_time');
        });

        Schema::create('deletion_records', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 40);
            $table->unsignedBigInteger('entity_id');
            $table->text('reason');
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deletion_records');
        Schema::table('school_routes', function (Blueprint $table) {
            $table->dropColumn(['departure_time', 'arrival_time']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['driver_license', 'school_transport_permit', 'vehicle_capacity']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['active', 'pending', 'rejected'])
                ->default('active')
                ->change();
        });
    }
};
