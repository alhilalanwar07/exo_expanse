{{--
    Clearly labelled delete button that asks for confirmation first.
    The confirmation modal lives in the Builder root and calls the Livewire
    method with the given params only after the user confirms.
--}}
@props([
    'method',
    'params' => [],
    'title' => 'Hapus foto ini?',
    'message' => 'Foto yang dihapus tidak bisa dikembalikan.',
    'image' => null,
    'label' => 'Hapus',
    'compact' => false,
])

<button type="button"
    x-on:click.stop="$dispatch('confirm-delete', @js(['method' => $method, 'params' => array_values($params), 'title' => $title, 'message' => $message, 'image' => $image]))"
    title="{{ $label }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center gap-1.5 font-semibold rounded-lg border border-red-200 bg-white text-red-600 shadow-sm hover:bg-red-50 hover:border-red-300 dark:bg-slate-800 dark:border-red-900/60 dark:text-red-400 dark:hover:bg-red-900/30 transition-colors cursor-pointer',
        'px-2 py-1 text-[11px]' => $compact,
        'px-3 py-1.5 text-xs' => ! $compact,
    ]) }}>
    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
    <span>{{ $label }}</span>
</button>
