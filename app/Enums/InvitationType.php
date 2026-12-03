<?php

namespace App\Enums;

enum InvitationType: string
{
    case WEDDING = 'wedding';
    case BIRTHDAY = 'birthday';
    case AQIQAH = 'aqiqah';
    case KHITAN = 'khitan';
    case GRADUATION = 'graduation';
    case CORPORATE = 'corporate';
    case NATAL = 'natal';
    case HALAL_BIHALAL = 'halal_bihalal';
    case TAHLILAN = 'tahlilan';
    case BAPTISAN = 'baptisan';
    case ONLINE_GREETING = 'online_greeting';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::WEDDING => 'Pernikahan',
            self::BIRTHDAY => 'Ulang Tahun',
            self::AQIQAH => 'Aqiqah',
            self::KHITAN => 'Khitanan',
            self::GRADUATION => 'Wisuda / Ujian',
            self::CORPORATE => 'Acara Perusahaan',
            self::NATAL => 'Natal',
            self::HALAL_BIHALAL => 'Halal Bihalal / Bukber',
            self::TAHLILAN => 'Tahlilan',
            self::BAPTISAN => 'Baptisan',
            self::ONLINE_GREETING => 'Ucapan Online',
            self::OTHER => 'Acara Custom',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::WEDDING => 'Buat undangan pernikahan untuk disebarkan ke seluruh tamu undangan',
            self::BIRTHDAY => 'Undangan untuk acara ulang tahun spesial',
            self::AQIQAH => 'Undangan tasyakuran aqiqah & kelahiran buah hati tercinta',
            self::KHITAN => 'Undangan walimatul khitan atau sunatan putra tercinta',
            self::GRADUATION => 'Berikan hadiah undangan untuk teman yang telah Wisuda atau Ujian',
            self::CORPORATE => 'Acara perusahaan, meeting, atau gathering',
            self::NATAL => 'Buat acara natal, acara keluarga, acara gereja',
            self::HALAL_BIHALAL => 'Untuk semua acara nuansa ramadhan',
            self::TAHLILAN => 'Acara untuk mengenang dan mendoakan seseorang yang telah meninggal',
            self::BAPTISAN => 'Ritual untuk menyucikan diri dan mengakui keimanan kepada Yesus',
            self::ONLINE_GREETING => 'Berikan ucapan online untuk hari spesial',
            self::OTHER => 'Buat undangan untuk acara apa saja bisa custom semuanya',
        };
    }

    public function emoji(): string
    {
        return match ($this) {
            self::WEDDING => '💒',
            self::BIRTHDAY => '🎂',
            self::AQIQAH => '👶',
            self::KHITAN => '✨',
            self::GRADUATION => '🎓',
            self::CORPORATE => '🏢',
            self::NATAL => '🎄',
            self::HALAL_BIHALAL => '🌙',
            self::TAHLILAN => '🕯️',
            self::BAPTISAN => '✝️',
            self::ONLINE_GREETING => '💌',
            self::OTHER => '📝',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::WEDDING => 'heroicon-o-heart',
            self::BIRTHDAY => 'heroicon-o-cake',
            self::AQIQAH => 'heroicon-o-gift',
            self::KHITAN => 'heroicon-o-sparkles',
            self::GRADUATION => 'heroicon-o-academic-cap',
            self::CORPORATE => 'heroicon-o-building-office',
            self::NATAL => 'heroicon-o-gift-top',
            self::HALAL_BIHALAL => 'heroicon-o-moon',
            self::TAHLILAN => 'heroicon-o-fire',
            self::BAPTISAN => 'heroicon-o-hand-raised',
            self::ONLINE_GREETING => 'heroicon-o-envelope',
            self::OTHER => 'heroicon-o-document-text',
        };
    }

    /**
     * Check if this invitation type is currently available.
     */
    public function isAvailable(): bool
    {
        return match ($this) {
            self::WEDDING, self::BIRTHDAY, self::AQIQAH, self::KHITAN, self::GRADUATION => true,
            default => false,
        };
    }

    public function isWedding(): bool
    {
        return $this === self::WEDDING;
    }

    /**
     * Highlight newly launched invitation types in customer-facing UI.
     */
    public function isNewFeature(): bool
    {
        return match ($this) {
            self::BIRTHDAY, self::GRADUATION => true,
            default => false,
        };
    }

    /**
     * Concise editorial tagline for cards and public showcase.
     */
    public function tagline(): string
    {
        return match ($this) {
            self::WEDDING => 'Abadikan momen sakral akad & resepsi dalam desain undangan yang berkelas.',
            self::BIRTHDAY => 'Rayakan hari lahir anak, Sweet 17, hingga orang tersayang dengan undangan berkesan.',
            self::AQIQAH => 'Kabarkan kehadiran buah hati dan doa tasyakuran aqiqah dengan hangat.',
            self::KHITAN => 'Undang keluarga & kerabat merayakan walimatul khitan jagoan tercinta.',
            self::GRADUATION => 'Bagikan kebahagiaan kelulusan, sidang & syukuran wisuda bersama keluarga dan sahabat.',
            self::CORPORATE => 'Undang mitra, klien, dan tim untuk Gathering, Seminar, Product Launch, maupun Townhall profesional.',
            self::HALAL_BIHALAL => 'Himpun keluarga besar, alumni, maupun rekan kantor dalam kehangatan Halal Bihalal & Bukber.',
            default => $this->description(),
        };
    }

    /**
     * Key feature highlights shown on type selector and public event cards.
     *
     * @return array<int, string>
     */
    public function highlights(): array
    {
        return match ($this) {
            self::WEDDING => [
                'Profil mempelai & kisah cinta',
                'Jadwal akad, resepsi & peta lokasi',
                'Galeri foto, RSVP & amplop digital',
            ],
            self::BIRTHDAY => [
                'Profil ulang tahun, usia & gaya Elegant/Playful',
                'Info dress code, 1–2 sesi acara & peta lokasi',
                'Galeri foto, RSVP jumlah tamu & kado digital',
            ],
            self::AQIQAH => [
                'Profil kelahiran bayi & nama orang tua',
                'Doa aqiqah & aksen adaptif putra/putri',
                '1–2 sesi acara, RSVP & tanda kasih digital',
            ],
            self::KHITAN => [
                'Profil jagoan khitan & doa anak sholeh',
                'Jadwal walimatul khitan & syukuran',
                'Countdown, peta lokasi, RSVP & amplop digital',
            ],
            self::GRADUATION => [
                'Profil wisudawan, gelar, kampus & predikat',
                'Jadwal prosesi wisuda, syukuran & dress code',
                'Galeri toga, RSVP & ucapan selamat digital',
            ],
            self::CORPORATE => [
                'Logo instansi, kategori acara & gaya Executive/Blue',
                'Timeline agenda (rundown), dress code & catatan registrasi',
                'Kontak PIC WhatsApp, peta lokasi & konfirmasi RSVP peserta',
            ],
            self::HALAL_BIHALAL => [
                'Gaya adaptif Halal Bihalal Syawal & Bukber Ramadhan',
                'Susunan acara (rundown), penceramah & info dress code',
                'Kontak panitia WA, peta lokasi & RSVP jumlah hadir',
            ],
            default => [],
        };
    }

    /**
     * Context-specific CTA label for launching live demos.
     */
    public function demoCtaLabel(): string
    {
        return 'Lihat Demo '.$this->label();
    }

    /**
     * Get badge color classes for UI pills.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::WEDDING => 'bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800',
            self::AQIQAH => 'bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800',
            self::KHITAN => 'bg-indigo-100 text-indigo-700 border-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:border-indigo-800',
            self::BIRTHDAY => 'bg-amber-100 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
            self::GRADUATION => 'bg-sky-100 text-sky-800 border-sky-200 dark:bg-sky-900/30 dark:text-sky-300 dark:border-sky-800',
            self::CORPORATE => 'bg-slate-200 text-slate-800 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
            self::HALAL_BIHALAL => 'bg-teal-100 text-teal-800 border-teal-200 dark:bg-teal-900/30 dark:text-teal-300 dark:border-teal-800',
            default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        };
    }

    /**
     * Get gradient colors for the card
     */
    public function gradient(): string
    {
        return match ($this) {
            self::WEDDING => 'from-rose-500 to-pink-600',
            self::BIRTHDAY => 'from-amber-500 to-orange-600',
            self::AQIQAH => 'from-emerald-500 to-teal-600',
            self::KHITAN => 'from-blue-500 to-indigo-600',
            self::GRADUATION => 'from-purple-500 to-violet-600',
            self::CORPORATE => 'from-slate-500 to-gray-600',
            self::NATAL => 'from-red-500 to-rose-600',
            self::HALAL_BIHALAL => 'from-green-500 to-emerald-600',
            self::TAHLILAN => 'from-stone-500 to-neutral-600',
            self::BAPTISAN => 'from-sky-500 to-cyan-600',
            self::ONLINE_GREETING => 'from-pink-500 to-fuchsia-600',
            self::OTHER => 'from-gray-500 to-slate-600',
        };
    }

    /**
     * Get all available invitation types
     */
    public static function available(): array
    {
        return array_values(array_filter(self::cases(), fn ($type) => $type->isAvailable()));
    }

    /**
     * Get value => label options for currently available invitation types.
     *
     * @return array<string, string>
     */
    public static function availableOptions(): array
    {
        $options = [];
        foreach (self::available() as $type) {
            $options[$type->value] = $type->label();
        }

        return $options;
    }

    /**
     * Resolve a raw string or enum value safely, falling back to WEDDING.
     */
    public static function resolve(self|string|null $value): self
    {
        if ($value instanceof self) {
            return $value;
        }

        if (is_string($value)) {
            $resolved = self::tryFrom(strtolower(trim($value)));
            if ($resolved !== null) {
                return $resolved;
            }
        }

        return self::WEDDING;
    }

    /**
     * Get all invitation types grouped by availability
     */
    public static function grouped(): array
    {
        $available = [];
        $comingSoon = [];

        foreach (self::cases() as $type) {
            if ($type->isAvailable()) {
                $available[] = $type;
            } else {
                $comingSoon[] = $type;
            }
        }

        return [
            'available' => $available,
            'coming_soon' => $comingSoon,
        ];
    }
}
