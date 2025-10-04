<nav class="header print:hidden">
    <div class="relative flex w-full bg-white header-container dark:bg-navy-700 print:hidden">
        <div class="flex items-center justify-between w-full">

            {{-- Sidebar Toggle --}}
            <div class="size-7">
                <button class="sidebar-toggle cursor-pointer ml-0.5 flex size-7 flex-col justify-center space-y-1.5 text-primary outline-hidden focus:outline-hidden dark:text-primary-light/80" :class="$store.global.isSidebarExpanded && 'active'" @click="$store.global.isSidebarExpanded = !$store.global.isSidebarExpanded" >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            {{-- Header buttons --}}
            <div class="-mr-1.5 flex items-center space-x-2">

                {{-- Dark Mode --}}
                {{-- <x-admin.app-header-dark-mode/> --}}

                {{-- Notification --}}
                <x-admin.header-notif/>

            </div>
            {{-- / Header buttons --}}

        </div>
    </div>
</nav>
