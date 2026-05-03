<nav class="bg-white border-r border-slate-200 w-64 lg:w-[280px] flex-col flex fixed lg:static inset-y-0 left-0 z-50 transform lg:transform-none transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none" 
     :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
    
    <div class="h-full flex flex-col">
        <!-- Logo Header -->
        <div class="h-[72px] flex items-center px-6 border-b border-slate-100 flex-shrink-0">
            <a href="{{ route('chat.index') }}" class="flex items-center gap-3 w-full">
                <x-application-logo class="block h-9 w-9 fill-current text-indigo-600" />
                <span class="font-extrabold text-xl tracking-tight text-slate-800">RandomChat</span>
            </a>
            <!-- Mobile Close Button -->
            <button @click="sidebarOpen = false" class="lg:hidden p-2 -mr-2 text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <div class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">

            <a href="{{ route('chat.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold text-[15px] {{ request()->routeIs('chat.index') ? 'bg-indigo-50 text-indigo-700 preview-border border border-indigo-100/50' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }}">
                <svg class="w-[22px] h-[22px] {{ request()->routeIs('chat.index') ? 'text-indigo-600' : 'text-slate-400 relative top-[1px]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                Random Chat
            </a>
        </div>

        <!-- Footer / Legal Links -->
        <div class="px-6 py-5 border-t border-slate-100 flex flex-col gap-3">
            <a href="{{ route('privacy') }}" class="text-[13px] text-slate-500 hover:text-indigo-600 font-medium transition-colors flex items-center gap-2"><div class="w-1 h-1 rounded-full bg-slate-300"></div> Privacy Policy</a>
            <a href="{{ route('terms') }}" class="text-[13px] text-slate-500 hover:text-indigo-600 font-medium transition-colors flex items-center gap-2"><div class="w-1 h-1 rounded-full bg-slate-300"></div> Terms & Conditions</a>
        </div>

        <!-- User Profile Dropdown / Logout -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            <div x-data="{ userMenuOpen: false }" class="relative">
                <button @click="userMenuOpen = !userMenuOpen" @click.away="userMenuOpen = false" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white hover:shadow-sm transition-all border border-transparent hover:border-slate-200">
                    <div class="flex items-center gap-3 w-full overflow-hidden">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 text-white flex items-center justify-center font-bold text-sm tracking-wider shadow-sm flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="flex flex-col items-start truncate flex-1">
                            <span class="text-sm font-bold text-slate-800 truncate w-full text-left">{{ Auth::user()->name }}</span>
                            <span class="text-xs text-slate-500 truncate w-full flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-emerald-500 border border-white"></div>Online</span>
                        </div>
                    </div>
                </button>

                <!-- Dropdown -->
                <div x-show="userMenuOpen" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     class="absolute bottom-full mb-3 w-full left-0 bg-white rounded-xl shadow-xl border border-slate-100 p-1.5 z-50" style="display: none;">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-sm text-slate-700 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg transition-colors font-medium">
                        <svg class="w-[18px] h-[18px] text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profile Settings
                    </a>
                    <div class="h-px bg-slate-100 my-1 mx-2"></div>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 text-sm text-rose-600 hover:bg-rose-50 rounded-lg transition-colors font-medium">
                            <svg class="w-[18px] h-[18px] text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
