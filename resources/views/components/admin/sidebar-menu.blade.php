<li>
    <a wire:navigate href="{{ $href }}" class="{{ $active ? 'font-semibold text-primary bg-primary/10 hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30' : 'text-slate-400 hover:text-slate-800 dark:text-navy-200 dark:hover:text-navy-50 hover:bg-slate-300/20 dark:hover:bg-navy-300/30'}} flex justify-between p-2 space-x-2 tracking-wide transition-all rounded-lg  group">
        <div class="flex items-center space-x-2">
            <i class="{{ $active ? 'fa-regular' : 'fa-light' }} {{ $icon }}"></i>
            <span>{{ $menu }}</span>
        </div>
    </a>
</li>
