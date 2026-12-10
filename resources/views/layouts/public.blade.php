<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $brandColor = $settings['brand_color'] ?? '#0765e9';
        $brandDark = \App\Models\SiteSetting::darkenHex($brandColor, 0.16);
        $brandName = $settings['brand_name'] ?? 'VBM Tech Indonesia';
        $metaTitle = trim($__env->yieldContent('title')) ?: ($brandName . ' - ' . ($settings['brand_tagline'] ?? 'Solusi Digital'));
        $metaDescription = trim($__env->yieldContent('meta_description')) ?: ($settings['brand_description'] ?? '');
        $ogImage = trim($__env->yieldContent('og_image')) ?: (!empty($settings['hero_image']) ? asset($settings['hero_image']) : '');
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="{{ $brandColor }}">

    <!-- Open Graph / Social / Ads Preview -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    @if($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta property="og:site_name" content="{{ $brandName }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN (no Node build required) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '{{ $brandColor }}',
                            dark: '{{ $brandDark }}',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --color-brand: {{ $brandColor }};
            --color-brand-dark: {{ $brandDark }};
        }
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .product-tab.active {
            border-color: var(--color-brand);
            background-color: color-mix(in srgb, var(--color-brand) 6%, white);
            box-shadow: 0 10px 25px -5px rgba(7, 101, 233, 0.14);
        }
        .product-tab.active .product-tab-icon {
            background-color: var(--color-brand);
            transform: scale(1.06);
        }
        .product-tab.active .product-tab-number {
            color: #ffffff;
        }
        .product-tab.active .product-tab-title {
            color: var(--color-brand);
        }
        .product-tab.active .product-tab-arrow {
            color: var(--color-brand);
            transform: translateX(4px);
        }
    </style>

    @if(!empty($settings['meta_pixel_id']))
    <!-- Meta Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $settings['meta_pixel_id'] }}');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $settings['meta_pixel_id'] }}&ev=PageView&noscript=1"/>
    </noscript>
    @endif

    @if(!empty($settings['google_tag_id']))
    <!-- Google Tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['google_tag_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $settings['google_tag_id'] }}');
    </script>
    @endif

    @stack('head')
</head>
<body class="antialiased bg-white text-gray-900">
    @yield('content')

    <!-- Global Ads Conversion Tracker for WhatsApp Clicks -->
    <script>
        function trackWhatsAppLead(productName, value) {
            try {
                if (typeof fbq === 'function') {
                    fbq('track', 'Lead', {
                        content_name: productName || 'Konsultasi Umum',
                        currency: 'IDR',
                        value: value || 0
                    });
                }
                if (typeof gtag === 'function') {
                    gtag('event', 'generate_lead', {
                        event_category: 'WhatsApp',
                        event_label: productName || 'Konsultasi Umum',
                        value: value || 0
                    });
                }
            } catch (e) {}
        }

        document.addEventListener('click', function (e) {
            const link = e.target.closest('[data-wa-track]');
            if (link) {
                trackWhatsAppLead(
                    link.getAttribute('data-wa-product') || 'Konsultasi Umum',
                    parseInt(link.getAttribute('data-wa-value') || '0', 10)
                );
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
