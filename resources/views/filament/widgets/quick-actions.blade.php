<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Быстрые действия
        </x-slot>

        <x-slot name="description">
            Управление портфолио VALRAD
        </x-slot>

        <style>
            .valrad-actions-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 16px;
            }

            .valrad-action-card {
                display: flex;
                align-items: center;
                gap: 16px;
                padding: 18px;
                border: 1px solid #374151;
                border-radius: 12px;
                background: #1f2937;
                color: #f9fafb;
                text-decoration: none;
                transition: all .2s ease;
            }

            .valrad-action-card:hover {
                border-color: #0ea5e9;
                background: #26364a;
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
                background: #0c4a6e;
                color: #38bdf8;
            }

            .valrad-action-icon svg {
                width: 24px;
                height: 24px;
            }

            .valrad-action-title {
                font-weight: 600;
                font-size: 15px;
            }

            .valrad-action-description {
                margin-top: 4px;
                font-size: 13px;
                color: #9ca3af;
            }

            @media (prefers-color-scheme: light) {
                .valrad-action-card {
                    background: #fff;
                    color: #111827;
                    border-color: #e5e7eb;
                }

                .valrad-action-card:hover {
                    background: #f0f9ff;
                }
            }
        </style>

        <div class="valrad-actions-grid">

            <a href="{{ route('filament.admin.resources.projects.create') }}" class="valrad-action-card">
                <div class="valrad-action-icon">
                    <x-filament::icon icon="heroicon-o-plus" />
                </div>
                <div>
                    <div class="valrad-action-title">Добавить проект</div>
                    <div class="valrad-action-description">Создать новый проект</div>
                </div>
            </a>

            <a href="{{ route('filament.admin.resources.projects.index') }}" class="valrad-action-card">
                <div class="valrad-action-icon">
                    <x-filament::icon icon="heroicon-o-rectangle-stack" />
                </div>
                <div>
                    <div class="valrad-action-title">Все проекты</div>
                    <div class="valrad-action-description">Просмотр и редактирование</div>
                </div>
            </a>

            <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="valrad-action-card">
                <div class="valrad-action-icon">
                    <x-filament::icon icon="heroicon-o-globe-alt" />
                </div>
                <div>
                    <div class="valrad-action-title">Открыть сайт</div>
                    <div class="valrad-action-description">Посмотреть публичную страницу</div>
                </div>
            </a>

        </div>
    </x-filament::section>
</x-filament-widgets::widget>