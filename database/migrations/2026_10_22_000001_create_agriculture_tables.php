<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->string('beneficiary_code')->unique();
            $table->string('name');
            $table->string('sex')->default('Prefer not to say');
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('contact')->nullable();
            $table->unsignedSmallInteger('household_size')->default(1);
            $table->string('address')->nullable();
            $table->string('barangay')->index();
            $table->string('status')->default('Active')->index();
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('farms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->cascadeOnDelete();
            $table->string('crop_type');
            $table->decimal('area_ha', 9, 2)->default(0);
            $table->string('location')->nullable();
            $table->string('season')->default('Wet Season');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('assistance_programs', function (Blueprint $table) {
            $table->id();
            $table->string('program_name');
            $table->string('item');
            $table->date('release_date')->nullable();
            $table->decimal('quantity', 12, 2)->default(0);
            $table->string('unit')->default('packs');
            $table->string('status')->default('Scheduled')->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assistance_program_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 12, 2);
            $table->date('distribution_date');
            $table->string('status')->default('Distributed')->index();
            $table->string('received_by')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('kind')->default('info');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_notifications');
        Schema::dropIfExists('distributions');
        Schema::dropIfExists('assistance_programs');
        Schema::dropIfExists('farms');
        Schema::dropIfExists('farmers');
    }
};
