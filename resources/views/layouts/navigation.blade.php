<nav x-data="{ open: false }" class="app-topbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 whitespace-nowrap">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#1c2b24] text-[#b8f06a] text-xs font-bold">M</span>
                        <span class="text-sm font-bold tracking-[.14em] text-[#121816]">SPK MARCOS</span>
                    </a>
                </div>

                <div class="hidden sm:ms-8 sm:flex items-center gap-1 text-sm">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Beranda') }}
                    </x-nav-link>
                    <x-nav-link :href="route('user.weighting.index')" :active="request()->routeIs('user.weighting*')">
                        {{ __('Atur Prioritas') }}
                    </x-nav-link>
                    <x-nav-link :href="route('comparison.index')" :active="request()->routeIs('comparison.*')">
                        {{ __('Pilih HP') }}
                    </x-nav-link>

                    @if (Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.criteria.index')" :active="request()->routeIs('admin.criteria*')">
                            {{ __('Kriteria') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.sub-criteria.index', \App\Models\Criterion::orderBy('sort_order')->first()?->id ?? 1)" :active="request()->routeIs('admin.sub-criteria*')">
                            {{ __('Subkriteria') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.alternatives.index')" :active="request()->routeIs('admin.alternatives*')">
                            {{ __('Alternatif') }}
                        </x-nav-link>
                        <!-- kuesioner dihapus dari menu -->
                        <x-nav-link :href="route('admin.calculations.index')" :active="request()->routeIs('admin.calculations*')">
                            {{ __('Riwayat') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('user.alternatives.index')" :active="request()->routeIs('user.alternatives*')">
                            {{ __('Daftar HP') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-4">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-[var(--line)] text-sm leading-4 font-medium rounded-xl text-[#4c5652] bg-white hover:text-[#121816] hover:bg-[#eef3e8]">
                            <div>{{ Auth::user()->name }} <span class="text-xs text-gray-400">({{ Auth::user()->role }})</span></div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profil') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                {{ __('Keluar') }}
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-[#4c5652] hover:bg-[#eef3e8]">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[var(--line)] bg-white">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Beranda') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('user.weighting.index')" :active="request()->routeIs('user.weighting*')">{{ __('Atur Prioritas') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('comparison.index')" :active="request()->routeIs('comparison.*')">{{ __('Pilih HP') }}</x-responsive-nav-link>
            @if (Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.criteria.index')">{{ __('Kriteria') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.alternatives.index')">{{ __('Alternatif') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.calculations.index')">{{ __('Riwayat') }}</x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('user.alternatives.index')">{{ __('Daftar HP') }}</x-responsive-nav-link>
            @endif
        </div>
        <div class="pt-4 pb-3 border-t border-[var(--line)]">
            <div class="px-4">
                <div class="font-semibold text-base text-[#121816]">{{ Auth::user()->name }}</div>
                <div class="text-sm text-[#66716c]">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profil') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full ps-3 pe-4 py-2.5 rounded-lg text-start text-sm font-medium text-[#4c5652] hover:text-[#121816] hover:bg-[#eef3e8]">
                        {{ __('Keluar') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
