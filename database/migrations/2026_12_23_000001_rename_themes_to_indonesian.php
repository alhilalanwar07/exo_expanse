<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Only the display name changes. Slugs and view files stay, so demo links and
 * published invitations keep working. Themes already named in Indonesian
 * (Adat Bone, Agung Bali, Hantam Lurus, 3D Adat Bugis 02) are left alone.
 */
return new class extends Migration
{
    /** Theme slug => [previous name, Indonesian name] */
    private const NAMES = [
        '3d-silent-haven' => ['3D Silent Haven', '3D Naungan Hening'],
        'crimson-botanical' => ['Crimson Botanical', 'Flora Merah Marun'],
        'floral-romance' => ['Floral Romance', 'Romansa Bunga'],
        'islamic-gold' => ['Islamic Gold', 'Emas Islami'],
        'javanese-heritage' => ['Javanese Heritage', 'Pusaka Jawa'],
        'luxury-gold' => ['Luxury Gold', 'Emas Mewah'],
        'modern-elegance' => ['Modern Elegance', 'Anggun Modern'],
        'mystical-forest' => ['Mystical Forest', 'Pesona Rimba'],
        'royal-gold' => ['Royal Gold', 'Emas Kerajaan'],
        'rustic-sage' => ['Rustic Sage', 'Hijau Pedesaan'],
        'sage-elegant' => ['Sage Elegant', 'Lembayung Anggun'],
        'sage-garden' => ['Sage Garden', 'Taman Hijau'],
        'sapphire-dreams' => ['Sapphire Dreams', 'Mimpi Safir'],
        'special-03' => ['Special 03', 'Spesial 03'],
        'wedding-walasuji' => ['Wedding Walasuji', 'Pernikahan Walasuji'],
        'white-blossom' => ['White Blossom', 'Bunga Putih'],
        'aqiqah-serenity' => ['Aqiqah Serenity', 'Aqiqah Teduh'],
        'khitan-royal-emerald' => ['Khitan Royal Emerald', 'Khitan Zamrud Kerajaan'],
        'birthday-lumiere' => ['Birthday Lumière', 'Ulang Tahun Berkilau'],
        'graduation-prestige' => ['Graduation Prestige', 'Wisuda Gemilang'],
    ];

    public function up(): void
    {
        foreach (self::NAMES as $slug => [, $indonesian]) {
            $this->rename($slug, $indonesian);
        }
    }

    public function down(): void
    {
        foreach (self::NAMES as $slug => [$previous]) {
            $this->rename($slug, $previous);
        }
    }

    private function rename(string $slug, string $name): void
    {
        if (DB::table('themes')->where('slug', $slug)->update(['name' => $name]) > 0) {
            return;
        }

        // The slug may have been edited by an admin. Fall back to the view it renders,
        // but only when that is unambiguous: copies of a theme share the same view.
        $ids = DB::table('themes')->where('view_file', 'themes.'.$slug)->pluck('id');

        if ($ids->count() === 1) {
            DB::table('themes')->where('id', $ids->first())->update(['name' => $name]);
        }
    }
};
