@php($email = config('site.contact_email'))

<x-public.info-page
    route="contact"
    title="Kontak"
    description="Hubungi ExoInvite untuk bantuan akun, undangan, tema, atau permintaan terkait data pribadi."
>
    <h2>Email</h2>
    <p>
        Kirim pesan ke <a href="mailto:{{ $email }}">{{ $email }}</a>. Agar cepat ditangani, sertakan alamat email akun Anda dan
        tautan undangan yang dimaksud. Jangan pernah mengirim kata sandi.
    </p>

    <h2>Sebelum menghubungi kami</h2>
    <ul>
        <li>Pertanyaan umum dijawab di <a href="{{ route('home') }}#faq">FAQ</a>.</li>
        <li>Tampilan setiap tema bisa dicoba di <a href="{{ route('invitation.demo') }}">Live Demo</a>.</li>
        <li>Panduan menyusun dan menyebar undangan ada di <a href="{{ route('articles.index') }}">Blog</a>.</li>
    </ul>

    <h2>Tamu undangan</h2>
    <p>
        Untuk perubahan jadwal, lokasi, atau konfirmasi kehadiran, hubungi langsung keluarga yang mengundang Anda. ExoInvite tidak
        mengatur acaranya.
    </p>
</x-public.info-page>
