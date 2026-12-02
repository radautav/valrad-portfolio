<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('Quick actions') }}
        </x-slot>

        <x-slot name="description">
            {{ __('VALRAD portfolio management') }}
        </x-slot>

        <style>
            .valrad-actions-grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 14px;
            }

            .valrad-action-card {
                display: flex;
                align-items: center;
                gap: 16px;
                min-width: 0;
                min-height: 84px;
                padding: 16px;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                background: #f8fafc;
                color: #0f172a;
                text-decoration: none;
                transition:
                    background .2s ease,
                    border-color .2s ease,
                    transform .2s ease;
            }

            .valrad-action-card:hover {
                border-color: #1266df;
                background: #eff6ff;
                transform: translateY(-2px);
            }

            .valrad-action-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 48px;
                height: 48px;
                flex-shrink: 0;
                border-radius: 12px;
                background: #dbeafe;
                color: #1266df;
            }

            .valrad-action-icon svg {
                width: 24px;
                height: 24px;
            }

            .valrad-action-content {
                flex: 1;
                min-width: 0;
            }

            .valrad-action-title {
                font-weight: 600;
                font-size: 15px;
                line-height: 1.5;
            }

            .valrad-action-description {
                margin-top: 4px;
                font-size: 13px;
                line-height: 1.5;
                color: #64748b;
            }

            .valrad-action-arrow {
                flex-shrink: 0;
                color: #64748b;
            }

            .valrad-action-arrow svg {
                width: 18px;
                height: 18px;
            }

            /* DARK MODE */

            .dark .valrad-action-card {
                background: #111f33;
                border-color: #263b55;
                color: #f8fafc;
            }

            .dark .valrad-action-card:hover {
                background: #192e48;
                border-color: #22d3ee;
            }

            .dark .valrad-action-icon {
                background: #103653;
                color: #22d3ee;
            }

            .dark .valrad-action-description {
                color: #a8b8cc;
            }

            .dark .valrad-action-arrow {
                color: #94a3b8;
            }

            /* ACCESSIBILITY */

            .valrad-action-card:focus-visible {
                outline: 2px solid #1266df;
                outline-offset: 3px;
            }

            .dark .valrad-action-card:focus-visible {
                outline-color: #22d3ee;
            }

            /* MOBILE */

            @media (max-width: 640px) {
                .valrad-action-card {
                    gap: 12px;
                    padding: 12px;
                }

                .valrad-action-icon {
                    width: 42px;
                    height: 42px;
                }

                .valrad-action-title {
                    font-size: 14px;
                }

                .valrad-action-description {
                    font-size: 12px;
                }

                .valrad-action-arrow {
                    display: none;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .valrad-action-card {
                    transition: none;
                }

                .valrad-action-card:hover {
                    transform: none;
                }
            }
        </style>

        <div class="valrad-actions-grid">

            {{-- CREATE PROJECT --}}

            <a href="{{ route('filament.admin.resources.projects.create') }}" class="valrad-action-card">

                <div class="valrad-action-icon">
                    <x-filament::icon icon="heroicon-o-plus" />
                </div>

                <div class="valrad-action-content">
                    <div class="valrad-action-title">
                        {{ __('Add project') }}
                    </div>

                    <div class="valrad-action-description">
                        {{ __('Create a new project') }}
                    </div>
                </div>

                <div class="valrad-action-arrow">
                    <x-filament::icon icon="heroicon-o-chevron-right" />
                </div>

            </a>

            {{-- ALL PROJECTS --}}

            <a href="{{ route('filament.admin.resources.projects.index') }}" class="valrad-action-card">

                <div class="valrad-action-icon">
                    <x-filament::icon icon="heroicon-o-rectangle-stack" />
                </div>

                <div class="valrad-action-content">
                    <div class="valrad-action-title">
                        {{ __('All projects') }}
                    </div>

                    <div class="valrad-action-description">
                        {{ __('View and edit') }}
                    </div>
                </div>

                <div class="valrad-action-arrow">
                    <x-filament::icon icon="heroicon-o-chevron-right" />
                </div>

            </a>

            {{-- OPEN WEBSITE --}}

            <a href="{{ url('/' . app()->getLocale()) }}" target="_blank" rel="noopener noreferrer"
                class="valrad-action-card">

                <div class="valrad-action-icon">
                    <x-filament::icon icon="heroicon-o-globe-alt" />
                </div>

                <div class="valrad-action-content">
                    <div class="valrad-action-title">
                        {{ __('Open website') }}
                    </div>

                    <div class="valrad-action-description">
                        {{ __('View public website') }}
                    </div>
                </div>

                <div class="valrad-action-arrow">
                    <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" />
                </div>

            </a>

        </div>
    </x-filament::section>
</x-filament-widgets::widget>