<div
    class="admin-sidebar-nav-search-ctn"
    x-data="adminSidebarNavSearch()"
    x-show="$store.sidebar.isOpen"
    x-cloak
    @keydown.window.ctrl.k.prevent="$refs.searchInput?.focus()"
    @keydown.window.meta.k.prevent="$refs.searchInput?.focus()"
>
    <label class="admin-sidebar-sr-only" for="admin-sidebar-nav-search">
        {{ __('filament-kit::navigation.search') }}
    </label>

    <div class="admin-sidebar-nav-search-field">
        <span class="admin-sidebar-nav-search-icon" aria-hidden="true">
            {{ \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::OutlinedMagnifyingGlass,
                size: \Filament\Support\Enums\IconSize::Small,
            ) }}
        </span>

        <input
            id="admin-sidebar-nav-search"
            type="search"
            x-ref="searchInput"
            x-model="query"
            x-on:input="apply()"
            x-on:keydown.escape.prevent="clear()"
            placeholder="{{ __('filament-kit::navigation.search_placeholder') }}"
            autocomplete="off"
            spellcheck="false"
            class="admin-sidebar-nav-search-input"
        >

        <button
            type="button"
            class="admin-sidebar-nav-search-clear"
            x-show="query.length > 0"
            x-on:click="clear()"
            x-cloak
            title="{{ __('filament-kit::navigation.clear_search') }}"
        >
            <span class="admin-sidebar-sr-only">{{ __('filament-kit::navigation.clear_search') }}</span>
            {{ \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::OutlinedXMark,
                size: \Filament\Support\Enums\IconSize::Small,
            ) }}
        </button>
    </div>
</div>
