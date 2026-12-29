<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Setting::ensureApiKeyColumns();
    }

    public function down(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        $existing = array_values(array_filter(
            ['mapbox_token', 'google_client_id', 'google_client_secret', 'google_redirect'],
            fn (string $col) => Schema::hasColumn('settings', $col)
        ));

        if (!empty($existing)) {
            Schema::table('settings', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }
};
