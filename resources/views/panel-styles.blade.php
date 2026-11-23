<style @if ($nonce = Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
.fi-no {
    inset: 1rem 0.5rem;
}

/* --------------------------------------------------------------------------
 | Sidebar shell
 * -------------------------------------------------------------------------- */

@media (min-width: 1024px) {
    .fi-sidebar.fi-sidebar-open,
    .fi-body.fi-body-has-sidebar-collapsible-on-desktop
        .fi-sidebar:not(.fi-sidebar-open) {
        background-color: var(--color-white);
        border-inline-end: 1px solid var(--gray-200);
    }

    .dark .fi-sidebar.fi-sidebar-open,
    .dark
        .fi-body.fi-body-has-sidebar-collapsible-on-desktop
        .fi-sidebar:not(.fi-sidebar-open) {
        background-color: var(--color-gray-900);
        border-inline-end-color: var(--gray-700);
    }

    .fi-sidebar.fi-sidebar-open {
        box-shadow: -10px 0 40px -28px
            color-mix(in oklab, var(--gray-900) 14%, transparent);
    }

    .dark .fi-sidebar.fi-sidebar-open {
        box-shadow: -10px 0 40px -28px
            color-mix(in oklab, black 45%, transparent);
    }

    /* The replacement collapse control is rendered in the sidebar footer. */
    .fi-topbar-collapse-sidebar-btn-ctn {
        display: none;
    }
}

.fi-sidebar-nav {
    gap: 0.75rem;
    padding-block: 1rem 0.5rem;
    padding-inline: 0.75rem;
}

.fi-sidebar-nav-groups {
    gap: 0;
}

@media (min-width: 1024px) {
    .fi-main-sidebar:not(.fi-sidebar-open) .fi-sidebar-nav {
        padding-inline: 0.5rem;
        scrollbar-gutter: auto;
    }

    .fi-main-sidebar:not(.fi-sidebar-open) .fi-sidebar-nav-groups {
        width: 100%;
        margin-inline: 0;
    }

    .fi-main-sidebar:not(.fi-sidebar-open) .fi-sidebar-item-btn,
    .fi-main-sidebar:not(.fi-sidebar-open)
        .fi-sidebar-group-dropdown-trigger-btn,
    .fi-main-sidebar:not(.fi-sidebar-open) .admin-sidebar-collapse-btn {
        width: 2.5rem;
        min-height: 2.5rem;
        margin-inline: auto;
        padding: 0;
        flex: none;
        justify-content: center;
        gap: 0;
    }

    .fi-main-sidebar:not(.fi-sidebar-open) .admin-sidebar-collapse-ctn {
        padding-inline: 0.5rem;
    }
}

.fi-sidebar-nav-groups > .fi-sidebar-group + .fi-sidebar-group {
    margin-block-start: 0.5rem;
    padding-block-start: 0.5rem;
    border-block-start: 1px solid
        color-mix(in oklab, var(--gray-200) 42%, transparent);
}

.dark .fi-sidebar-nav-groups > .fi-sidebar-group + .fi-sidebar-group {
    border-block-start-color: color-mix(
        in oklab,
        var(--gray-700) 38%,
        transparent
    );
}

/* --------------------------------------------------------------------------
 | Sidebar search
 * -------------------------------------------------------------------------- */

.admin-sidebar-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    margin: -1px;
    padding: 0;
    overflow: hidden;
    clip-path: inset(50%);
    white-space: nowrap;
    border: 0;
}

.admin-sidebar-nav-search-ctn {
    margin-block-end: 0.25rem;
}

.admin-sidebar-nav-search-field {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 0.625rem;
    border: 1px solid var(--gray-200);
    background-color: var(--gray-50);
    padding-inline: 0.625rem;
    padding-block: 0.5rem;
    transition:
        border-color 150ms ease,
        background-color 150ms ease,
        box-shadow 150ms ease;
}

.dark .admin-sidebar-nav-search-field {
    border-color: var(--gray-700);
    background-color: color-mix(in oklab, white 4%, transparent);
}

.admin-sidebar-nav-search-field:focus-within {
    border-color: color-mix(in oklab, var(--primary-500) 55%, var(--gray-300));
    background-color: var(--color-white);
    box-shadow: 0 0 0 3px
        color-mix(in oklab, var(--primary-500) 18%, transparent);
}

.dark .admin-sidebar-nav-search-field:focus-within {
    border-color: color-mix(in oklab, var(--primary-500) 45%, var(--gray-600));
    background-color: color-mix(in oklab, white 6%, transparent);
}

.admin-sidebar-nav-search-icon {
    color: var(--gray-400);
}

.admin-sidebar-nav-search-input {
    min-width: 0;
    flex: 1;
    border: 0;
    background: transparent;
    font-size: 0.8125rem;
    line-height: 1.25rem;
    color: var(--gray-700);
    outline: none;
}

.dark .admin-sidebar-nav-search-input {
    color: var(--gray-200);
}

.admin-sidebar-nav-search-input::placeholder {
    color: var(--gray-400);
}

.admin-sidebar-nav-search-input::-webkit-search-cancel-button {
    display: none;
}

.admin-sidebar-nav-search-clear {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.375rem;
    color: var(--gray-400);
    outline: none;
    transition: color 150ms ease;
}

.admin-sidebar-nav-search-clear:hover {
    color: var(--gray-600);
}

.dark .admin-sidebar-nav-search-clear:hover {
    color: var(--gray-200);
}

.fi-sidebar-open .admin-sidebar-group--filter-hidden,
.fi-sidebar-open .admin-sidebar-item--filter-hidden {
    display: none !important;
}

.fi-sidebar-open
    .admin-sidebar-is-filtering
    .admin-sidebar-group--filter-open
    .fi-sidebar-group-items {
    display: flex !important;
}

/* --------------------------------------------------------------------------
 | Navigation groups and items
 * -------------------------------------------------------------------------- */

.fi-sidebar-group-label {
    flex: 1 1 auto;
    min-width: 0;
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--gray-400);
    padding-inline: 0.5rem;
    line-height: 1.25rem;
}

.fi-sidebar-group-btn {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 0.375rem;
    width: 100%;
    padding-block: 0.25rem;
    min-height: 1.75rem;
}

.fi-sidebar-group-collapse-btn {
    position: relative;
    z-index: 2;
    flex-shrink: 0;
    margin: 0 !important;
    margin-inline-start: auto !important;
    width: 2rem;
    height: 2rem;
}

.fi-sidebar-group-collapse-btn .fi-icon {
    width: 1.25rem !important;
    height: 1.25rem !important;
    color: var(--gray-500);
}

.dark .fi-sidebar-group-collapse-btn .fi-icon {
    color: var(--gray-400);
}

.fi-sidebar-item-btn {
    border-radius: 0.625rem;
    padding-block: 0.5rem;
    padding-inline: 0.625rem;
    transition:
        background-color 150ms ease,
        color 150ms ease,
        box-shadow 150ms ease;
}

.fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover {
    background-color: var(--gray-50);
}

.dark .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover {
    background-color: color-mix(in oklab, white 5%, transparent);
}

.fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
    background-color: var(--primary-50);
}

.dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
    background-color: color-mix(
        in oklab,
        var(--primary-500) 14%,
        var(--color-gray-900)
    );
}

.fi-sidebar-item.fi-active > .fi-sidebar-item-btn::after {
    content: '';
    position: absolute;
    top: 50%;
    inset-inline-end: 0.5rem;
    width: 2px;
    height: 1.125rem;
    border-radius: 9999px;
    background: linear-gradient(
        180deg,
        var(--primary-400) 0%,
        var(--primary-500) 48%,
        var(--primary-600) 100%
    );
    box-shadow: 0 0 6px color-mix(in oklab, var(--primary-500) 35%, transparent);
    transform: translateY(-50%);
    pointer-events: none;
}

.fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
    color: var(--primary-600);
}

.dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
    color: var(--primary-400);
}

.fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
    color: var(--primary-700);
    font-weight: 600;
}

.dark
    .fi-sidebar-item.fi-active
    > .fi-sidebar-item-btn
    > .fi-sidebar-item-label {
    color: var(--primary-400);
}

/* --------------------------------------------------------------------------
 | Sidebar footer collapse control
 * -------------------------------------------------------------------------- */

.admin-sidebar-nav-search-ctn svg {
    width: 1rem;
    height: 1rem;
    flex-shrink: 0;
}

.admin-sidebar-collapse-ctn {
    display: none;
    flex-shrink: 0;
    margin-top: auto;
    padding: 0.75rem;
    border-top: 1px solid var(--gray-200);
}

@media (min-width: 1024px) {
    .admin-sidebar-collapse-ctn {
        display: block;
    }
}

.admin-sidebar-collapse-content,
.admin-sidebar-expand-content {
    display: flex;
    width: 100%;
    align-items: center;
}

.admin-sidebar-collapse-content {
    gap: 0.5rem;
}

.admin-sidebar-expand-content {
    justify-content: center;
}

.admin-sidebar-collapse-content svg,
.admin-sidebar-expand-content svg {
    width: 1.25rem;
    height: 1.25rem;
    flex-shrink: 0;
}

.admin-sidebar-collapse-label {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dark .admin-sidebar-collapse-ctn {
    border-top-color: var(--gray-700);
}

.admin-sidebar-collapse-btn {
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border-radius: 0.625rem;
    padding: 0.5rem 0.75rem;
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--gray-500);
    outline: none;
    transition:
        background-color 150ms ease,
        color 150ms ease;
}

.admin-sidebar-collapse-btn:hover {
    background-color: var(--gray-50);
    color: var(--gray-700);
}

.dark .admin-sidebar-collapse-btn:hover {
    background-color: color-mix(in oklab, white 5%, transparent);
    color: var(--gray-200);
}

.admin-sidebar-nav-search-clear:focus-visible,
.admin-sidebar-collapse-btn:focus-visible {
    outline: 2px solid var(--primary-500);
    outline-offset: 2px;
}

@media (min-width: 1024px) {
    .fi-main-sidebar:not(.fi-sidebar-open)
        .fi-sidebar-item.fi-active
        > .fi-sidebar-item-btn::after {
        inset-inline-end: 0;
    }

    .fi-main-sidebar:not(.fi-sidebar-open)
        .fi-sidebar-group.fi-active
        .fi-sidebar-group-dropdown-trigger-btn {
        background-color: var(--primary-50);
    }

    .dark
        .fi-main-sidebar:not(.fi-sidebar-open)
        .fi-sidebar-group.fi-active
        .fi-sidebar-group-dropdown-trigger-btn {
        background-color: color-mix(
            in oklab,
            var(--primary-500) 14%,
            var(--color-gray-900)
        );
    }
}

.fi-sidebar:not(.fi-sidebar-open) .admin-sidebar-collapse-label {
    display: none;
}

/* --------------------------------------------------------------------------
 | Prominent state field
 * -------------------------------------------------------------------------- */

.admin-state-toggle input[type='checkbox'],
.admin-state-toggle button[role='switch'] {
    transform: scale(1.2);
    transform-origin: center;
}

.admin-state-toggle .fi-fo-field-wrp-label {
    font-weight: 600;
}
</style>
