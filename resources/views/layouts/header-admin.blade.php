<header class="bg-white border-b border-konter-border">
    <div class="px-6 py-4 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold text-konter-text">@yield('header', 'Admin')</h1>
            <p class="text-sm text-konter-muted">@yield('subheader')</p>
        </div>

        <div class="flex items-center gap-2">
            @yield('top_actions')
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-button variant="secondary" type="submit">Logout</x-button>
            </form>
        </div>
    </div>
</header>
