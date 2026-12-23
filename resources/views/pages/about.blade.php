<x-public.info-page
    route="about"
    title="Tentang ExoInvite"
    description="ExoInvite membantu keluarga di Indonesia membuat undangan digital dan membagikannya ke setiap tamu."
>
    <p>
        ExoInvite adalah platform undangan digital berbahasa Indonesia. Anda memilih jenis acara dan tema, mengisi detailnya,
        lalu mendapat halaman undangan yang bisa dibuka tamu lewat browser HP tanpa memasang aplikasi.
    </p>

    <h2>Acara yang didukung</h2>
    <ul>
        @foreach (\App\Enums\InvitationType::available() as $type)
            <li>
                <a href="{{ route('invitation.demo', ['type' => $type->value]) }}">{{ $type->label() }}</a>:
                {{ $type->tagline() }}
            </li>
        @endforeach
    </ul>

    <h2>Yang bisa dilakukan</h2>
    <ul>
        @foreach (\App\Support\HomepageContent::features() as $feature)
            <li><strong>{{ $feature['title'] }}.</strong> {{ $feature['description'] }}</li>
        @endforeach
    </ul>

    <h2>Mulai</h2>
    <p>
        Semua tema bisa dicoba lewat <a href="{{ route('invitation.demo') }}">Live Demo</a> tanpa akun. Untuk membuat undangan sendiri,
        <a href="{{ route('register') }}">daftar gratis</a>. Ada pertanyaan? Lihat halaman <a href="{{ route('contact') }}">kontak</a>.
    </p>
</x-public.info-page>
