<nav class="flex flex-col w-64 h-screen bg-white border-r border-gray-200 space-y-2 p-6">
    <div class="mt-4 mb-6 flex justify-start items-center">
        <a href="{{ route('dashboard') }}">
            <x-application-logo class="w-10 h-10" />
        </a>
        <span class="ml-2">Aquacentinel</span>
    </div>

    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>

    <x-nav-link :href="route('boya.index')" :active="request()->routeIs('boya.*')">
        {{ __('Mis boyas') }}
    </x-nav-link>

    <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
        {{ __('Profile') }}
    </x-nav-link>

</nav>
