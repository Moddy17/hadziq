<div x-effect="if($store.global.isSearchbarActive) isShowPopper = false" x-data="usePopper({ placement: 'bottom-end', offset: 12 })" @click.outside="if(isShowPopper) isShowPopper = false" class="flex" >

    {{-- Toggle --}}
    <button x-ref="popperRef" class="relative p-0 rounded-full btn size-8 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25" @click="isShowPopper = !isShowPopper" >
        <i class="text-xl text-slate-500 dark:text-navy-100 fa-solid fa-bell"></i>

        {{-- Ping --}}
        <span class="absolute flex items-center justify-center -top-px -right-px size-3">
            <span class="absolute inline-flex w-full h-full rounded-full animate-ping bg-error opacity-80"></span>
            <span class="inline-flex rounded-full size-2 bg-error"></span>
        </span>

    </button>
    {{-- / Toggle --}}

    {{-- Content --}}
    <div :class="isShowPopper && 'show'" class="popper-root" x-ref="popperRoot" >
        <div x-data="{ activeTab: 'tabBelumBaca' }" class="popper-box mx-4 mt-1 flex max-h-[calc(100vh-6rem)] w-[calc(100vw-2rem)] flex-col rounded-lg border border-slate-150 bg-white dark:border-navy-800 dark:bg-navy-700 sm:m-0 sm:w-80" >

            {{-- Wrapper --}}
            <div class="rounded-t-lg">

                {{-- Header --}}
                <div class="flex items-center justify-between px-4 py-2">
                    <div class="flex items-center space-x-2">
                        <h3 class="font-medium tracking-wide text-slate-700 dark:text-navy-100">Pemberitahuan</h3>
                        <div class="badge h-5 rounded-full bg-primary/10 px-1.5 text-primary dark:bg-accent-light/15 dark:text-accent-light">99+</div>
                    </div>
                    <button class="btn -mr-1.5 size-7 rounded-full p-0 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25">
                        <i class="text-lg fa-light fa-gear"></i>
                    </button>
                </div>
                {{-- / Header --}}

                {{-- Tabs --}}
                <div class="flex gap-1 overflow-x-auto is-scrollbar-hidden shrink-0 bg-slate-100 dark:bg-navy-800 rounded-lg p-1.5 mx-3">

                    {{-- Semua --}}
                    <button @click="activeTab = 'tabBelumBaca'" :class="activeTab === 'tabBelumBaca' ? 'bg-primary text-white' : 'hover:text-primary'" class="flex-1 px-2 py-1 font-bold btn shrink-0" >
                        <span>Belum Baca</span>
                    </button>

                    {{-- Semua --}}
                    <button @click="activeTab = 'tabAll'" :class="activeTab === 'tabAll' ? 'bg-primary text-white' : 'hover:text-primary'" class="flex-1 px-2 py-1 font-bold btn shrink-0" >
                        <span>Semua</span>
                    </button>

                </div>
                {{-- / Tabs --}}

            </div>
            {{-- / Wrapper --}}

            {{-- Tabs Content --}}
            <div class="flex flex-col overflow-hidden">

                {{-- Semua --}}
                <div x-show="activeTab === 'tabBelumBaca'" x-transition:enter="transition-all duration-300 easy-in-out" x-transition:enter-start="opacity-0 [transform:translate3d(1rem,0,0)]" x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]" class="px-4 py-4 space-y-4 overflow-y-auto is-scrollbar-hidden" >

                    {{-- Notif Items --}}
                    <div class="flex items-center space-x-3">

                        {{-- Icon --}}
                        <div class="flex items-center justify-center rounded-lg size-10 shrink-0 bg-primary/10 dark:bg-primary-light/15">
                            <i class="fa fa-user-edit text-primary dark:text-primary-light"></i>
                        </div>

                        {{-- Wrapper --}}
                        <div>

                            {{-- Title --}}
                            <p class="font-medium text-slate-600 dark:text-navy-100">
                                User Photo Changed
                            </p>

                            {{-- Desc --}}
                            <div class="mt-1 text-xs text-slate-400 line-clamp-1 dark:text-navy-300">
                                John Doe changed his avatar photo
                            </div>

                        </div>
                        {{-- / Wrapper --}}

                    </div>
                    {{-- /Notif Items --}}

                    {{-- Notif Items --}}
                    <div class="flex items-center space-x-3">

                        {{-- Icon --}}
                        <div class="flex items-center justify-center rounded-lg size-10 shrink-0 bg-primary/10 dark:bg-primary-light/15">
                            <i class="fa fa-user-edit text-primary dark:text-primary-light"></i>
                        </div>

                        {{-- Wrapper --}}
                        <div>

                            {{-- Title --}}
                            <p class="font-medium text-slate-600 dark:text-navy-100">
                            User Photo Changed
                            </p>

                            {{-- Desc --}}
                            <div class="mt-1 text-xs text-slate-400 line-clamp-1 dark:text-navy-300">
                            John Doe changed his avatar photo
                            </div>

                        </div>
                        {{-- / Wrapper --}}

                    </div>
                    {{-- /Notif Items --}}

                </div>
                {{-- / Semua --}}

                {{-- Semua --}}
                <div x-show="activeTab === 'tabAll'" x-transition:enter="transition-all duration-300 easy-in-out" x-transition:enter-start="opacity-0 [transform:translate3d(1rem,0,0)]" x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]" class="px-4 py-4 space-y-4 overflow-y-auto is-scrollbar-hidden" >
                    <div class="flex items-center space-x-3">

                        {{-- Icon --}}
                        <div class="flex items-center justify-center rounded-lg size-10 shrink-0 bg-primary/10 dark:bg-primary-light/15">
                            <i class="fa fa-user-edit text-primary dark:text-primary-light"></i>
                        </div>
                        <div>

                            {{-- Title --}}
                            <p class="font-medium text-slate-600 dark:text-navy-100">
                            User Photo Changed
                            </p>

                            {{-- Desc --}}
                            <div class="mt-1 text-xs text-slate-400 line-clamp-1 dark:text-navy-300">
                            John Doe changed his avatar photo
                            </div>

                        </div>

                    </div>
                </div>
                {{-- / Semua --}}

            </div>
            {{-- / Tabs Content --}}

        </div>
    </div>
    {{-- / Content --}}

</div>
