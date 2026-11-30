
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="orange">
            <a
                href="{{ route('home') }}"
                class="logo d-flex align-items-center gap-2"
                style="padding: 8px 0;"
            >
                <img
                    src="{{ asset('images/logo-pertamina.png') }}"
                    alt="Logo Inventory LPG"
                    style="height: 100px; width: auto; object-fit: contain;"
                >
            </a>

            <div class="nav-toggle">
                <button
                    class="btn btn-toggle toggle-sidebar"
                    type="button"
                    aria-label="Toggle sidebar"
                >
                    <i class="gg-menu-right"></i>
                </button>

                <button
                    class="btn btn-toggle sidenav-toggler"
                    type="button"
                    aria-label="Toggle navigation"
                >
                    <i class="gg-menu-left"></i>
                </button>
            </div>

            <button
                class="topbar-toggler more"
                type="button"
                aria-label="More options"
            >
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                @foreach ($links as $index => $link)
                    @php
                        $dropdownId = 'sidebar-menu-' . $index;

                        $isActive = $link['is_active'];

                        $isDropdown = $link['is_dropdown'];

                        $hasActiveChild = $isDropdown
                            && collect($link['items'] ?? [])
                                ->contains(fn ($item) => $item['is_active'] ?? false);
                    @endphp

                    <li class="nav-item {{ $isActive || $hasActiveChild ? 'active' : '' }}">
                        @if ($isDropdown)
                            <a
                                data-bs-toggle="collapse"
                                href="#{{ $dropdownId }}"
                                role="button"
                                aria-controls="{{ $dropdownId }}"
                                aria-expanded="{{ $hasActiveChild ? 'true' : 'false' }}"
                                class="{{ $hasActiveChild ? '' : 'collapsed' }}"
                            >
                                <i class="{{ $link['icon'] }}"></i>

                                <p class="fw-bold text-white">
                                    {{ $link['label'] }}
                                </p>

                                <span class="caret"></span>
                            </a>

                            <div
                                class="collapse {{ $hasActiveChild ? 'show' : '' }}"
                                id="{{ $dropdownId }}"
                            >
                                <ul class="nav nav-collapse">
                                    @foreach ($link['items'] as $item)

                                        <li class="
                                            {{ ($item['is_active'] ?? false) ? 'active' : '' }}
                                            {{ ($item['disabled'] ?? false) ? 'disabled' : '' }}">

                                            @if($item['disabled'] ?? false)

                                                <a href="javascript:void(0)"
                                                    class="text-muted"
                                                    style="opacity: .55; cursor: not-allowed;"
                                                    aria-disabled="true">

                                                    <span class="sub-item">
                                                        {{ $item['label'] }}
                                                        <small class="ms-1">(Segera)</small>
                                                    </span>

                                                </a>

                                            @else

                                                <a href="{{ route($item['route']) }}">

                                                    <span class="sub-item">
                                                        {{ $item['label'] }}
                                                    </span>

                                                </a>

                                            @endif

                                        </li>

                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <a href="{{ route($link['route']) }}">
                                <i class="{{ $link['icon'] }}"></i>

                                <p class="text-secondary">
                                    {{ $link['label'] }}
                                </p>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
