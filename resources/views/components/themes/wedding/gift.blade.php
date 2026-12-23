@props(['gift', 'title' => 'Tanda kasih', 'deep' => false])

@if ($gift->enabled)
    <x-themes.wedding.section id="gift" :$title :$deep class="wt-gift">
        <p>Doa restu Anda adalah karunia yang sangat berarti bagi kami. Bila ingin memberi tanda kasih, Anda dapat mengirimkannya lewat pilihan di bawah ini.</p>

        @foreach ($gift->accounts as $account)
            <article class="wt-card wt-account" wire:key="account-{{ $loop->index }}">
                @if ($account->logoUrl)
                    <img class="wt-account__logo" src="{{ $account->logoUrl }}" alt="{{ $account->bank }}" loading="lazy">
                @else
                    @php($brand = $account->brand())
                    <p class="wt-account__brand" style="background:{{ $brand->background }};color:{{ $brand->foreground }}">{{ $brand->label }}</p>
                @endif

                @if ($account->number !== '')
                    <p class="wt-account__number">{{ $account->groupedNumber() }}</p>
                @endif
                <p>a.n. {{ $account->holder }}</p>

                @if ($account->number !== '')
                    <button type="button" class="wt-button"
                        x-on:click="copy(@js($account->plainNumber()), 'Nomor rekening tersalin')">
                        <x-themes.wedding.icon name="copy" />
                        Salin nomor
                    </button>
                @endif
            </article>
        @endforeach

        @if ($gift->address !== '')
            <article class="wt-card">
                <h3 class="wt-card__title">Kirim kado</h3>
                <p><strong>{{ $gift->recipient }}</strong><br>{{ $gift->address }}</p>
                <button type="button" class="wt-button" x-on:click="copy(@js($gift->address), 'Alamat tersalin')">
                    <x-themes.wedding.icon name="copy" />
                    Salin alamat
                </button>
            </article>
        @endif
    </x-themes.wedding.section>
@endif
