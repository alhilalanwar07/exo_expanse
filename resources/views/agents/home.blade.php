@php
    use App\Enums\InvitationType;
    use App\Support\HomepageContent;
@endphp
# ExoInvite: Undangan Digital

> {!! config('site.description') !!}

## Jenis undangan

@foreach (InvitationType::available() as $type)
### Undangan {!! $type->label() !!}

{!! $type->tagline() !!}

@foreach ($type->highlights() as $highlight)
- {!! $highlight !!}
@endforeach

[Lihat demo]({!! site_url(route('invitation.demo', ['type' => $type->value], false)) !!}) | [Buat undangan]({!! site_url(route('register', ['type' => $type->value], false)) !!})

@endforeach
## Cara kerja

@foreach (HomepageContent::steps() as $step)
{{ $loop->iteration }}. **{!! $step['title'] !!}**: {!! $step['description'] !!}
@endforeach

## Fitur

@foreach (HomepageContent::features() as $feature)
- **{!! $feature['title'] !!}**: {!! $feature['description'] !!}
@endforeach

## Pertanyaan umum

@foreach (HomepageContent::faqs() as $faq)
### {!! $faq['q'] !!}

{!! $faq['a'] !!}

@endforeach
## Tautan

- [Daftar gratis]({!! site_url(route('register', [], false)) !!})
- [Blog dan panduan]({!! site_url(route('articles.index', [], false)) !!})
- [Tentang ExoInvite]({!! site_url(route('about', [], false)) !!})
- [Kontak]({!! site_url(route('contact', [], false)) !!})
- [Syarat dan ketentuan]({!! site_url(route('terms', [], false)) !!})
- [Kebijakan privasi]({!! site_url(route('privacy', [], false)) !!})
- [Ringkasan situs untuk agen AI]({!! site_url('llms.txt') !!})

Email: {!! config('site.contact_email') !!}
