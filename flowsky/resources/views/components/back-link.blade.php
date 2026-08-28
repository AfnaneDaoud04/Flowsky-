@props(['fallback' => null])

<a href="{{ $fallback ?? url()->previous() }}"
   onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }"
   class="inline-flex items-center gap-1.5 text-sm text-slate-500 dark:text-slate-400 hover:text-brand dark:hover:text-brand mb-4 transition-colors">
    <i class="ti ti-arrow-left"></i>
    Retour
</a>