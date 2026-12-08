<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invitation_rsvps', function (Blueprint $table) {
            $table->string('plus_one_name', 120)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('invitation_rsvps', function (Blueprint $table) {
            $table->dropColumn('plus_one_name');
        });
    }
};
