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
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('task_type')->default('solo')->after('priority'); // solo or group
            $table->json('group_members')->nullable()->after('task_type'); // array of group members
            $table->json('subtasks')->nullable()->after('group_members'); // array of subtasks
            $table->json('attachments')->nullable()->after('subtasks'); // array of file attachments
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['task_type', 'group_members', 'subtasks', 'attachments']);
        });
    }
};
