<footer class="px-[var(--margin-x)] py-3 bg-white dark:bg-navy-700 border-t border-slate-150 dark:border-navy-600 mt-auto">
    <div class="flex items-center justify-center lg:justify-between">
        <p class="text-xs tracking-wide text-slate-500 dark:text-navy-100">
            &copy;{{ date('Y') }}
            <a wire:navigate href="/" class="font-bold text-primary hover:text-primary-focus" >
                {{ config('app.name')}}
            </a>
        </p>
    </div>
</footer>
