<?php

namespace App\Domain\Invitations\Definitions;

use App\Enums\InvitationType;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BirthdayTypeDefinition extends AbstractPersonalEventTypeDefinition
{
    public function type(): InvitationType
    {
        return InvitationType::BIRTHDAY;
    }

    public function profileTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.profile-birthday';
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'A NEW CHAPTER',
            'quran_verse' => 'Semoga di usia yang baru ini selalu dilimpahkan kesehatan, kebahagiaan, keberkahan, dan setiap langkah didekatkan pada impian terbaik.',
            'quran_ref' => 'Doa & Harapan Ulang Tahun',
        ];
    }

    public function buildShareTitle(Invitation $invitation): string
    {
        $fullName = trim((string) $invitation->eventData('celebrant.full_name', ''));
        $ageLabel = trim((string) $invitation->eventData('celebrant.age_label', ''));
        $age = trim((string) $invitation->eventData('celebrant.age', ''));

        if ($fullName !== '') {
            if ($ageLabel !== '') {
                return "{$ageLabel} {$fullName}";
            }

            if ($age !== '') {
                return "Ulang Tahun ke-{$age} {$fullName}";
            }

            return $this->defaultEventPrefix().' '.$fullName;
        }

        return (string) $invitation->title;
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-birthday-1',
                'name' => 'Keisya & Geng Kelas XII',
                'attendance_status' => 'confirmed',
                'pax' => 3,
                'message' => 'Happy Sweet 17th Aurel!! Semoga makin bersinar, selalu bahagia, dan semua cita-citanya tercapai. Can’t wait to celebrate with you!',
                'created_at' => Carbon::now()->subMinutes(15),
            ],
            (object) [
                'id' => 'demo-birthday-2',
                'name' => 'Tante Rina & Om Dimas',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Barakallah fii umrik Aurel sayang. Semoga sehat selalu, panjang umur, dan menjadi kebanggaan orang tua.',
                'created_at' => Carbon::now()->subHours(2),
            ],
            (object) [
                'id' => 'demo-birthday-3',
                'name' => 'Naufal Pratama',
                'attendance_status' => 'tentative',
                'pax' => 1,
                'message' => 'Selamat ulang tahun ke-17! InsyaAllah aku usahakan datang tepat waktu pakai dress code champagne.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }

    protected function extraCelebrantDefaults(): array
    {
        return [
            'age' => '17',
            'age_label' => 'Sweet 17th',
            'style_preset' => 'elegant',
        ];
    }

    protected function normalizeExtraCelebrantData(array $celebrant): array
    {
        $preset = (string) ($celebrant['style_preset'] ?? 'elegant');

        return [
            'age' => trim((string) ($celebrant['age'] ?? '')),
            'age_label' => trim((string) ($celebrant['age_label'] ?? '')),
            'style_preset' => in_array($preset, ['elegant', 'playful'], true) ? $preset : 'elegant',
        ];
    }

    protected function extraValidationRules(): array
    {
        return [
            'event_data.celebrant.age' => 'nullable|string|max:20',
            'event_data.celebrant.age_label' => 'nullable|string|max:80',
            'event_data.celebrant.style_preset' => 'nullable|in:elegant,playful',
        ];
    }

    protected function extraValidationAttributes(): array
    {
        return [
            'event_data.celebrant.full_name' => 'Nama lengkap yang berulang tahun',
            'event_data.celebrant.nickname' => 'Nama panggilan',
            'event_data.celebrant.age' => 'Usia ke-berapa',
            'event_data.celebrant.age_label' => 'Label perayaan usia',
        ];
    }

    protected function profileTabLabel(): string
    {
        return 'Profil Ultah';
    }

    protected function profileTabIcon(): string
    {
        return '🎂';
    }

    protected function defaultEventPrefix(): string
    {
        return 'Perayaan Ulang Tahun';
    }

    protected function defaultPrimaryEventTitle(): string
    {
        return 'Birthday Celebration';
    }

    protected function defaultSecondaryEventTitle(): string
    {
        return 'After Party & Foto Bersama';
    }

    protected function defaultPrimaryTime(): string
    {
        return '18:30';
    }

    protected function defaultPrimaryEndTime(): string
    {
        return '21:30';
    }

    protected function defaultSecondaryTime(): string
    {
        return '21:30';
    }

    protected function defaultSecondaryEndTime(): string
    {
        return 'Selesai';
    }

    protected function defaultVenue(): string
    {
        return 'The Glasshouse Lounge & Bistro';
    }

    protected function defaultAddress(): string
    {
        return 'Jl. Kemang Raya No. 48, Jakarta Selatan';
    }

    protected function defaultWelcomeMessage(): string
    {
        return 'Dengan penuh rasa syukur dan kebahagiaan, kami mengundang sahabat dan keluarga tercinta untuk merayakan momen spesial ulang tahun ini bersama kami.';
    }

    protected function defaultClosingNote(): string
    {
        return 'Kehadiran, doa, dan tawa kalian akan membuat hari spesial ini semakin tak terlupakan. Sampai jumpa di hari perayaan!';
    }

    protected function defaultPrimaryColor(): string
    {
        return '#C89B54';
    }

    protected function defaultCelebrantBaseData(): array
    {
        return [
            'full_name' => 'Aurelia Putri Nabila',
            'nickname' => 'Aurel',
            'bio' => 'Bersyukur atas 17 tahun penuh cerita, tawa, dan kasih sayang dari keluarga serta sahabat terbaik.',
        ];
    }

    protected function defaultHostData(): array
    {
        return [
            'name' => 'Keluarga Bpk. Hendra & Ibu Maya',
            'note' => 'Turut mengundang sahabat & keluarga tercinta',
        ];
    }

    protected function defaultDetailsData(): array
    {
        return [
            'dress_code' => 'Smart Casual — Pastel / Champagne',
            'gift_note' => 'Kehadiran dan doa terbaik kalian adalah kado terindah. Bila berkenan berbagi tanda kasih:',
        ];
    }

    protected function defaultTitle(): string
    {
        return 'Sweet 17th Aurelia Putri';
    }

    protected function defaultSlug(): string
    {
        return 'sweet-17-aurelia-putri';
    }

    protected function defaultCoverTitle(): string
    {
        return 'Aurelia Putri';
    }

    protected function defaultCoverSubtitle(): string
    {
        return 'Sweet 17th Birthday Celebration';
    }

    protected function metadataInviteVerb(): string
    {
        return 'perayaan ulang tahun';
    }
}
