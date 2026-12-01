<?php

namespace App\Domain\Invitations\Definitions;

use App\Enums\InvitationType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AqiqahTypeDefinition extends AbstractChildEventTypeDefinition
{
    public function type(): InvitationType
    {
        return InvitationType::AQIQAH;
    }

    public function profileTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.profile-aqiqah';
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'DOA AQIQAH',
            'quran_verse' => 'Setiap anak tergadai dengan aqiqahnya, disembelihkan untuknya pada hari ketujuh, dicukur rambutnya, dan diberi nama.',
            'quran_ref' => 'H.R. Abu Dawud & Tirmidzi',
        ];
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-aqiqah-1',
                'name' => 'Ustadz Farhan & Keluarga',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Barakallahu fiikum. Semoga ananda Rayyan tumbuh menjadi anak yang sholeh, sehat, cerdas, dan berbakti kepada kedua orang tua.',
                'created_at' => Carbon::now()->subMinutes(20),
            ],
            (object) [
                'id' => 'demo-aqiqah-2',
                'name' => 'Tante Dinda',
                'attendance_status' => 'confirmed',
                'pax' => 1,
                'message' => 'MasyaAllah lucunya adek Rayyan! Semoga selalu dilimpahkan keberkahan dan kebahagiaan.',
                'created_at' => Carbon::now()->subHours(2),
            ],
            (object) [
                'id' => 'demo-aqiqah-3',
                'name' => 'Keluarga Besar Bpk. Salim',
                'attendance_status' => 'tentative',
                'pax' => 3,
                'message' => 'Selamat atas kelahiran dan tasyakuran aqiqah buah hati tercinta. InsyaAllah kami usahakan hadir.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }

    protected function profileTabLabel(): string
    {
        return 'Data Bayi';
    }

    protected function profileTabIcon(): string
    {
        return '👶';
    }

    protected function defaultEventPrefix(): string
    {
        return 'Tasyakuran Aqiqah';
    }

    protected function defaultPrimaryEventTitle(): string
    {
        return 'Tasyakuran Aqiqah';
    }

    protected function defaultSecondaryEventTitle(): string
    {
        return 'Pemotongan Rambut & Doa';
    }

    protected function defaultWelcomeMessage(): string
    {
        return 'Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri tasyakuran aqiqah buah hati tercinta kami.';
    }

    protected function defaultPrimaryColor(): string
    {
        return '#5C7C6B';
    }

    protected function defaultChildData(string $defaultDate): array
    {
        return [
            'full_name' => 'Muhammad Rayyan Al-Fatih',
            'nickname' => 'Rayyan',
            'gender' => 'male',
            'child_order' => 'Putra Pertama Dari',
            'birth_date' => date('Y-m-d', strtotime('-14 days')),
            'birth_time' => '06:30',
            'birth_place' => 'Jakarta',
            'birth_weight' => '3,2 kg',
            'birth_length' => '49 cm',
        ];
    }

    protected function defaultParentsData(): array
    {
        return [
            'father_name' => 'Bpk. Ahmad Fauzi',
            'mother_name' => 'Ibu Siti Aisyah',
            'family_note' => 'Turut mengundang segenap keluarga besar',
        ];
    }

    protected function defaultTitle(): string
    {
        return 'Tasyakuran Aqiqah Rayyan';
    }

    protected function defaultSlug(): string
    {
        return 'tasyakuran-aqiqah-rayyan';
    }

    protected function defaultCoverTitle(): string
    {
        return 'Muhammad Rayyan';
    }

    protected function defaultCoverSubtitle(): string
    {
        return 'Tasyakuran Aqiqah';
    }

    protected function metadataInviteVerb(): string
    {
        return 'tasyakuran aqiqah';
    }
}
