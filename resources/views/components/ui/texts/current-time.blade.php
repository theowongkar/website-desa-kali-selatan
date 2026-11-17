@props([
    'format' => 'd/m/Y, H:i:s',
])

<span {{ $attributes->merge(['class' => 'text-sm font-medium text-gray-800']) }} data-current-date-time
    data-format="{{ $format }}">
    {{ now()->format($format) }}
</span>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const elements = document.querySelectorAll('[data-current-date-time]');

                function updateDateTime() {
                    const now = new Date();

                    elements.forEach((element) => {
                        const format = element.dataset.format;

                        const parts = {
                            d: String(now.getDate()).padStart(2, '0'),
                            j: now.getDate(),
                            m: String(now.getMonth() + 1).padStart(2, '0'),
                            n: now.getMonth() + 1,
                            Y: now.getFullYear(),
                            y: String(now.getFullYear()).slice(-2),
                            H: String(now.getHours()).padStart(2, '0'),
                            G: now.getHours(),
                            h: String(now.getHours() % 12 || 12).padStart(2, '0'),
                            g: now.getHours() % 12 || 12,
                            i: String(now.getMinutes()).padStart(2, '0'),
                            s: String(now.getSeconds()).padStart(2, '0'),
                            A: now.getHours() >= 12 ? 'PM' : 'AM',
                            a: now.getHours() >= 12 ? 'pm' : 'am',
                        };

                        element.textContent = format.replace(
                            /\\.|[djmnYyHGhgisAa]/g,
                            (token) => {
                                if (token.startsWith('\\')) {
                                    return token.slice(1);
                                }

                                return parts[token] ?? token;
                            }
                        );
                    });
                }

                updateDateTime();
                setInterval(updateDateTime, 1000);
            });
        </script>
    @endpush
@endonce
