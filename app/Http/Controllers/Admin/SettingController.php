<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        Setting::ensureApiKeyColumns();
        $item = Setting::with('translations')->findOrFail(1);
        return view('admin.settings.index', compact('item'));
    }

    public function update(Request $request)
    {
        Setting::ensureApiKeyColumns();
        $setting = Setting::findOrFail(1);
        $this->syncTranslations($setting, $request, ['name', 'address', 'title', 'description', 'footer', 'header']);

        $setting->hotline = $request->input('hotline');
        $setting->zalo = $request->input('zalo');
        $setting->email = $request->input('email');
        $setting->facebook = $request->input('facebook');
        $setting->youtube = $request->input('youtube');
        if ($request->has('maps')) {
            $setting->maps = $request->input('maps');
        }

        $setting->mapbox_token = $this->nullIfEmpty($request->input('mapbox_token'));
        $setting->google_client_id = $this->nullIfEmpty($request->input('google_client_id'));
        $setting->google_client_secret = $this->nullIfEmpty($request->input('google_client_secret'));
        $setting->google_redirect = $this->nullIfEmpty($request->input('google_redirect'));

        if ($request->hasFile('img')) {
            $setting->img = $this->uploadImage($request->file('img'), 'data/images');
        }
        if ($request->hasFile('favicon')) {
            $setting->favicon = $this->uploadImage($request->file('favicon'), 'data/images');
        }

        $setting->save();

        return redirect()->route('admin.settings.index')->with('success', 'Đã lưu cấu hình website & mã khóa API!');
    }

    private function nullIfEmpty(?string $value): ?string
    {
        $trimmed = trim((string) $value);
        return $trimmed === '' ? null : $trimmed;
    }
}
