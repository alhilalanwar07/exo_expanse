<?php

namespace App\Domain\Invitations\Definitions;

use App\Enums\InvitationType;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class HalalBihalalTypeDefinition extends AbstractGroupEventTypeDefinition
{
    public function type(): InvitationType
    {
        return InvitationType::HALAL_BIHALAL;
    }

    public function profileTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.profile-halal-bihalal';
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'PESAN SILATURAHMI',
            'quran_verse' => 'Dan berpegangteguhlah kamu semuanya pada tali (agama) Allah, dan janganlah kamu bercerai-berai, dan ingatlah nikmat Allah kepadamu.',
            'quran_ref' => 'Q.S. Ali Imran : 103',
        ];
    }

    public function buildShareTitle(Invitation $invitation): string
    {
        $organizerName = trim((string) $invitation->eventData('organizer.name', ''));
        $variant = (string) $invitation->eventData('organizer.event_variant', 'halal_bihalal');
        $prefix = $variant === 'bukber' ? 'Buka Puasa Bersama' : $this->defaultEventPrefix();

        if ($organizerName !== '') {
            return $prefix.' '.$organizerName;
        }

        return (string) $invitation->title;
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-halal-1',
                'name' => 'Keluarga Bpk. H. Ridwan',
                'attendance_status' => 'confirmed',
                'pax' => 4,
                'message' => 'Taqabbalallahu minna wa minkum, mohon maaf lahir dan batin. InsyaAllah kami sekeluarga hadir meramaikan silaturahmi tahun ini!',
                'created_at' => Carbon::now()->subMinutes(22),
            ],
            (object) [
                'id' => 'demo-halal-2',
                'name' => 'Aulia Rahmawati (Alumni 2016)',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Senang banget akhirnya bisa kumpul lagi! Semoga acaranya lancar dan penuh keberkahan untuk kita semua.',
                'created_at' => Carbon::now()->subHours(3),
            ],
            (object) [
                'id' => 'demo-halal-3',
                'name' => 'Fajar & Keluarga',
                'attendance_status' => 'tentative',
                'pax' => 2,
                'message' => 'InsyaAllah kami usahakan hadir tepat waktu sebelum sesi tausiyah dimulai.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }

    protected function extraOrganizerDefaults(): array
    {
        return [
            'event_variant' => 'halal_bihalal',
            'hijri_year' => '1447 H / 2026',
            'speaker_name' => 'Ust. H. Ahmad Fauzan, Lc.',
        ];
    }

    protected function normalizeExtraOrganizerData(array $organizer): array
    {
        $variant = (string) ($organizer['event_variant'] ?? 'halal_bihalal');

        return [
            'event_variant' => in_array($variant, ['halal_bihalal', 'bukber'], true) ? $variant : 'halal_bihalal',
            'hijri_year' => trim((string) ($organizer['hijri_year'] ?? '')),
            'speaker_name' => trim((string) ($organizer['speaker_name'] ?? '')),
        ];
    }

    protected function extraValidationRules(): array
    {
        return [
            'event_data.organizer.event_variant' => 'nullable|in:halal_bihalal,bukber',
            'event_data.organizer.hijri_year' => 'nullable|string|max:60',
            'event_data.organizer.speaker_name' => 'nullable|string|max:180',
        ];
    }

    protected function extraValidationAttributes(): array
    {
        return [
            'event_data.organizer.name' => 'Nama keluarga besar / komunitas / instansi',
            'event_data.organizer.hijri_year' => 'Tahun Hijriah / Masehi',
            'event_data.organizer.speaker_name' => 'Nama penceramah / pengisi tausiyah',
        ];
    }

    protected function profileTabLabel(): string
    {
        return 'Info Acara';
    }

    protected function profileTabIcon(): string
    {
        return '🌙';
    }

    protected function defaultEventPrefix(): string
    {
        return 'Halal Bihalal';
    }

    protected function defaultPrimaryEventTitle(): string
    {
        return 'Halal Bihalal & Silaturahmi';
    }

    protected function defaultSecondaryEventTitle(): string
    {
        return 'Ramah Tamah & Foto Bersama';
    }

    protected function defaultPrimaryTime(): string
    {
        return '09:00';
    }

    protected function defaultPrimaryEndTime(): string
    {
        return '13:00';
    }

    protected function defaultSecondaryTime(): string
    {
        return '13:00';
    }

    protected function defaultSecondaryEndTime(): string
    {
        return 'Selesai';
    }

    protected function defaultVenue(): string
    {
        return 'Pendopo Serbaguna Al-Falah';
    }

    protected function defaultAddress(): string
    {
        return 'Jl. Kemang Timur No. 25, Jakarta Selatan';
    }

    protected function defaultWelcomeMessage(): string
    {
        return 'Assalamu’alaikum Warahmatullahi Wabarakatuh. Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara silaturahmi & halal bihalal bersama.';
    }

    protected function defaultClosingNote(): string
    {
        return 'Taqabbalallahu minna wa minkum. Minal aidin wal faizin, mohon maaf lahir dan batin. Kehadiran Bapak/Ibu akan semakin menghangatkan tali silaturahmi kita.';
    }

    protected function defaultPrimaryColor(): string
    {
        return '#134E3A';
    }

    protected function defaultOrganizerBaseData(): array
    {
        return [
            'name' => 'Keluarga Besar Bani Hasyim',
            'sub_name' => 'Panitia Halal Bihalal 1447 H',
            'tagline' => 'Merajut Silaturahmi, Membuka Pintu Maaf & Keberkahan',
            'description' => 'Momentum penuh kehangatan untuk saling memaafkan, berbagi cerita, dan mempererat persaudaraan lintas generasi.',
        ];
    }

    protected function defaultContactData(): array
    {
        return [
            'person_name' => 'Rizky Pratama (Panitia)',
            'phone' => '081234567890',
        ];
    }

    protected function defaultRundownItems(): array
    {
        return [
            ['time' => '09:00', 'title' => 'Registrasi & Ramah Tamah'],
            ['time' => '09:30', 'title' => 'Pembukaan & Tilawah Al-Quran'],
            ['time' => '10:00', 'title' => 'Tausiyah & Ikrar Halal Bihalal'],
            ['time' => '11:30', 'title' => 'Makan Bersama & Foto Keluarga'],
        ];
    }

    protected function defaultDetailsData(): array
    {
        return [
            'dress_code' => 'Busana Muslim Putih / Earth Tone',
            'notes' => 'Tersedia area parkir luas dan ruang mushola di lokasi acara.',
            'gift_note' => 'Kehadiran dan doa Bapak/Ibu adalah kebahagiaan bagi kami. Bagi yang berkenan berpartisipasi untuk kegiatan/konsumsi:',
        ];
    }

    protected function defaultTitle(): string
    {
        return 'Halal Bihalal Keluarga Besar Bani Hasyim';
    }

    protected function defaultSlug(): string
    {
        return 'halal-bihalal-bani-hasyim';
    }

    protected function defaultCoverTitle(): string
    {
        return 'Keluarga Besar Bani Hasyim';
    }

    protected function defaultCoverSubtitle(): string
    {
        return 'Halal Bihalal & Silaturahmi 1447 H';
    }

    protected function metadataInviteVerb(): string
    {
        return 'acara Halal Bihalal & silaturahmi';
    }
}
