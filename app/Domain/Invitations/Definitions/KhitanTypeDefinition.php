<?php

namespace App\Domain\Invitations\Definitions;

use App\Enums\InvitationType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class KhitanTypeDefinition extends AbstractChildEventTypeDefinition
{
    public function type(): InvitationType
    {
        return InvitationType::KHITAN;
    }

    public function profileTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.profile-khitan';
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'DOA ANAK SHOLEH',
            'quran_verse' => 'Ya Tuhan kami, anugerahkanlah kepada kami pasangan kami dan keturunan kami sebagai penyenang hati (kami), dan jadikanlah kami pemimpin bagi orang-orang yang bertakwa.',
            'quran_ref' => 'Q.S. Al-Furqan : 74',
        ];
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-khitan-1',
                'name' => 'Pak Haji Ridwan',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Selamat dikhitan ananda Arkanza! Semoga lekas pulih, tumbuh menjadi anak sholeh, berani, dan membanggakan orang tua.',
                'created_at' => Carbon::now()->subMinutes(10),
            ],
            (object) [
                'id' => 'demo-khitan-2',
                'name' => 'Om Fajar & Tante Reni',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Barakallah jagoan sholeh! Semoga selalu sehat, pintar, dan dilancarkan acara walimatul khitannya.',
                'created_at' => Carbon::now()->subHours(4),
            ],
            (object) [
                'id' => 'demo-khitan-3',
                'name' => 'Budi Santoso',
                'attendance_status' => 'tentative',
                'pax' => 1,
                'message' => 'Semoga acaranya berjalan lancar penuh berkah untuk sekeluarga.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }

    protected function profileTabLabel(): string
    {
        return 'Data Anak';
    }

    protected function profileTabIcon(): string
    {
        return '✨';
    }

    protected function defaultEventPrefix(): string
    {
        return 'Walimatul Khitan';
    }

    protected function defaultPrimaryEventTitle(): string
    {
        return 'Walimatul Khitan';
    }

    protected function defaultSecondaryEventTitle(): string
    {
        return 'Syukuran & Ramah Tamah';
    }

    protected function defaultWelcomeMessage(): string
    {
        return 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan tasyakuran walimatul khitan putra tercinta kami.';
    }

    protected function defaultPrimaryColor(): string
    {
        return '#0F5132';
    }

    protected function defaultChildData(string $defaultDate): array
    {
        return [
            'full_name' => 'Arkanza Pratama Putra',
            'nickname' => 'Arkanza',
            'gender' => 'male',
            'child_order' => 'Putra Pertama Dari',
            'age' => '9 Tahun',
        ];
    }

    protected function defaultParentsData(): array
    {
        return [
            'father_name' => 'Bpk. Hendra Pratama',
            'mother_name' => 'Ibu Rahmawati',
            'family_note' => 'Turut mengundang segenap keluarga besar',
        ];
    }

    protected function defaultTitle(): string
    {
        return 'Walimatul Khitan Arkanza';
    }

    protected function defaultSlug(): string
    {
        return 'walimatul-khitan-arkanza';
    }

    protected function defaultCoverTitle(): string
    {
        return 'Arkanza Pratama';
    }

    protected function defaultCoverSubtitle(): string
    {
        return 'Walimatul Khitan';
    }

    protected function metadataInviteVerb(): string
    {
        return 'walimatul khitan';
    }
}
