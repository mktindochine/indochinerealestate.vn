<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Setting extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['name', 'address', 'title', 'description', 'footer', 'header', 'content_cart', 'register'];

    public $timestamps = true;

    public static function ensureApiKeyColumns(): void
    {
        try {
            if (!Schema::hasTable('settings')) {
                return;
            }

            $missing = [];
            foreach (['mapbox_token', 'google_client_id', 'google_client_secret', 'google_redirect'] as $col) {
                if (!Schema::hasColumn('settings', $col)) {
                    $missing[] = $col;
                }
            }

            if (empty($missing)) {
                return;
            }

            Schema::table('settings', function (Blueprint $table) use ($missing) {
                if (in_array('mapbox_token', $missing, true)) {
                    $table->text('mapbox_token')->nullable();
                }
                if (in_array('google_client_id', $missing, true)) {
                    $table->string('google_client_id', 255)->nullable();
                }
                if (in_array('google_client_secret', $missing, true)) {
                    $table->text('google_client_secret')->nullable();
                }
                if (in_array('google_redirect', $missing, true)) {
                    $table->string('google_redirect', 255)->nullable();
                }
            });

            $seed = array_filter([
                'mapbox_token' => env('MAPBOX_TOKEN'),
                'google_client_id' => env('GOOGLE_CLIENT_ID'),
                'google_client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'google_redirect' => env('GOOGLE_REDIRECT'),
            ], fn ($v) => $v !== null && $v !== '');

            if (!empty($seed)) {
                DB::table('settings')->where('id', 1)->update($seed);
            }
        } catch (Throwable $e) {
            // Skip when database is not yet reachable
        }
    }
}
