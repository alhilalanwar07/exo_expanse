<?php

namespace App\Domain\Invitations\Definitions;

use App\Enums\InvitationType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GraduationTypeDefinition extends AbstractPersonalEventTypeDefinition
{
    public function type(): InvitationType
    {
        return InvitationType::GRADUATION;
    }

    public function profileTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.profile-graduation';
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'UCAPAN SYUKUR',
            'quran_verse' => 'Allah akan meninggikan orang-orang yang beriman di antaramu dan orang-orang yang diberi ilmu pengetahuan beberapa derajat.',
            'quran_ref' => 'Q.S. Al-Mujadilah : 11',
        ];
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-graduation-1',
                'name' => 'Raka & Teman Seangkatan Fasilkom',
                'attendance_status' => 'confirmed',
                'pax' => 3,
                'message' => 'Selamat wisuda Nadia, S.Kom! Bangga banget sama pencapaian Cum Laude-nya. Semoga ilmunya berkah dan karier ke depan makin gemilang!',
                'created_at' => Carbon::now()->subMinutes(18),
            ],
            (object) [
                'id' => 'demo-graduation-2',
                'name' => 'Ibu Ratna & Keluarga',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Alhamdulillah, selamat atas kelulusannya nak Nadia. Semoga menjadi awal langkah kesuksesan yang membawa manfaat bagi banyak orang.',
                'created_at' => Carbon::now()->subHours(3),
            ],
            (object) [
                'id' => 'demo-graduation-3',
                'name' => 'Farah Maulida',
                'attendance_status' => 'tentative',
                'pax' => 1,
                'message' => 'Happy Graduation! InsyaAllah aku mampir di sesi syukuran siang sekalian foto bareng toga.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }

    protected function extraCelebrantDefaults(): array
    {
        return [
            'degree' => 'Sarjana Komputer (S.Kom)',
            'institution' => 'Universitas Indonesia',
            'faculty' => 'Fakultas Ilmu Komputer',
            'major' => 'Sistem Informasi',
            'class_year' => 'Angkatan 2022',
            'honor' => 'Cum Laude',
        ];
    }

    protected function normalizeExtraCelebrantData(array $celebrant): array
    {
        return [
            'degree' => trim((string) ($celebrant['degree'] ?? '')),
            'institution' => trim((string) ($celebrant['institution'] ?? '')),
            'faculty' => trim((string) ($celebrant['faculty'] ?? '')),
            'major' => trim((string) ($celebrant['major'] ?? '')),
            'class_year' => trim((string) ($celebrant['class_year'] ?? '')),
            'honor' => trim((string) ($celebrant['honor'] ?? '')),
        ];
    }

    protected function extraValidationRules(): array
    {
        return [
            'event_data.celebrant.degree' => 'nullable|string|max:120',
            'event_data.celebrant.institution' => 'nullable|string|max:180',
            'event_data.celebrant.faculty' => 'nullable|string|max:180',
            'event_data.celebrant.major' => 'nullable|string|max:180',
            'event_data.celebrant.class_year' => 'nullable|string|max:60',
            'event_data.celebrant.honor' => 'nullable|string|max:120',
        ];
    }

    protected function extraValidationAttributes(): array
    {
        return [
            'event_data.celebrant.full_name' => 'Nama lengkap wisudawan/wisudawati',
            'event_data.celebrant.nickname' => 'Nama panggilan',
            'event_data.celebrant.degree' => 'Gelar akademik',
            'event_data.celebrant.institution' => 'Universitas / Institusi',
            'event_data.celebrant.faculty' => 'Fakultas',
            'event_data.celebrant.major' => 'Program studi / Jurusan',
            'event_data.celebrant.class_year' => 'Angkatan',
            'event_data.celebrant.honor' => 'Predikat kelulusan',
        ];
    }

    protected function defaultHeadingFont(): string
    {
        return 'Cinzel';
    }

    protected function profileTabLabel(): string
    {
        return 'Profil Wisuda';
    }

    protected function profileTabIcon(): string
    {
        return '🎓';
    }

    protected function defaultEventPrefix(): string
    {
        return 'Syukuran Wisuda';
    }

    protected function defaultPrimaryEventTitle(): string
    {
        return 'Prosesi Wisuda';
    }

    protected function defaultSecondaryEventTitle(): string
    {
        return 'Syukuran & Ramah Tamah';
    }

    protected function defaultPrimaryTime(): string
    {
        return '08:30';
    }

    protected function defaultPrimaryEndTime(): string
    {
        return '12:00';
    }

    protected function defaultSecondaryTime(): string
    {
        return '13:00';
    }

    protected function defaultSecondaryEndTime(): string
    {
        return '16:00';
    }

    protected function defaultVenue(): string
    {
        return 'Balairung Kampus Depok';
    }

    protected function defaultAddress(): string
    {
        return 'Kampus Baru UI, Jl. Lingkar Kampus Raya, Depok';
    }

    protected function defaultWelcomeMessage(): string
    {
        return 'Alhamdulillah, dengan rasa syukur atas tuntasnya perjalanan studi ini, kami mengundang Bapak/Ibu, keluarga, serta sahabat untuk hadir dan berbagi kebahagiaan di hari wisuda.';
    }

    protected function defaultClosingNote(): string
    {
        return 'Terima kasih atas doa restu, dukungan, dan kebersamaan selama menempuh pendidikan. Kehadiran Anda akan melengkapi kebahagiaan kami.';
    }

    protected function defaultPrimaryColor(): string
    {
        return '#16263B';
    }

    protected function defaultCelebrantBaseData(): array
    {
        return [
            'full_name' => 'Nadia Azzahra, S.Kom',
            'nickname' => 'Nadia',
            'bio' => 'Alhamdulillah, sebuah bab perjuangan telah usai. Terima kasih atas setiap doa, bimbingan, dan dukungan yang tak ternilai.',
        ];
    }

    protected function defaultHostData(): array
    {
        return [
            'name' => 'Keluarga Bpk. Darmawan & Ibu Lestari',
            'note' => 'Dengan penuh syukur mengundang Bapak/Ibu & Sahabat',
        ];
    }

    protected function defaultDetailsData(): array
    {
        return [
            'dress_code' => 'Formal / Batik',
            'gift_note' => 'Doa dan kehadiran Anda adalah apresiasi terindah bagi kami. Bila berkenan berbagi tanda kasih:',
        ];
    }

    protected function defaultTitle(): string
    {
        return 'Syukuran Wisuda Nadia Azzahra';
    }

    protected function defaultSlug(): string
    {
        return 'syukuran-wisuda-nadia-azzahra';
    }

    protected function defaultCoverTitle(): string
    {
        return 'Nadia Azzahra, S.Kom';
    }

    protected function defaultCoverSubtitle(): string
    {
        return 'Graduation Celebration';
    }

    protected function metadataInviteVerb(): string
    {
        return 'syukuran wisuda';
    }
}
