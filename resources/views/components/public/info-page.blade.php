@props([
    'title',
    'description',
    'route',
    'updated' => false,
])

@component('layouts.guest', [
    'title' => $title.' | ExoInvite',
    'metaDescription' => $description,
    'canonicalUrl' => site_url(route($route, [], false)),
])
    <div class="min-h-screen bg-[#FAF8F5] dark:bg-[#0E0D10] text-stone-900 dark:text-stone-100 selection:bg-rose-500/20 selection:text-rose-900 dark:selection:text-rose-200 transition-colors duration-300">
        <x-public.editorial-navbar active="" />

        <main>
            <section class="relative overflow-hidden bg-[#121114] text-white py-16 sm:py-20">
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 65% 55% at 85% 15%, rgba(244, 63, 94, 0.14), transparent 65%), radial-gradient(ellipse 55% 50% at 15% 88%, rgba(217, 119, 6, 0.13), transparent 65%);"
                ></div>
                <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h1
                        class="text-3xl sm:text-5xl font-semibold text-white tracking-tight leading-[1.14]"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        {{ $title }}
                    </h1>
                    <p class="mt-4 text-sm sm:text-base text-stone-300/85 max-w-2xl mx-auto leading-relaxed">{{ $description }}</p>
                </div>
            </section>

            <article class="prose prose-stone dark:prose-invert max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
                {{ $slot }}

                @if ($updated)
                    <p><small>Terakhir diperbarui: {{ \Illuminate\Support\Carbon::parse(config('site.pages_updated_at'))->locale('id')->translatedFormat('j F Y') }}</small></p>
                @endif
            </article>
        </main>

        <footer class="py-10 bg-[#0D0C0F] text-stone-400 border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
                <x-logo variant="full" :white="true" />
                <x-public.site-links />
                <div>&copy; {{ date('Y') }} ExoInvite</div>
            </div>
        </footer>
    </div>

    {{-- These pages have no Livewire component, so Alpine is not injected automatically --}}
    @livewireScripts
@endcomponent
