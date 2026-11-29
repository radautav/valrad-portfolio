
@php
    $locales = config('localization.locales', []);
    $showFlags = (bool) config('localization.show_flags', false);
    $flagsPath = config('localization.flags_path');
    $current = app()->getLocale();
    $currentConfig = $locales[$current] ?? [];

    if (is_string($flagsPath) && trim($flagsPath) !== '') {
        $flagsPath = str_starts_with($flagsPath, DIRECTORY_SEPARATOR) || preg_match('#^[a-zA-Z]:[/\\\\]#', $flagsPath)
            ? $flagsPath
            : base_path(ltrim($flagsPath, '/\\'));
    }

    $getFlagSvg = static function (array $data, string $code) use ($flagsPath): ?string {
        $flagValue = $data['flag'] ?? null;

        if (is_string($flagValue) && trim($flagValue) !== '') {
            $flagValue = trim($flagValue);

            if (str_starts_with($flagValue, '<')) {
                return $flagValue;
            }

            if (is_string($flagsPath) && trim($flagsPath) !== '') {
                $path = rtrim($flagsPath, '/\\') . DIRECTORY_SEPARATOR . $flagValue;

                if (is_file($path) && ($svg = @file_get_contents($path)) !== false) {
                    return $svg;
                }
            }
        }

        $country = $data['country'] ?? ($data['country_code'] ?? null);
        $candidates = array_values(array_unique(array_filter([
            is_string($country) ? strtolower(trim($country)) : null,
            strtolower($code),
        ])));

        if (is_string($flagsPath) && trim($flagsPath) !== '') {
            foreach ($candidates as $candidate) {
                $path = rtrim($flagsPath, '/\\') . DIRECTORY_SEPARATOR . $candidate . '.svg';

                if (is_file($path) && ($svg = @file_get_contents($path)) !== false) {
                    return $svg;
                }
            }
        }

        foreach ($candidates as $candidate) {
            $view = 'filament-language-switch::flags.' . $candidate;

            if (view()->exists($view)) {
                return view($view)->render();
            }
        }

        return null;
    };

        $flags = [
        'ru' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 20"><rect width="30" height="20" fill="#fff"/><rect y="6.67" width="30" height="6.66" fill="#0039a6"/><rect y="13.33" width="30" height="6.67" fill="#d52b1e"/></svg>',
        'ro' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 20"><rect width="10" height="20" fill="#002b7f"/><rect x="10" width="10" height="20" fill="#fcd116"/><rect x="20" width="10" height="20" fill="#ce1126"/></svg>',
        'en' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30"><clipPath id="uk"><path d="M0 0h60v30H0z"/></clipPath><g clip-path="url(#uk)"><path fill="#012169" d="M0 0h60v30H0z"/><path stroke="#fff" stroke-width="6" d="M0 0l60 30M60 0L0 30"/><path stroke="#c8102e" stroke-width="2.5" d="M0 0l60 30M60 0L0 30"/><path stroke="#fff" stroke-width="10" d="M30 0v30M0 15h60"/><path stroke="#c8102e" stroke-width="6" d="M30 0v30M0 15h60"/></g></svg>',
    ];

    $currentFlag = $flags[$current] ?? null;
@endphp

@if (count($locales) > 1)
    <x-filament::dropdown placement="bottom-end" teleport>
        <x-slot name="trigger">
            <button
                type="button"
                aria-label="Switch language"
                class="fi-topbar-item-btn"
                style="display:flex;align-items:center;justify-content:center;gap:0.375rem;border-radius:0.5rem;padding:0.375rem 0.5rem;cursor:pointer;border:none;background:transparent;"
                title="Switch language"
            >
                @if ($currentFlag)
                    <span style="display:inline-flex;width:24px;height:18px;align-items:center;justify-content:center;overflow:hidden;">
                        {!! $currentFlag !!}
                    </span>
                @else
                    <span>{{ strtoupper($current) }}</span>
                @endif

                <x-filament::icon icon="heroicon-m-chevron-down" style="width:14px;height:14px;" />
            </button>
        </x-slot>

        <x-filament::dropdown.list>
            <style>
                .fi-dropdown-panel:has(.valrad-language-switcher) {
                    min-width: 0 !important;
                    width: 64px !important;
                }

                .valrad-language-switcher {
                    justify-content: center !important;
                    padding: 8px 12px !important;
                }
            </style>
            @foreach ($locales as $code => $data)
                @php
                    $isSelected = $current === $code;
                    $flag = $flags[$code] ?? null;
                @endphp

                <x-filament::dropdown.list.item
                    class="valrad-language-switcher"
                    :href="route('locale.switch', $code)"
                    tag="a"
                    :color="$isSelected ? 'primary' : 'gray'"
                >
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;width:100%;">
                        <span style="display:inline-flex;width:24px;height:18px;align-items:center;justify-content:center;overflow:hidden;">
                            @if ($flag)
                                {!! $flag !!}
                            @else
                                {{ strtoupper($code) }}
                            @endif
                        </span>

                        @if ($isSelected)
                            <x-filament::icon icon="heroicon-m-check" style="width:16px;height:16px;" />
                        @endif
                    </div>
                </x-filament::dropdown.list.item>
            @endforeach
        </x-filament::dropdown.list>
    </x-filament::dropdown>
@endif
