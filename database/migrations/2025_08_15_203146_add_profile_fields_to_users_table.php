<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('nickname')->nullable()->after('last_name');
            $table->string('phone')->nullable()->after('email');
            $table->date('date_of_birth')->nullable()->after('phone');
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable()->after('date_of_birth');
            $table->string('job_title')->nullable()->after('gender');
            $table->string('company')->nullable()->after('job_title');
            $table->text('bio')->nullable()->after('company');
            $table->string('location')->nullable()->after('bio');
            $table->string('website')->nullable()->after('location');
            $table->string('timezone')->default('UTC')->after('website');
            $table->json('social_links')->nullable()->after('timezone');
            $table->string('profile_picture')->nullable()->after('social_links');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name', 
                'nickname',
                'phone',
                'date_of_birth',
                'gender',
                'job_title',
                'company',
                'bio',
                'location',
                'website',
                'timezone',
                'social_links',
                'profile_picture'
            ]);
        });
    }
};
