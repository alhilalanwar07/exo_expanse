@props(['darkLogo' => false])

<footer class="wt-footer">
    <p>Undangan digital oleh</p>
    <a href="{{ url('/') }}" target="_blank" rel="noopener">
        <img src="{{ asset('assets/svg/logo-'.($darkLogo ? 'dark' : 'light').'.svg') }}" alt="ExoInvite" loading="lazy">
    </a>
    <a class="wt-footer__cta" href="{{ url('/') }}" target="_blank" rel="noopener">Buat undangan seperti ini</a>
</footer>
