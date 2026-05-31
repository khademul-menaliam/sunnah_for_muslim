@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center justify-center px-3 py-2 rounded-xl bg-gradient-to-r from-emerald-50 to-teal-50/60 dark:from-emerald-950/30 dark:to-teal-950/10 text-emerald-700 dark:text-emerald-300 border border-emerald-100/50 dark:border-emerald-900/30 font-extrabold shadow-sm transition duration-150 ease-in-out'
            : 'inline-flex items-center justify-center px-3 py-2 rounded-xl border border-transparent font-extrabold text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-300 hover:bg-slate-55 dark:hover:bg-slate-800/40 hover:scale-[1.02] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
