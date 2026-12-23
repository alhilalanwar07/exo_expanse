@php($email = config('site.contact_email'))

<x-public.info-page
    route="privacy"
    title="Kebijakan Privasi"
    description="Data apa yang disimpan ExoInvite, siapa yang bisa melihatnya, dan cara meminta penghapusan."
    :updated="true"
>
    <h2>Data yang disimpan</h2>
    <ul>
        <li><strong>Akun:</strong> nama, alamat email, dan kata sandi dalam bentuk terenkripsi satu arah (hash).</li>
        <li><strong>Undangan:</strong> isi yang Anda masukkan, seperti nama keluarga, jadwal, lokasi, foto, akun Instagram, dan nomor rekening atau e-wallet.</li>
        <li><strong>Tamu:</strong> nama dan nomor telepon yang Anda masukkan ke daftar tamu, serta konfirmasi kehadiran dan ucapan yang ditulis tamu.</li>
        <li><strong>Teknis:</strong> alamat IP, jenis browser atau perangkat, dan cookie sesi agar Anda tetap masuk.</li>
    </ul>

    <h2>Siapa yang bisa melihat</h2>
    <p>
        Halaman undangan dapat dibuka siapa pun yang memiliki tautannya, termasuk foto, lokasi, nomor rekening, dan ucapan tamu di dalamnya.
        Jangan memasukkan data yang tidak ingin Anda bagikan. Daftar tamu beserta nomor teleponnya hanya terlihat di akun Anda dan oleh pengelola ExoInvite.
    </p>

    <h2>Layanan pihak ketiga</h2>
    <ul>
        <li><strong>Google Analytics</strong> mencatat kunjungan di situs ini dan di halaman undangan, dan memakai cookie.</li>
        <li><strong>Hostinger</strong> menyediakan server tempat situs dan datanya disimpan.</li>
        <li><strong>Bunny Fonts, Google Fonts, dan Google Maps</strong> dapat menerima alamat IP pengunjung saat font atau peta dimuat.</li>
    </ul>

    <h2>Menghapus data</h2>
    <p>
        Anda bisa mengubah atau menghapus undangan lewat Dashboard. Undangan yang dihapus tidak bisa dibuka lagi, tetapi datanya masih tersimpan di
        sistem kami. Untuk penghapusan permanen atas undangan, akun, atau data Anda sebagai tamu, kirim permintaan ke
        <a href="mailto:{{ $email }}">{{ $email }}</a> dari alamat email yang terdaftar, atau sertakan tautan undangannya bila Anda tamu.
    </p>

    <h2>Perubahan</h2>
    <p>Bila kebijakan ini berubah, versi terbaru ditampilkan di halaman ini.</p>
</x-public.info-page>
