<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invitation_rsvps', function (Blueprint $table) {
            $table->string('notification_status', 16)->nullable();
            $table->timestamp('notification_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('invitation_rsvps', function (Blueprint $table) {
            $table->dropColumn(['notification_status', 'notification_sent_at']);
        });
    }
};
