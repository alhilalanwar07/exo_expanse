<?php

namespace App\Domain\Invitations\Definitions;

use App\Enums\InvitationType;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CorporateTypeDefinition extends AbstractGroupEventTypeDefinition
{
    public function type(): InvitationType
    {
        return InvitationType::CORPORATE;
    }

    public function profileTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.profile-corporate';
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'OUR VISION',
            'quran_verse' => 'Kolaborasi yang solid adalah fondasi inovasi berkelanjutan. Bersama kita melangkah lebih jauh dan menciptakan dampak nyata.',
            'quran_ref' => 'Executive Statement',
        ];
    }

    public function buildShareTitle(Invitation $invitation): string
    {
        $organizerName = trim((string) $invitation->eventData('organizer.name', ''));
        $category = trim((string) $invitation->eventData('organizer.event_category', ''));

        if ($organizerName !== '') {
            $prefix = $category !== '' ? $category : $this->defaultEventPrefix();

            return $prefix.' '.$organizerName;
        }

        return (string) $invitation->title;
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-corporate-1',
                'name' => 'Budi Santoso — PT Mitra Sinergi',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Terima kasih atas undangannya. Kami konfirmasi hadir bersama tim dan antusias mengikuti sesi keynote serta networking.',
                'created_at' => Carbon::now()->subMinutes(18),
            ],
            (object) [
                'id' => 'demo-corporate-2',
                'name' => 'Clarissa Tan — Product Division',
                'attendance_status' => 'confirmed',
                'pax' => 1,
                'message' => 'Confirmed! Sampai bertemu di ballroom besok pagi untuk sesi registrasi dan welcome coffee.',
                'created_at' => Carbon::now()->subHours(2),
            ],
            (object) [
                'id' => 'demo-corporate-3',
                'name' => 'Hendra Wijaya — Advisory Partner',
                'attendance_status' => 'tentative',
                'pax' => 1,
                'message' => 'Semoga acara Annual Gathering berjalan lancar dan sukses. Saya usahakan bergabung pada sesi sore.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }

    protected function defaultEnableGift(): bool
    {
        return false;
    }

    protected function defaultHeadingFont(): string
    {
        return 'Playfair Display';
    }

    protected function extraOrganizerDefaults(): array
    {
        return [
            'event_category' => 'Annual Gathering',
            'style_preset' => 'executive',
            'registration_note' => 'Mohon konfirmasi kehadiran paling lambat H-3 melalui formulir RSVP di bawah ini.',
        ];
    }

    protected function normalizeExtraOrganizerData(array $organizer): array
    {
        $preset = (string) ($organizer['style_preset'] ?? 'executive');

        return [
            'event_category' => trim((string) ($organizer['event_category'] ?? '')),
            'style_preset' => in_array($preset, ['executive', 'modern_blue'], true) ? $preset : 'executive',
            'registration_note' => trim((string) ($organizer['registration_note'] ?? '')),
        ];
    }

    protected function extraValidationRules(): array
    {
        return [
            'event_data.organizer.event_category' => 'nullable|string|max:100',
            'event_data.organizer.style_preset' => 'nullable|in:executive,modern_blue',
            'event_data.organizer.registration_note' => 'nullable|string|max:400',
        ];
    }

    protected function extraValidationAttributes(): array
    {
        return [
            'event_data.organizer.name' => 'Nama perusahaan / instansi',
            'event_data.organizer.event_category' => 'Kategori acara perusahaan',
            'event_data.organizer.registration_note' => 'Catatan registrasi peserta',
        ];
    }

    protected function profileTabLabel(): string
    {
        return 'Profil Instansi';
    }

    protected function profileTabIcon(): string
    {
        return '🏢';
    }

    protected function defaultEventPrefix(): string
    {
        return 'Acara Perusahaan';
    }

    protected function defaultPrimaryEventTitle(): string
    {
        return 'Annual Gathering & Keynote';
    }

    protected function defaultSecondaryEventTitle(): string
    {
        return 'Gala Dinner & Networking';
    }

    protected function defaultPrimaryTime(): string
    {
        return '09:00';
    }

    protected function defaultPrimaryEndTime(): string
    {
        return '15:30';
    }

    protected function defaultSecondaryTime(): string
    {
        return '18:30';
    }

    protected function defaultSecondaryEndTime(): string
    {
        return '21:30';
    }

    protected function defaultVenue(): string
    {
        return 'Grand Ballroom Nusantara Hotel';
    }

    protected function defaultAddress(): string
    {
        return 'Jl. Jend. Sudirman Kav. 52-53, SCBD, Jakarta Selatan';
    }

    protected function defaultWelcomeMessage(): string
    {
        return 'Dengan hormat, kami mengundang Bapak/Ibu beserta rekan sejawat untuk menghadiri forum tahunan, sesi inspirasi, dan jejaring profesional bersama kami.';
    }

    protected function defaultClosingNote(): string
    {
        return 'Atas perhatian, dukungan, dan kehadiran Bapak/Ibu, kami menyampaikan terima kasih yang sebesar-besarnya.';
    }

    protected function defaultPrimaryColor(): string
    {
        return '#14161A';
    }

    protected function defaultOrganizerBaseData(): array
    {
        return [
            'name' => 'PT Nusantara Digital Indonesia',
            'sub_name' => 'People & Culture Division',
            'tagline' => 'Innovate Together, Grow Stronger',
            'description' => 'Forum tahunan yang mempertemukan seluruh tim, mitra strategis, dan pemangku kepentingan untuk merayakan pencapaian sekaligus menyelaraskan visi ke depan.',
        ];
    }

    protected function defaultContactData(): array
    {
        return [
            'person_name' => 'Dina Kartika (Event PIC)',
            'phone' => '081198765432',
        ];
    }

    protected function defaultRundownItems(): array
    {
        return [
            ['time' => '08:30', 'title' => 'Registrasi Peserta & Welcome Coffee'],
            ['time' => '09:30', 'title' => 'Opening Remarks & Keynote Session'],
            ['time' => '12:00', 'title' => 'Networking Lunch'],
            ['time' => '14:00', 'title' => 'Panel Discussion & Awarding'],
        ];
    }

    protected function defaultDetailsData(): array
    {
        return [
            'dress_code' => 'Business Casual — Navy / White',
            'notes' => 'Harap membawa kartu identitas atau kartu nama untuk keperluan registrasi di meja resepsionis.',
            'gift_note' => '',
        ];
    }

    protected function defaultTitle(): string
    {
        return 'Annual Gathering PT Nusantara Digital Indonesia';
    }

    protected function defaultSlug(): string
    {
        return 'annual-gathering-nusantara-digital';
    }

    protected function defaultCoverTitle(): string
    {
        return 'Nusantara Summit 2026';
    }

    protected function defaultCoverSubtitle(): string
    {
        return 'Corporate Invitation · Annual Gathering';
    }

    protected function metadataInviteVerb(): string
    {
        return 'acara perusahaan';
    }
}
