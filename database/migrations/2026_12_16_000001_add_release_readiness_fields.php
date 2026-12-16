<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_active')->default(true));
        Schema::table('resident_profiles', function (Blueprint $table) {
            $table->string('postal_code',4)->nullable();
            $table->string('occupation',100)->nullable();
        });
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action',80);
            $table->string('target',100);
            $table->timestamp('created_at')->index();
        });
    }
    public function down(): void {
        Schema::dropIfExists('audit_logs');
        Schema::table('resident_profiles', fn (Blueprint $table) => $table->dropColumn(['postal_code','occupation']));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_active'));
    }
};
