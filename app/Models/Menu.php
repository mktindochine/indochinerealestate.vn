<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['name', 'slug'];

    public $timestamps = true;

    public function User()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    /**
     * "3D dự án" menu, defined in code (not in the CMS database).
     * The 3D pages live on the separate sales site. To change a link, edit it here.
     * Signed-in staff get the internal (sale) version, everyone else the customer one.
     */
    public static function withProjects3d(Collection $menu, bool $isStaff = false): Collection
    {
        // Already in the CMS menu: don't show it twice
        if ($menu->contains(fn ($m) => optional($m->translate('vi'))->name === '3D dự án')) {
            return $menu;
        }

        // Customer links, exactly as provided
        $winCityGuest = 'https://sales.indochinerealestate.vn/ban-do-3d/the-win-city/?khach=1#khach';
        $kingParkGuest = 'https://sales.indochinerealestate.vn/ban-do-3d/3/?khach=1';

        // Internal (sale) links; The Win City page has vi/en/zh only
        $winCityStaff = 'https://sales.indochinerealestate.vn/ban-do-3d/the-win-city/?ngu=';
        $kingParkStaff = 'https://sales.indochinerealestate.vn/public/ban-do-3d/3/';

        $winCity = fn (string $lang) => $isStaff ? $winCityStaff . $lang : $winCityGuest;
        $kingPark = $isStaff ? $kingParkStaff : $kingParkGuest;

        $parent = self::staticItem(-1, 0, [
            'vi' => ['3D dự án', '#'],
            'en' => ['3D Projects', '#'],
            'zh' => ['3D项目', '#'],
            'ko' => ['3D 프로젝트', '#'],
            'ja' => ['3Dプロジェクト', '#'],
        ]);

        $children = [
            self::staticItem(-2, -1, [
                'vi' => ['The Win City', $winCity('vi')],
                'en' => ['The Win City', $winCity('en')],
                'zh' => ['The Win City', $winCity('zh')],
                'ko' => ['The Win City', $winCity('en')],
                'ja' => ['The Win City', $winCity('en')],
            ]),
            self::staticItem(-3, -1, array_fill_keys(
                ['vi', 'en', 'zh', 'ko', 'ja'],
                ['Vinhomes King Park', $kingPark]
            )),
        ];

        // Right before "Tin tức", else at the end
        $items = $menu->values()->all();
        $position = $menu->values()->search(fn ($m) => optional($m->translate('vi'))->slug === 'tin-tuc');
        array_splice($items, $position === false ? count($items) : $position, 0, [$parent]);

        return new Collection(array_merge($items, $children));
    }

    /**
     * Adds the "Bất động sản 2026" page (public/tong-ket-bat-dong-san-2026) under "Tin tức".
     */
    public static function withNewsPages(Collection $menu): Collection
    {
        $news = $menu->first(fn ($m) => optional($m->translate('vi'))->slug === 'tin-tuc');
        if (! $news || $menu->contains(fn ($m) => $m->id === -4)) {
            return $menu;
        }

        $item = self::staticItem(-4, $news->id, [
            'vi' => ['Bất động sản 2026', 'bat-dong-san-2026'],
            'en' => ['Real Estate 2026', 'bat-dong-san-2026'],
            'zh' => ['2026房地产', 'bat-dong-san-2026'],
            'ko' => ['부동산 2026', 'bat-dong-san-2026'],
            'ja' => ['不動産2026', 'bat-dong-san-2026'],
        ]);

        return new Collection(array_merge($menu->values()->all(), [$item]));
    }

    private static function staticItem(int $id, int $parent, array $translations): self
    {
        $item = new self();
        $item->id = $id;
        $item->parent = $parent;
        $item->setRelation('translations', new Collection());

        foreach ($translations as $locale => [$name, $slug]) {
            $translation = $item->translateOrNew($locale);
            $translation->name = $name;
            $translation->slug = $slug;
        }

        return $item;
    }
}
