<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script>
    (function () {
        try {
            var saved = localStorage.getItem('theme');
            var isDark = saved === 'dark';
            var html = document.documentElement;
            if (isDark) {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
            html.style.colorScheme = isDark ? 'dark' : 'light';
        } catch (e) {}
    })();
</script>

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    sans: ['"Outfit"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
                colors: {
                    brand: {
                        25: '#f2f7ff',
                        50: '#ecf3ff',
                        100: '#dde9ff',
                        200: '#c2d6ff',
                        300: '#9cb9ff',
                        400: '#7592ff',
                        500: '#465fff',
                        600: '#3641f5',
                        700: '#2a31d8',
                        800: '#252dae',
                        900: '#262e89',
                        950: '#161950',
                    },
                    gray: {
                        25: '#fcfcfd',
                        50: '#f9fafb',
                        100: '#f2f4f7',
                        200: '#e4e7ec',
                        300: '#d0d5dd',
                        400: '#98a2b3',
                        500: '#667085',
                        600: '#475467',
                        700: '#344054',
                        800: '#1d2939',
                        900: '#101828',
                        950: '#0c111d',
                        dark: '#1a2231',
                    },
                    success: {
                        25: '#f6fef9',
                        50: '#ecfdf3',
                        100: '#d1fadf',
                        200: '#a6f4c5',
                        300: '#6ce9a6',
                        400: '#32d583',
                        500: '#12b76a',
                        600: '#039855',
                        700: '#027a48',
                        800: '#05603a',
                        900: '#054f31',
                        950: '#053321',
                    },
                    error: {
                        25: '#fffbfa',
                        50: '#fef3f2',
                        100: '#fee4e2',
                        200: '#fecdca',
                        300: '#fda29b',
                        400: '#f97066',
                        500: '#f04438',
                        600: '#d92d20',
                        700: '#b42318',
                        800: '#912018',
                        900: '#7a271a',
                        950: '#55160c',
                    },
                    warning: {
                        25: '#fffcf5',
                        50: '#fffaeb',
                        100: '#fef0c7',
                        200: '#fedf89',
                        300: '#fec84b',
                        400: '#fdb022',
                        500: '#f79009',
                        600: '#dc6803',
                        700: '#b54708',
                        800: '#93370d',
                        900: '#7a2e0e',
                        950: '#4e1d09',
                    },
                    'blue-light': {
                        50: '#f0f9ff',
                        100: '#e0f2fe',
                        200: '#b9e6fe',
                        300: '#7cd4fd',
                        400: '#36bffa',
                        500: '#0ba5ec',
                        600: '#0086c9',
                        700: '#026aa2',
                        800: '#065986',
                        900: '#0b4a6f',
                    },
                    orange: {
                        50: '#fff6ed',
                        100: '#ffead5',
                        200: '#fddcab',
                        300: '#feb273',
                        400: '#fd853a',
                        500: '#fb6514',
                        600: '#ec4a0a',
                        700: '#c4320a',
                        800: '#9c2a10',
                        900: '#7e2410',
                        950: '#511c10',
                    },
                },
                boxShadow: {
                    'theme-xs': '0px 1px 2px 0px rgba(16, 24, 40, 0.05)',
                    'theme-sm': '0px 1px 3px 0px rgba(16, 24, 40, 0.1), 0px 1px 2px 0px rgba(16, 24, 40, 0.06)',
                    'theme-md': '0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06)',
                },
            },
        },
    };
</script>

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; color: #101828 !important; }
    }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .tabular-nums { font-variant-numeric: tabular-nums; }

    /* Custom subtle scrollbars */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e4e7ec; border-radius: 9999px; }
    html.dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #344054; }

    /* MilkTime subtle organic swirl background pattern */
    .milktime-swirl-bg {
        -webkit-mask-image: url("{{ asset('images/milktime-swirl.svg') }}");
        mask-image: url("{{ asset('images/milktime-swirl.svg') }}");
        -webkit-mask-size: cover;
        mask-size: cover;
        -webkit-mask-position: left center;
        mask-position: left center;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        background: linear-gradient(135deg, rgba(70, 95, 255, 0.065) 0%, rgba(117, 146, 255, 0.035) 55%, rgba(54, 65, 245, 0.045) 100%);
    }
    html.dark .milktime-swirl-bg {
        background: linear-gradient(135deg, rgba(117, 146, 255, 0.075) 0%, rgba(70, 95, 255, 0.045) 55%, rgba(156, 185, 255, 0.055) 100%);
    }

    .milktime-swirl-sidebar {
        -webkit-mask-image: url("{{ asset('images/milktime-swirl.svg') }}");
        mask-image: url("{{ asset('images/milktime-swirl.svg') }}");
        -webkit-mask-size: cover;
        mask-size: cover;
        -webkit-mask-position: left center;
        mask-position: left center;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        background: linear-gradient(180deg, rgba(70, 95, 255, 0.035) 0%, rgba(117, 146, 255, 0.055) 60%, rgba(70, 95, 255, 0.04) 100%);
    }
    html.dark .milktime-swirl-sidebar {
        background: linear-gradient(180deg, rgba(117, 146, 255, 0.045) 0%, rgba(70, 95, 255, 0.065) 60%, rgba(156, 185, 255, 0.05) 100%);
    }
</style>

<script>
    window.toggleAppTheme = function () {
        var html = document.documentElement;
        var nextDark = !html.classList.contains('dark');
        if (nextDark) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }
        var value = nextDark ? 'dark' : 'light';
        html.style.colorScheme = value;
        try {
            localStorage.setItem('theme', value);
        } catch (e) {}
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: value }));
    };
</script>
