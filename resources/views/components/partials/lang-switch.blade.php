@php
    /*
     | Comutatorul de limba duce la ACEEASI pagina in cealalta limba, nu la
     | homepage — altfel pierzi vizitatorul si semnalul de hreflang devine
     | inconsistent cu experienta reala.
     |
     | Numele rutei curente e prefixat cu `ru.` pe versiunea rusa; il curatam
     | ca sa aflam pagina. Pe 404 nu exista ruta, deci cadem pe `home`.
     |
     | Tot pe `home` cadem si cand ruta curenta nu e o pagina a site-ului, deci
     | nu are pereche in ambele limbi (de ex. `storage.local`, pe un /storage/...
     | inexistent): reconstruita, ar cere parametri pe care nu-i avem, iar
     | pagina 404 ar crapa (productie, 2026-08-27).
     */
    $current = Route::currentRouteName();
    $base = $current ? preg_replace('/^ru\./', '', $current) : 'home';
    if (! Route::has($base) || ! Route::has('ru.'.$base)) {
        $base = 'home';
    }
@endphp

<div {{ $attributes->class('flex items-center gap-1') }} role="group" aria-label="{{ __('site.nav.switch') }}">
    @foreach (config('energix.locales') as $locale)
        @php($active = app()->getLocale() === $locale)
        <a
            href="{{ URL::inLocale($locale, $base) }}"
            hreflang="{{ $locale }}"
            @if ($active) aria-current="true" @endif
            @class([
                'rounded-sm px-2 py-1 font-mono text-[0.65rem] tracking-[0.14em] uppercase transition-colors',
                'bg-gold/15 text-gold' => $active,
                'text-paper-dim hover:text-gold' => ! $active,
            ])
        >{{ $locale }}</a>
    @endforeach
</div>
