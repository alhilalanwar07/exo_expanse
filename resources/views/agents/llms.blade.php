@php
    use App\Enums\InvitationType;

    $linkText = fn (string $text): string => str($text)->replace(['[', ']'], ['(', ')'])->squish()->toString();
@endphp
# ExoInvite

> {!! config('site.description') !!}

ExoInvite dipakai lewat browser dan seluruh isinya berbahasa Indonesia. Demo setiap tema bisa dibuka tanpa akun. Untuk membuat undangan, pengguna perlu mendaftar gratis. Selain /i/demo, halaman di /i/ adalah undangan pribadi milik pengguna, bukan konten ExoInvite.

## Halaman utama

- [Beranda]({!! site_url() !!}): jenis undangan, koleksi tema, fitur, dan pertanyaan umum. Tersedia sebagai Markdown dengan header `Accept: text/markdown`
- [Daftar gratis]({!! site_url(route('register', [], false)) !!}): membuat akun untuk mulai menyusun undangan
- [Tentang ExoInvite]({!! site_url(route('about', [], false)) !!}): apa itu ExoInvite dan untuk siapa
- [Kontak]({!! site_url(route('contact', [], false)) !!}): email {!! config('site.contact_email') !!}
- [Syarat dan ketentuan]({!! site_url(route('terms', [], false)) !!}): aturan pemakaian layanan
- [Kebijakan privasi]({!! site_url(route('privacy', [], false)) !!}): data yang disimpan dan cara meminta penghapusan

## Demo undangan

@foreach (InvitationType::available() as $type)
- [Undangan {!! $type->label() !!}]({!! site_url(route('invitation.demo', ['type' => $type->value], false)) !!}): {!! $type->tagline() !!}
@endforeach

## Untuk agen AI

- [Kartu server MCP]({!! site_url(route('mcp.server-card', [], false)) !!}): server MCP publik tanpa login di {!! site_url(route('mcp', [], false)) !!}, dengan alat untuk mencari jenis acara, tema, dan artikel. Hanya baca
- [Peta situs]({!! site_url(route('sitemap', [], false)) !!}): semua halaman publik dalam XML

## Blog

- [Semua artikel]({!! site_url(route('articles.index', [], false)) !!}): tips undangan digital dan persiapan acara
@foreach ($articles as $article)
- [{!! $linkText($article->title) !!}]({!! site_url(route('articles.show', $article->slug, false)) !!}): {!! $linkText($article->getEffectiveMetaDescription()) !!}
@endforeach
