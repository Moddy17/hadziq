<div class="sidebar-panel">
    <div class="flex flex-col h-full border-r grow bg-white dark:bg-navy-750 border-slate-150 dark:border-navy-600">
        <div class="flex items-center justify-between w-full px-6 h-18">

            {{-- Logo --}}
            <div class="flex items-center">
                <div class="mr-2 avatar size-9 flex">
                    <div class="rounded-full is-initial">
                        <img src="{{ asset('images/logos/logo-dark.png') }}" class="size-6" alt="logo"/>
                    </div>
                </div>
                <p class="text-2xl font-black tracking-wider line-clamp-1 text-slate-800 dark:text-navy-50">
                    {{ config('app.name') }}
                </p>
            </div>

            {{-- Sidebar Toggle --}}
            <button @click="$store.global.isSidebarExpanded = false" class="p-0 rounded-full lg:hidden btn size-7 text-primary hover:bg-navy-300/20 focus:bg-navy-300/20 active:bg-navy-300/25" >
                <i class="text-lg fa-regular fa-angles-left"></i>
            </button>

        </div>
        <div class="flex h-[calc(100%-4.5rem)] grow flex-col">
            <div class="overflow-y-auto is-scrollbar-hidden grow">
                <div class="mt-2">
                    <ul class="space-y-1.5 px-6 pt-1 font-inter text-xs-plus font-medium">

                        {{-- Dashboard --}}
                        <x-admin.sidebar-menu
                            menu="Dashboard"
                            icon="fa-home-alt"
                            href="{{ route('dashboard') }}"
                            active="{{ request()->routeIs('dashboard') }}"
                        />

                    </ul>
                </div>
            </div>
            <div class="px-6 py-4">
                <ul class="space-y-1.5 font-inter text-xs-plus font-medium">

                    {{-- Settings --}}
                    <x-admin.sidebar-menu
                        menu="Bantuan"
                        icon="fa-question-circle"
                        href=""
                        active=""
                    />

                    {{-- Settings --}}
                    <x-admin.sidebar-menu
                        menu="Pengaturan"
                        icon="fa-gear"
                        href=""
                        active=""
                    />

                </ul>
            </div>
        </div>
    </div>
</div>
