<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 32)->nullable()->unique();
            $table->boolean('is_admin')->default(false);
        });

        Schema::create('content_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section')->unique();
            $table->string('title', 140);
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('cta_label', 60)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('packaging_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description');
            $table->timestamps();
        });

        Schema::create('collection_points', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('address');
            $table->string('city', 80);
            $table->string('hours', 120);
            $table->string('notes')->nullable();
            $table->boolean('visible')->default(false);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('collection_point_packaging_type', function (Blueprint $table) {
            $table->foreignId('collection_point_id')->constrained()->cascadeOnDelete();
            $table->foreignId('packaging_type_id')->constrained()->cascadeOnDelete();
            $table->primary(['collection_point_id', 'packaging_type_id'], 'collection_packaging_pk');
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('category', 60);
            $table->text('description');
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->boolean('visible')->default(false);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('partner_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('partnership_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_type_id')->constrained();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->string('organization', 120);
            $table->string('name', 100);
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('subject', 120);
            $table->string('proposed_location')->nullable();
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->text('admin_notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('subject', 120);
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('partnership_requests');
        Schema::dropIfExists('partner_types');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('collection_point_packaging_type');
        Schema::dropIfExists('collection_points');
        Schema::dropIfExists('packaging_types');
        Schema::dropIfExists('content_sections');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'is_admin']);
        });
    }
};
