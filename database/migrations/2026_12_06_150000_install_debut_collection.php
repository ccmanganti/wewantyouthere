<?php

use Illuminate\Database\Migrations\Migration;
use Database\Seeders\DebutTemplateSeeder;

return new class extends Migration {
    public function up(): void
    {
        app(DebutTemplateSeeder::class)->run();
    }

    public function down(): void
    {
        // Deliberately retain installed designs and customer data.
    }
};
