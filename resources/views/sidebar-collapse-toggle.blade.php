@php
    $isRtl = __('filament-panels::layout.direction') === 'rtl';
    $isCollapsible = filament()->isSidebarCollapsibleOnDesktop() || filament()->isSidebarFullyCollapsibleOnDesktop();
    $collapseIcon = $isRtl
        ? \Filament\Support\Icons\Heroicon::OutlinedChevronRight
        : \Filament\Support\Icons\Heroicon::OutlinedChevronLeft;
    $expandIcon = $isRtl
        ? \Filament\Support\Icons\Heroicon::OutlinedChevronLeft
        : \Filament\Support\Icons\Heroicon::OutlinedChevronRight;
@endphp

@if ($isCollapsible)
    <div class="admin-sidebar-collapse-ctn">
        <button
            type="button"
            class="admin-sidebar-collapse-btn"
            x-data="{}"
            aria-controls="fi-main-sidebar"
            x-bind:aria-expanded="$store.sidebar.isOpen"
            x-bind:aria-label="$store.sidebar.isOpen ? @js(__('filament-panels::layout.actions.sidebar.collapse.label')) : @js(__('filament-panels::layout.actions.sidebar.expand.label'))"
            x-bind:title="$store.sidebar.isOpen ? @js(__('filament-panels::layout.actions.sidebar.collapse.label')) : @js(__('filament-panels::layout.actions.sidebar.expand.label'))"
            x-on:click="$store.sidebar.isOpen ? $store.sidebar.close() : $store.sidebar.open()"
        >
            <span
                x-show="$store.sidebar.isOpen"
                x-cloak
                class="admin-sidebar-collapse-content"
            >
                {{ \Filament\Support\generate_icon_html(
                    $collapseIcon,
                    size: \Filament\Support\Enums\IconSize::Medium,
                ) }}

                <span class="admin-sidebar-collapse-label">
                    {{ __('filament-panels::layout.actions.sidebar.collapse.label') }}
                </span>
            </span>

            <span
                x-show="! $store.sidebar.isOpen"
                x-cloak
                class="admin-sidebar-expand-content"
            >
                {{ \Filament\Support\generate_icon_html(
                    $expandIcon,
                    size: \Filament\Support\Enums\IconSize::Medium,
                ) }}
            </span>
        </button>
    </div>
@endif
