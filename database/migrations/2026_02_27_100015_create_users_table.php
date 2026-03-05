<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('user_type'); // admin, coordinator, sales_executive, etc.
            $table->foreignId('dept_id')->nullable()->constrained('department')->onDelete('set null');
            $table->foreignId('desig_id')->nullable()->constrained('designation')->onDelete('set null');
            $table->integer('active')->default(1);
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            
            // Performance indexes
            $table->index(['user_type', 'active']);
            $table->index('dept_id');
            $table->index('desig_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
