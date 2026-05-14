<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "surface-variant": "#e5e2de",
                    "primary-fixed": "#e5e2e1",
                    "primary-fixed-dim": "#c8c6c5",
                    "inverse-surface": "#31302e",
                    "tertiary": "#000000",
                    "on-secondary": "#ffffff",
                    "on-secondary-container": "#79542d",
                    "on-primary-fixed-variant": "#474746",
                    "tertiary-fixed": "#e4e2dd",
                    "surface-tint": "#5f5e5e",
                    "surface-container": "#f0ede9",
                    "surface-container-low": "#f6f3ef",
                    "surface-container-high": "#eae8e4",
                    "outline-variant": "#c4c7c7",
                    "on-tertiary-fixed-variant": "#474744",
                    "on-secondary-fixed": "#2c1600",
                    "on-primary-container": "#858383",
                    "surface-container-lowest": "#ffffff",
                    "on-error-container": "#93000a",
                    "inverse-primary": "#c8c6c5",
                    "on-error": "#ffffff",
                    "secondary-container": "#fdcb9b",
                    "primary": "#000000",
                    "on-tertiary-container": "#848480",
                    "on-tertiary-fixed": "#1b1c19",
                    "secondary-fixed": "#ffdcbd",
                    "secondary-fixed-dim": "#eebd8e",
                    "secondary": "#7c5730",
                    "error-container": "#ffdad6",
                    "inverse-on-surface": "#f3f0ec",
                    "on-primary": "#ffffff",
                    "tertiary-fixed-dim": "#c8c6c2",
                    "outline": "#747878",
                    "on-surface-variant": "#444748",
                    "surface-container-highest": "#e5e2de",
                    "background": "#fcf9f5",
                    "on-background": "#1c1c1a",
                    "primary-container": "#1c1b1b",
                    "on-primary-fixed": "#1c1b1b",
                    "surface": "#fcf9f5",
                    "on-secondary-fixed-variant": "#61401b",
                    "error": "#ba1a1a",
                    "on-tertiary": "#ffffff",
                    "tertiary-container": "#1b1c19",
                    "surface-bright": "#fcf9f5",
                    "surface-dim": "#dcdad6",
                    "on-surface": "#1c1c1a"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "spacing": {
                    "margin-mobile": "20px",
                    "container-max": "1280px",
                    "gutter": "24px",
                    "margin-desktop": "64px",
                    "unit": "8px",
                    "section-gap": "120px"
            },
            "fontFamily": {
                    "body-md": ["Hanken Grotesk"],
                    "label-caps": ["Hanken Grotesk"],
                    "body-lg": ["Hanken Grotesk"],
                    "headline-sm": ["EB Garamond"],
                    "headline-md": ["EB Garamond"],
                    "price-display": ["Hanken Grotesk"],
                    "display-lg": ["EB Garamond"],
                    "display-lg-mobile": ["EB Garamond"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "600"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "400"}],
                    "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "400"}],
                    "price-display": ["20px", {"lineHeight": "1", "fontWeight": "500"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "500"}],
                    "display-lg-mobile": ["36px", {"lineHeight": "1.2", "fontWeight": "500"}]
            }
          },
        },
      }
    </script>
    <style>
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
      }
      .whisper-shadow {
        box-shadow: 0 10px 30px -5px rgba(44, 22, 0, 0.06);
      }
    </style>
    @stack('head')
</head>
<body class="bg-background text-on-background antialiased selection:bg-secondary-container">
    @include('layouts.partials.header')
    <main>
        @yield('content')
    </main>
    @include('layouts.partials.footer')
    @stack('scripts')
</body>
</html>
