@props(['activeRoute' => request()->route()->getName() ?? request()->path()])

<aside id="application-sidebar" 
       class="fixed inset-y-0 left-0 z-50 w-72 bg-white/80 backdrop-blur-xl border-r border-gray-200 flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] transition-transform duration-300 ease-out lg:translate-x-0 -translate-x-full lg:static lg:inset-0">
    
    <!-- Sidebar Header / Logo -->
    <div class="h-16 lg:h-20 flex items-center px-6 lg:px-8 border-b border-gray-100/80">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center shadow-xl shadow-indigo-500/20 transform hover:scale-105 transition-transform">
                <svg class="w-6 h-6 text-white drop-shadow-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <span class="font-extrabold text-xl tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-indigo-900">App Name</span>
        </div>
        <!-- Close button for mobile inside sidebar -->
        <button onclick="toggleSidebar()" class="lg:hidden ml-auto text-gray-400 hover:text-gray-600 bg-gray-50 hover:bg-gray-100 p-2 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1 custom-scrollbar">
        
        <!-- Dashboard Link -->
        @php
            $isDashboard = $activeRoute === 'dashboard' || $activeRoute === 'dashboard';
        @endphp
        <a href="/dashboard" class="group flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-200 {{ $isDashboard ? 'bg-indigo-50/80 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-gray-50' }}">
            <div class="flex items-center justify-center w-8 h-8 rounded-xl {{ $isDashboard ? 'bg-white text-indigo-600 shadow-sm shadow-indigo-100 ring-1 ring-indigo-50' : 'bg-transparent text-slate-400 group-hover:text-indigo-500 group-hover:bg-white group-hover:shadow-sm' }} transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </div>
            <span class="font-medium {{ $isDashboard ? 'font-semibold' : '' }}">Dashboard</span>
        </a>

        <!-- Projects Link -->
        @php
            $isProjects = $activeRoute === 'projects';
        @endphp
        <a href="#" class="group flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-200 {{ $isProjects ? 'bg-indigo-50/80 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-gray-50' }}">
            <div class="flex items-center justify-center w-8 h-8 rounded-xl {{ $isProjects ? 'bg-white text-indigo-600 shadow-sm shadow-indigo-100 ring-1 ring-indigo-50' : 'bg-transparent text-slate-400 group-hover:text-indigo-500 group-hover:bg-white group-hover:shadow-sm' }} transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
            </div>
            <span class="font-medium {{ $isProjects ? 'font-semibold' : '' }}">Projects</span>
        </a>

        <!-- Analytics Link -->
        @php
            $isAnalytics = $activeRoute === 'analytics';
        @endphp
        <a href="#" class="group flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-200 {{ $isAnalytics ? 'bg-indigo-50/80 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-gray-50' }}">
            <div class="flex items-center justify-center w-8 h-8 rounded-xl {{ $isAnalytics ? 'bg-white text-indigo-600 shadow-sm shadow-indigo-100 ring-1 ring-indigo-50' : 'bg-transparent text-slate-400 group-hover:text-indigo-500 group-hover:bg-white group-hover:shadow-sm' }} transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <span class="font-medium {{ $isAnalytics ? 'font-semibold' : '' }}">Analytics</span>
        </a>

        <!-- Team Link -->
        @php
            $isTeam = $activeRoute === 'team';
        @endphp
        <a href="#" class="group flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-200 {{ $isTeam ? 'bg-indigo-50/80 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-gray-50' }}">
            <div class="flex items-center justify-center w-8 h-8 rounded-xl {{ $isTeam ? 'bg-white text-indigo-600 shadow-sm shadow-indigo-100 ring-1 ring-indigo-50' : 'bg-transparent text-slate-400 group-hover:text-indigo-500 group-hover:bg-white group-hover:shadow-sm' }} transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <span class="font-medium {{ $isTeam ? 'font-semibold' : '' }}">Team</span>
        </a>

        <div class="pt-4 pb-2">
            <div class="px-4 text-xs font-semibold tracking-wider text-slate-400 uppercase">Settings</div>
        </div>

        <!-- Settings Link -->
        @php
            $isSettings = $activeRoute === 'settings';
        @endphp
        <a href="#" class="group flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-200 {{ $isSettings ? 'bg-indigo-50/80 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-gray-50' }}">
            <div class="flex items-center justify-center w-8 h-8 rounded-xl {{ $isSettings ? 'bg-white text-indigo-600 shadow-sm shadow-indigo-100 ring-1 ring-indigo-50' : 'bg-transparent text-slate-400 group-hover:text-indigo-500 group-hover:bg-white group-hover:shadow-sm' }} transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <span class="font-medium {{ $isSettings ? 'font-semibold' : '' }}">Settings</span>
        </a>

    </nav>

    <!-- User Profile Footer -->
    <div class="p-4 border-t border-gray-100/80 bg-slate-50/50 backdrop-blur-md">
        <div class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white hover:shadow-sm transition-all cursor-pointer border border-transparent hover:border-gray-100">
            <img src="https://ui-avatars.com/api/?name=Admin+User&background=6366f1&color=fff" alt="User avatar" class="w-10 h-10 rounded-full shadow-sm ring-2 ring-white">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-slate-800 truncate">Admin User</p>
                <p class="text-xs font-medium text-slate-500 truncate">admin@example.com</p>
            </div>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </div>
    </div>
    
    <style>
        /* Custom scrollbar for sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background: #94a3b8;
        }
    </style>
</aside>
