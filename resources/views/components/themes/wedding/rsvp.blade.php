@props(['show', 'wishes', 'total', 'attending', 'title' => 'Kehadiran dan ucapan'])

@if ($show)
    <x-themes.wedding.section id="rsvp" :$title class="wt-rsvp">
        <p>Mohon konfirmasi kehadiran Anda, lalu tuliskan doa dan ucapan untuk kami.</p>

        <form class="wt-form" wire:submit="submitRSVP">
            <div class="wt-field">
                <label for="rsvp-name">Nama</label>
                <input id="rsvp-name" type="text" wire:model="rsvpName" autocomplete="name" maxlength="255" required>
                @error('rsvpName') <p class="wt-field__error" role="alert">{{ $message }}</p> @enderror
            </div>

            <fieldset class="wt-field">
                <legend>Apakah Anda akan hadir?</legend>
                <div class="wt-choices">
                    @foreach (\App\Domain\Invitations\Wedding\Support\Attendance::cases() as $attendance)
                        <label>
                            <input type="radio" name="rsvp-status" value="{{ $attendance->value }}" wire:model="rsvpStatus">
                            <span>{{ $attendance->label() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('rsvpStatus') <p class="wt-field__error" role="alert">{{ $message }}</p> @enderror
            </fieldset>

            <div class="wt-field" x-show="$wire.rsvpStatus === 'confirmed'">
                <label for="rsvp-guests">Jumlah tamu</label>
                <select id="rsvp-guests" wire:model="rsvpGuests">
                    @foreach (range(1, 5) as $guests)
                        <option value="{{ $guests }}">{{ $guests }} orang</option>
                    @endforeach
                </select>
                @error('rsvpGuests') <p class="wt-field__error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="wt-field">
                <label for="rsvp-message">Doa dan ucapan</label>
                <textarea id="rsvp-message" rows="4" wire:model="rsvpMessage" maxlength="1000" required></textarea>
                @error('rsvpMessage') <p class="wt-field__error" role="alert">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="wt-button wt-button--solid" wire:loading.attr="disabled" wire:target="submitRSVP">
                <span wire:loading.remove wire:target="submitRSVP">Kirim ucapan</span>
                <span wire:loading wire:target="submitRSVP">Mengirim…</span>
            </button>

            @if (session()->has('rsvp_success'))
                <p class="wt-form__success" role="status">{{ session('rsvp_success') }}</p>
            @endif
        </form>

        <p class="wt-rsvp__count">
            <span>{{ $total }} ucapan</span>
            <span>{{ $attending }} tamu akan hadir</span>
        </p>

        @if ($wishes->isEmpty())
            <p>Belum ada ucapan. Jadilah yang pertama mendoakan kedua mempelai.</p>
        @else
            <ul class="wt-wishes" tabindex="0" aria-label="Ucapan para tamu">
                @foreach ($wishes as $wish)
                    @php($attendance = \App\Domain\Invitations\Wedding\Support\Attendance::fromStored($wish->attendance_status))
                    <li wire:key="wish-{{ $wish->id }}">
                        <p class="wt-wishes__name">{{ $wish->name }}</p>
                        <p>{{ $wish->message }}</p>
                        <p class="wt-wishes__meta">
                            @if ($attendance)
                                <span>{{ $attendance->label() }}</span>
                            @endif
                            <span>{{ $wish->created_at?->locale('id')->diffForHumans() ?? 'Baru saja' }}</span>
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-themes.wedding.section>
@endif
