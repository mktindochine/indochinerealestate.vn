<?php

use App\Models\Menu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const WIN_CITY = 'https://sales.indochinerealestate.vn/ban-do-3d/the-win-city/?khach=1';
    private const KING_PARK = 'https://sales.indochinerealestate.vn/public/ban-do-3d/3/';

    public function up(): void
    {
        // Already added (by this migration or by hand in the admin)
        if (DB::table('menu_translations')->where('locale', 'vi')->where('name', '3D dự án')->exists()) {
            return;
        }

        DB::transaction(function () {
            $top = Menu::where('parent', 0)->orderBy('view')->orderBy('id')->get();

            $parent = $this->create(0, [
                'vi' => ['3D dự án', '#'],
                'en' => ['3D Projects', '#'],
                'zh' => ['3D项目', '#'],
                'ko' => ['3D 프로젝트', '#'],
                'ja' => ['3Dプロジェクト', '#'],
            ], 0);

            // The Win City 3D page has vi/en/zh only; ko and ja open the English one
            $this->create($parent->id, [
                'vi' => ['The Win City', self::WIN_CITY],
                'en' => ['The Win City', self::WIN_CITY . '&ngu=en'],
                'zh' => ['The Win City', self::WIN_CITY . '&ngu=zh'],
                'ko' => ['The Win City', self::WIN_CITY . '&ngu=en'],
                'ja' => ['The Win City', self::WIN_CITY . '&ngu=en'],
            ], 1);

            $this->create($parent->id, array_fill_keys(
                ['vi', 'en', 'zh', 'ko', 'ja'],
                ['Vinhomes King Park', self::KING_PARK]
            ), 2);

            // Place it right before "Tin tức" (after "Dự án" and the logo), else at the end
            $position = $top->search(fn ($m) => optional($m->translate('vi'))->slug === 'tin-tuc');
            $top->splice($position === false ? $top->count() : $position, 0, [$parent]);

            foreach ($top->values() as $i => $menu) {
                DB::table('menus')->where('id', $menu->id)->update(['view' => $i + 1]);
            }
        });
    }

    public function down(): void
    {
        $id = DB::table('menu_translations')->where('locale', 'vi')->where('name', '3D dự án')->value('menu_id');

        if ($id) {
            $ids = DB::table('menus')->where('parent', $id)->pluck('id')->push($id);
            DB::table('menu_translations')->whereIn('menu_id', $ids)->delete();
            DB::table('menus')->whereIn('id', $ids)->delete();
        }
    }

    private function create(int $parent, array $translations, int $view): Menu
    {
        $menu = new Menu();
        $menu->user_id = DB::table('users')->min('id');
        $menu->parent = $parent;
        $menu->view = $view;

        foreach ($translations as $locale => [$name, $slug]) {
            $translation = $menu->translateOrNew($locale);
            $translation->name = $name;
            $translation->slug = $slug;
        }

        $menu->save();

        return $menu;
    }
};
