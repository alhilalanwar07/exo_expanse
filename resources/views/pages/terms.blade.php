@php($email = config('site.contact_email'))

<x-public.info-page
    route="terms"
    title="Syarat & Ketentuan"
    description="Aturan pemakaian ExoInvite untuk pembuat undangan dan tamu."
    :updated="true"
>
    <p>Dengan membuat akun atau memakai ExoInvite, Anda menyetujui ketentuan di halaman ini.</p>

    <h2>Akun</h2>
    <ul>
        <li>Gunakan alamat email yang aktif. Akun perlu diverifikasi lewat email.</li>
        <li>Anda bertanggung jawab menjaga kata sandi dan semua kegiatan di akun Anda.</li>
        <li>Akun yang melanggar ketentuan ini dapat dinonaktifkan.</li>
    </ul>

    <h2>Isi undangan</h2>
    <ul>
        <li>Teks, foto, dan data yang Anda unggah tetap milik Anda. Anda mengizinkan ExoInvite menyimpan dan menampilkannya untuk menjalankan undangan Anda.</li>
        <li>Pastikan Anda berhak memakai foto, musik, dan data orang lain yang Anda masukkan, termasuk nama dan nomor telepon tamu.</li>
        <li>Periksa kembali jadwal, lokasi, dan nomor rekening sebelum undangan disebar.</li>
    </ul>

    <h2>Yang tidak diperbolehkan</h2>
    <ul>
        <li>Undangan palsu, penipuan, atau meminta uang atas nama orang lain.</li>
        <li>Konten yang melanggar hukum, melecehkan, atau melanggar hak orang lain.</li>
        <li>Mengganggu layanan, atau mencoba masuk ke akun dan data milik orang lain.</li>
    </ul>

    <h2>Amplop digital</h2>
    <p>
        ExoInvite hanya menampilkan nomor rekening atau e-wallet yang Anda isi. Transfer terjadi langsung antara tamu dan penerima.
        ExoInvite tidak menerima, menyimpan, atau meneruskan uang tersebut.
    </p>

    <h2>Layanan</h2>
    <p>
        Kami berusaha menjaga undangan tetap bisa dibuka, tetapi tidak dapat menjamin layanan bebas gangguan. Fitur dan tema dapat berubah,
        termasuk tampilan tema yang sudah dipakai. Simpan salinan foto dan data penting Anda sendiri.
    </p>

    <h2>Perubahan dan kontak</h2>
    <p>
        Bila ketentuan ini berubah, versi terbaru ditampilkan di halaman ini. Pertanyaan dapat dikirim ke
        <a href="mailto:{{ $email }}">{{ $email }}</a>. Lihat juga <a href="{{ route('privacy') }}">Kebijakan Privasi</a>.
    </p>
</x-public.info-page>
