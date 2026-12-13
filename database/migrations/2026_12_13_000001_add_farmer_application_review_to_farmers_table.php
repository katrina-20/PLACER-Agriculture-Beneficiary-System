<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->string('rsbsa_form_path')->nullable();
            $table->string('national_id_path')->nullable();
            $table->string('barangay_certification_path')->nullable();
            $table->string('tax_declaration_path')->nullable();
            $table->decimal('registration_fee', 8, 2)->default(150);
            $table->boolean('registration_fee_paid')->default(false);
            $table->string('approval_status')->default('Approved')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('hard_copy_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn([
                'rsbsa_form_path', 'national_id_path', 'barangay_certification_path', 'tax_declaration_path',
                'registration_fee', 'registration_fee_paid', 'approval_status', 'rejection_reason', 'reviewed_at',
                'hard_copy_sent_at',
            ]);
        });
    }
};
