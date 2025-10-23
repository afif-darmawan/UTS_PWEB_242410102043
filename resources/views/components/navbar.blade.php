@php
    $usernameQuery = request()->query('username') ? ['username' => request()->query('username')] : [];
    $currentRoute = Route::currentRouteName();
@endphp

<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="shrink-0">
                    <span class="font-bold text-xl text-[#DF3128]">SPUD HOUSE</span>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        
                        @if ($currentRoute != 'login')
                            <a href="{{ route('dashboard', $usernameQuery) }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                                      {{ $currentRoute == 'dashboard' ? 'bg-red-50 text-[#DF3128]' : 'text-gray-600 hover:bg-red-50 hover:text-[#DF3128]' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('pengelolaan', $usernameQuery) }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                                      {{ $currentRoute == 'pengelolaan' ? 'bg-red-50 text-[#DF3128]' : 'text-gray-600 hover:bg-red-50 hover:text-[#DF3128]' }}">
                                Manajemen Menu
                            </a>
                            <a href="{{ route('profile', $usernameQuery) }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                                      {{ $currentRoute == 'profile' ? 'bg-red-50 text-[#DF3128]' : 'text-gray-600 hover:bg-red-50 hover:text-[#DF3128]' }}">
                                Profile Kasir
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    @if ($currentRoute == 'login')
                        <span class="text-sm font-medium text-gray-600">Sistem Manajemen Kasir</span>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-red-50 hover:text-[#DF3128]">
                            Logout
                        </a>
                    @endif
                </div>
            </div>

            <div class="-mr-2 flex md:hidden">
                @if ($currentRoute != 'login')
                     <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-red-50 hover:text-[#DF3128]">
                        Logout
                    </a>
                @else
                    <span class="px-3 py-2 text-sm font-medium text-gray-600">Sistem</span>
                @endif
            </div>
        </div>
    </div>
</nav>

