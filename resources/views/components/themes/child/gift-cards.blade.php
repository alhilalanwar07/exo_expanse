@props(['accounts'])

@php
    $validAccounts = collect($accounts ?? [])->filter(fn ($a) => is_array($a) && (! empty($a['bank']) || ! empty($a['account_number'])))->values();
@endphp

@if($validAccounts->isNotEmpty())
<div class="space-y-3">
    @foreach($validAccounts as $index => $account)
        <div
            x-data="{
                copied: false,
                copyNum(text) {
                    if (!text) return;
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text);
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.left = '-9999px';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                    }
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                }
            }"
            class="rounded-2xl p-5 border shadow-sm relative overflow-hidden"
            style="background: var(--theme-surface); border-color: var(--theme-border);"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider mb-2"
                          style="background: var(--theme-primary-soft); color: var(--theme-primary);">
                        {{ $account['bank'] ?? 'Transfer Bank' }}
                    </span>
                    <div class="text-lg font-bold tracking-wider tabular-nums break-all"
                         style="color: var(--theme-heading);">
                        {{ $account['account_number'] ?? '-' }}
                    </div>
                    @if(! empty($account['account_name']))
                        <div class="text-xs mt-1" style="color: var(--theme-muted);">
                            a.n. {{ $account['account_name'] }}
                        </div>
                    @endif
                </div>
                @if(! empty($account['account_number']))
                    <button
                        type="button"
                        @click="copyNum(@js((string) $account['account_number']))"
                        class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-semibold text-white transition-all active:scale-95 shadow-sm"
                        style="background: var(--theme-primary);"
                    >
                        <span x-show="!copied">Salin</span>
                        <span x-show="copied" x-cloak>✓ Tersalin</span>
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endif
