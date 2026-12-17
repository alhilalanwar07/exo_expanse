@once
    @push('fonts')
        <!-- Google Fonts matching 3d-silent-haven/assets/css/post-1556.css -->
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Aboreto&family=Acme&family=Caudex:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@400;500;600;700;800&family=Cormorant:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Frank+Ruhl+Libre:wght@400;500;600;700&family=Gilda+Display&family=Great+Vibes&family=Joan&family=Judson:ital,wght@0,400;0,700;1,400&family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400&family=Lusitana:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500;700&family=Roboto+Slab:wght@400;600;700&family=Vidaloka&display=swap"
            rel="stylesheet">
    @endpush

    @push('styles')
        <!-- Preload Cover Background for Fast First Paint -->
        <link rel="preload" as="image" href="{{ asset('themes/3d-silent-haven/assets/img/REFRENSI-6-COVER-BUKA-UNDANGAN.jpg') }}"
            fetchpriority="high" />

        <!-- FontAwesome & Elementor Icons -->
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/font-awesome/css/all.min.css') }}?v=2" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/font-awesome/css/v4-shims.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/eicons/css/elementor-icons.min.css') }}?v=2" />

        <!-- Elementor & Theme CSS matching 3d-silent-haven/index.html -->
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/uaf.css') }}?v=2" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/wds-elementor.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/saic_style.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/eae.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/wdp.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/css/frontend.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/css/widget-heading.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/css/widget-image.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/css/widget-spacer.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/css/widget-video.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/css/widget-icon-box.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor-pro/css/widget-lottie.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor-pro/css/widget-countdown.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor-pro/css/widget-gallery.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor-pro/css/conditionals/transitions.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/e-gallery/css/e-gallery.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/animations/styles/zoomIn.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/animations/styles/fadeInDown.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/animations/styles/fadeInUp.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/animations/styles/fadeInLeft.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/animations/styles/fadeInRight.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/elementor/lib/animations/styles/rotateInDownRight.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/jet-elements.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/jet-timeline.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/jet-timeline-191745.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/pill.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/post-7.css') }}" />
        <link rel="stylesheet" href="{{ asset('themes/3d-silent-haven/assets/css/post-1556.css') }}" />

        <style>
            @font-face {
                font-family: "hatolie";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url('{{ asset('themes/3d-silent-haven/assets/fonts/4915hatolie.woff2') }}') format('woff2'),
                     url('{{ asset('themes/3d-silent-haven/assets/fonts/4915hatolie.woff') }}') format('woff');
            }

            html,
            body {
                margin: 0;
                padding: 0;
                background-color: #E7E0D3;
                overflow-x: hidden;
            }

            .haven-theme-root {
                width: 100%;
                min-height: 100vh;
                position: relative;
            }

            /* Couple names always stay on a single line (font shrinks to fit, see fitOneLineNames) */
            .haven-one-line {
                white-space: nowrap !important;
                word-break: keep-all !important;
                overflow-wrap: normal !important;
                max-width: 100%;
            }

            .haven-nickname {
                font-size: 0.82em;
                opacity: 0.85;
            }

            /* Keep the right-aligned second-person texts clear of the right-edge control pill on phones. */
            @media (max-width: 767px) {
                .elementor-1556 .elementor-element.elementor-element-2241623b .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-6dbec4b9 .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-1a5ed421 .elementor-heading-title {
                    padding-right: 26px !important;
                    box-sizing: border-box;
                }
            }

            .elementor-1556 .elementor-button .elementor-button-icon {
                display: inline-flex;
            }

            .elementor-1556 .elementor-widget-image img {
                display: inline-block;
            }

            .elementor-1556 p,
            .elementor-1556 h1,
            .elementor-1556 h2,
            .elementor-1556 h5 {
                margin: 0;
            }

            .elementor-1556 a {
                text-decoration: none;
            }

            .elementor-1556 .animated-slow {
                animation-duration: 2s;
            }

            .elementor-1556 .e-con::before {
                z-index: 0;
                pointer-events: none;
            }

            .elementor-1556 .e-con>.elementor-widget:not(.elementor-absolute),
            .elementor-1556 .e-con>.e-con:not(.elementor-absolute) {
                position: relative;
                z-index: 1;
            }

            .elementor-1556 .elementor-widget-lottie.elementor-absolute {
                z-index: 5;
                pointer-events: none;
            }

            /* Scroll Lock & Cover Slide Transition */
            .stop-scrolling {
                height: 100vh !important;
                height: 100dvh !important;
                overflow: hidden !important;
            }

            .cover-hidden {
                transform: translateY(-100%) !important;
                opacity: 0 !important;
                pointer-events: none !important;
                transition: transform 1.2s cubic-bezier(0.77, 0, 0.175, 1), opacity 1.1s ease !important;
            }

            .tombolbuka {
                opacity: 0 !important;
                transform: translateY(10px);
            }

            .tombolbuka.btnVisibleAfterLoad {
                transition: all 1.5s ease-in-out !important;
                opacity: 1 !important;
                transform: translateY(0px) !important;
            }

            /* Cover Safe-Zone Framing */
            .elementor-1556 .elementor-element.elementor-element-58976065.cover {
                display: flex !important;
                align-items: stretch !important;
                justify-content: center !important;
                background-position: center center !important;
                background-size: cover !important;
            }

            .elementor-1556 .elementor-element.elementor-element-46b6893a {
                margin-top: 0 !important;
                min-height: 100vh !important;
                min-height: 100dvh !important;
                height: 100% !important;
                width: 100% !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                gap: clamp(3px, 0.7dvh, 7px) !important;
                padding: clamp(28px, 5dvh, 64px) 24px !important;
                box-sizing: border-box !important;
            }

            .elementor-1556 .elementor-element.elementor-element-3b6b22a0 .elementor-heading-title {
                font-size: clamp(13px, 2dvh, 16px) !important;
                line-height: 1.35 !important;
                text-shadow: 0 1px 6px rgba(255, 250, 244, 0.78);
            }

            .elementor-1556 .elementor-element.elementor-element-4ff5eb81 .elementor-heading-title {
                font-size: clamp(30px, 4.6dvh, 38px) !important;
                line-height: 1.25 !important;
                text-shadow: 0 1px 8px rgba(255, 250, 244, 0.85);
            }

            .elementor-1556 .elementor-element.elementor-element-60d49de4 {
                margin: clamp(8px, 1.4dvh, 14px) 0 clamp(8px, 1.4dvh, 14px) 0 !important;
                width: 100%;
                display: flex;
                justify-content: center;
                flex-shrink: 0;
            }

            .elementor-1556 .haven-cover-date {
                text-align: center;
                margin: 0 !important;
            }

            .elementor-1556 .haven-cover-date .elementor-heading-title {
                font-family: "Caudex", serif !important;
                font-size: clamp(13px, 1.9dvh, 15px) !important;
                letter-spacing: 0.18em;
                line-height: 1.4 !important;
                color: #645345;
                text-shadow: 0 1px 6px rgba(255, 250, 244, 0.85);
            }

            .elementor-1556 .elementor-element.elementor-element-5ea97105 .elementor-heading-title {
                font-size: clamp(12px, 1.85dvh, 15px) !important;
                line-height: 1.4 !important;
                text-shadow: 0 1px 6px rgba(255, 250, 244, 0.8);
            }

            .elementor-1556 .elementor-element.elementor-element-6bbd389e {
                padding: 0 12px 6px !important;
                max-width: 100%;
            }

            .elementor-1556 .elementor-element.elementor-element-6bbd389e .elementor-heading-title {
                font-size: clamp(16px, 2.3dvh, 19px) !important;
                line-height: 1.28 !important;
                text-shadow: 0 1px 6px rgba(255, 250, 244, 0.9);
                word-break: break-word;
            }

            .elementor-1556 .elementor-element.elementor-element-9ed6440 .elementor-button-content-wrapper {
                gap: 7px;
                align-items: center;
                justify-content: center;
            }

            /* Safari-Safe Explicit Portrait Frame Wrappers */
            .haven-cover-frame {
                width: clamp(128px, min(46vw, 24dvh), 196px);
                height: auto;
                aspect-ratio: 156 / 228;
                border-radius: 255px;
                border: 2px solid var(--haven-text-color, #645345);
                outline: 1px solid var(--haven-text-color, #AC873C);
                outline-offset: 5px;
                box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28);
                overflow: hidden;
                flex-shrink: 0;
                box-sizing: border-box;
                background: rgba(255, 248, 240, 0.45);
            }

            .haven-quote-frame {
                width: min(67%, 250px);
                aspect-ratio: 2 / 3;
                border: 2px solid #645345;
                border-radius: 255px;
                box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.5);
                overflow: hidden;
                margin: 0 auto;
                box-sizing: border-box;
                flex-shrink: 0;
            }

            .haven-couple-frame {
                width: min(58%, 220px);
                aspect-ratio: 2 / 3;
                border: 2px solid #645345;
                border-radius: 500px;
                box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.5);
                overflow: hidden;
                box-sizing: border-box;
                flex-shrink: 0;
            }

            .haven-couple-frame--start {
                margin: 0 auto 0 0;
            }

            .haven-couple-frame--end {
                margin: 0 0 0 auto;
            }

            .haven-closing-frame {
                width: min(62%, 230px);
                aspect-ratio: 2 / 3;
                border: 2px solid #E6D9C9;
                border-radius: 500px;
                box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.5);
                overflow: hidden;
                margin: 0 auto;
                box-sizing: border-box;
                flex-shrink: 0;
            }

            .haven-cover-frame img,
            .haven-quote-frame img,
            .haven-couple-frame img,
            .haven-closing-frame img {
                width: 100% !important;
                max-width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                object-position: center top !important;
                display: block !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            /* Floral Ornate Positioning & Contrast */
            .elementor-1556 .elementor-element.elementor-element-6b406613 {
                position: relative;
                overflow: hidden;
            }

            .elementor-1556 .elementor-element.elementor-element-db4daf7,
            .elementor-1556 .elementor-element.elementor-element-8bf7db5,
            .elementor-1556 .elementor-element.elementor-element-63167efb {
                pointer-events: none;
            }

            /* Couple section layering: flowers sit behind the photos and names
               (!important beats Elementor's ".e-con > .elementor-widget { z-index: 1 }"). */
            .elementor-1556 .elementor-element.elementor-element-db4daf7,
            .elementor-1556 .elementor-element.elementor-element-8bf7db5 {
                z-index: 1 !important;
            }

            .elementor-1556 .elementor-element.elementor-element-2781605e,
            .elementor-1556 .elementor-element.elementor-element-322da7a {
                position: relative;
                z-index: 3 !important;
                width: 100%;
            }

            .elementor-1556 .elementor-element.elementor-element-7b19be1f,
            .elementor-1556 .elementor-element.elementor-element-2241623b,
            .elementor-1556 .elementor-element.elementor-element-157d131e {
                position: relative;
                z-index: 6 !important;
            }

            /* Desktop 70% / 30% Split Layout Matching 3d-silent-haven/index.html */
            @media (min-width: 768px) {
                .elementor-1556 .elementor-element.elementor-element-3e09bcba {
                    position: fixed !important;
                    top: 0;
                    left: 0;
                    width: 70% !important;
                    max-width: 70% !important;
                    height: 100vh !important;
                    z-index: 10;
                    padding: 0 28px !important;
                    gap: 12px !important;
                    box-sizing: border-box;
                    background-image: url('{{ asset('themes/3d-silent-haven/assets/img/REFRENSI-BG-ALL-PAGE.jpg') }}') !important;
                    background-size: cover !important;
                    background-position: bottom center !important;
                    background-repeat: no-repeat !important;
                }

                .elementor-1556 .elementor-element.elementor-element-3e09bcba::before {
                    content: '';
                    position: absolute;
                    inset: 0;
                    background-color: #0C0C0C;
                    opacity: 0.5;
                    z-index: 1;
                    pointer-events: none;
                }

                .elementor-1556 .elementor-element.elementor-element-3e09bcba>.elementor-widget {
                    position: relative;
                    z-index: 2;
                }

                .elementor-1556 .elementor-element.elementor-element-67dd464f {
                    margin-left: 70% !important;
                    width: 30% !important;
                    max-width: 30% !important;
                    flex: 0 0 30% !important;
                    min-height: 100vh;
                }

                .elementor-1556 .elementor-element.elementor-element-67dd464f::before {
                    left: 70% !important;
                    width: 30% !important;
                    background-size: cover !important;
                    background-position: center center !important;
                }

                .elementor-1556 .elementor-element.elementor-element-58976065.cover {
                    position: fixed !important;
                    top: 0;
                    right: 0;
                    left: auto !important;
                    width: 30% !important;
                    max-width: 30% !important;
                    height: 100vh !important;
                    height: 100dvh !important;
                    z-index: 9999 !important;
                    overflow: hidden;
                    margin: 0;
                    padding: 0;
                }

                .haven-cover-frame {
                    width: clamp(124px, min(15.5vw, 23vh), 190px);
                    height: auto;
                }

                /* The left sidebar already shows the date on desktop */
                .elementor-1556 .haven-cover-date {
                    display: none !important;
                }

                .elementor-1556 .elementor-element.elementor-element-2b7d33e9 .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-16e0e800 .elementor-heading-title {
                    font-size: clamp(38px, 3.8vw, 72px) !important;
                    line-height: 1.08 !important;
                }

                .elementor-1556 .elementor-element.elementor-element-4a2cd2d0 .elementor-heading-title {
                    font-size: clamp(34px, 3vw, 52px) !important;
                    line-height: 0.9 !important;
                }
            }

            /* Normalize Elementor tablet rules (768px-1024px) inside 30% right pane */
            @media (min-width: 768px) and (max-width: 1024px) {
                .elementor-1556 .elementor-element.elementor-element-7b19be1f .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-2241623b .elementor-heading-title {
                    font-size: 25px !important;
                    line-height: 1.15 !important;
                }

                .elementor-1556 .elementor-element.elementor-element-157d131e .elementor-heading-title {
                    font-size: 62px !important;
                }

                .elementor-1556 .elementor-element.elementor-element-94fcebe .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-739d6fd5 .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-30fc8a0e .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-442667dd .elementor-heading-title {
                    font-size: 32px !important;
                    line-height: 1.3 !important;
                }

                .elementor-1556 .elementor-element.elementor-element-51bb25e8 .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-5d70735a .elementor-heading-title,
                .elementor-1556 .elementor-element.elementor-element-4a87de19 .elementor-heading-title {
                    font-size: 20px !important;
                }

                .elementor-1556 .elementor-element.elementor-element-5feb91c1 .elementor-heading-title {
                    font-size: 32px !important;
                    line-height: 1.2 !important;
                }

                .elementor-1556 .haven-gift-label .elementor-heading-title {
                    font-size: 16px !important;
                }

                .elementor-1556 .haven-gift-value .elementor-heading-title {
                    font-size: 14px !important;
                }
            }

            /* Mobile Full-Width Layout */
            @media (max-width: 767px) {
                .elementor-1556 .elementor-element.elementor-element-3e09bcba {
                    display: none !important;
                }

                .elementor-1556 .elementor-element.elementor-element-67dd464f {
                    margin-left: 0 !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    flex: 0 0 100% !important;
                }

                .elementor-1556 .elementor-element.elementor-element-67dd464f::before {
                    left: 0 !important;
                    width: 100% !important;
                    background-size: 100% auto !important;
                    background-position: center center !important;
                }

                .elementor-1556 .elementor-element.elementor-element-58976065.cover {
                    position: fixed !important;
                    top: 0;
                    left: 0 !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    height: 100vh !important;
                    height: 100dvh !important;
                    z-index: 9999 !important;
                    overflow: hidden;
                    margin: 0;
                    padding: 0;
                }

                .elementor-1556 .elementor-element.elementor-element-9ed6440 .elementor-button {
                    padding: 10px 18px !important;
                }

                .elementor-1556 .elementor-element.elementor-element-2781605e img,
                .elementor-1556 .elementor-element.elementor-element-322da7a img {
                    height: 100% !important;
                    max-width: 100% !important;
                }
            }

            /* 3D Motion Hero Video & Delayed Text Reveal */
            .motionSection {
                position: relative;
                min-height: 100vh;
                min-height: 100dvh;
                overflow: hidden;
            }

            .motionSection .elementor-background-video-container {
                position: absolute;
                inset: 0;
                z-index: 0;
                overflow: hidden;
                pointer-events: none;
            }

            .motionSection video {
                -webkit-object-fit: cover !important;
                object-fit: cover !important;
                width: 100%;
                height: 100%;
            }

            .motionSection .motionText {
                position: relative;
                z-index: 2;
                width: 100%;
                min-height: 100vh;
                min-height: 100dvh;
                margin-top: 0 !important;
                padding: 28px 20px 64px !important;
                gap: 6px !important;
                box-sizing: border-box;
                display: flex !important;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transform: translateY(14px);
                transition: opacity 1.1s ease, transform 1.1s ease;
                pointer-events: none;
            }

            .motionSection .motionText.motionText--visible {
                opacity: 1;
                transform: translateY(0);
                pointer-events: auto;
            }

            .elementor-1556 .elementor-element.elementor-element-2b7d33e9 .elementor-heading-title,
            .elementor-1556 .elementor-element.elementor-element-16e0e800 .elementor-heading-title {
                text-shadow: 0 2px 14px rgba(255, 251, 245, 0.85);
            }

            /* Gallery 2-Column Masonry Grid */
            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .elementor-gallery__container {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-auto-flow: row dense;
                gap: 10px;
                width: 100%;
            }

            /* Landscape photos take the full row at their own proportion, so nothing important is cropped */
            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .e-gallery-item.is-wide {
                grid-column: 1 / -1;
            }

            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .e-gallery-item {
                position: relative;
                display: block;
                overflow: hidden;
                border-radius: 5px;
                aspect-ratio: 2 / 3;
                cursor: pointer;
                background: rgba(100, 83, 69, 0.14);
            }

            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .e-gallery-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 0.8s ease;
            }

            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .e-gallery-item:hover img {
                transform: scale(1.06);
            }

            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .elementor-gallery-item__overlay {
                position: absolute;
                inset: 0;
                background-color: rgba(0, 0, 0, 0);
                transition: background-color 0.8s ease;
                pointer-events: none;
            }

            .elementor-1556 .elementor-element.elementor-element-5c8a64ce .e-gallery-item:hover .elementor-gallery-item__overlay {
                background-color: rgba(0, 0, 0, 0.42);
            }

            /* Jet Timeline Visibility & Cream-Gold Contrast Guards */
            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline__line-progress {
                transition: height 0.45s ease;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline-item .timeline-item__card {
                background-color: #FAF6EF;
                border: 1px solid rgba(100, 83, 69, 0.22);
                transition: background-color 0.4s ease, box-shadow 0.4s ease;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline-item .timeline-item__card-inner {
                background-color: transparent;
                transition: background-color 0.4s ease;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline-item.is--show .timeline-item__card {
                opacity: 1 !important;
                visibility: visible !important;
                transform: none;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline-item:not(.is--active) .timeline-item__meta-content,
            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline-item:not(.is--active) .timeline-item__card-title,
            .elementor-1556 .elementor-element.elementor-element-321976f9 .jet-timeline-item:not(.is--active) .timeline-item__card-desc {
                color: #2B211A;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .timeline-item__card-content {
                padding: 16px 18px;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .timeline-item__card-desc {
                font-family: "Poppins", sans-serif;
                font-size: 13px;
                line-height: 1.55;
            }

            .elementor-1556 .elementor-element.elementor-element-321976f9 .timeline-item__card-img img {
                width: 100%;
                aspect-ratio: 4 / 3;
                object-fit: cover;
                display: block;
            }

            /* Gift Cards & Bank Helpers */
            .haven-gift-bank-badge {
                display: inline-block;
                padding: 5px 11px;
                background: #645345;
                color: #FFFFFF;
                border: 1px solid #AC873C;
                border-radius: 6px;
                font-family: "Cinzel", serif;
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .elementor-1556 .elementor-element.elementor-element-628cf8fb,
            .elementor-1556 .elementor-element.elementor-element-282adc1c {
                padding: 20px 18px;
            }

            /* Bank account cards */
            .haven-bank-card {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
                width: 100%;
                box-sizing: border-box;
                margin: 0 0 14px;
                padding: 18px 20px 20px;
                border-radius: 16px;
                overflow: hidden;
                border: 1px solid rgba(100, 83, 69, 0.28);
                background:
                    linear-gradient(135deg, rgba(255, 252, 247, 0.94) 0%, rgba(250, 244, 236, 0.88) 100%),
                    url('{{ asset('themes/3d-silent-haven/assets/img/REFRENSI-BG-ALL-PAGE-f45e9e.jpg') }}') center bottom / cover no-repeat;
                box-shadow: 0 10px 24px rgba(43, 33, 26, 0.12);
            }
            .haven-bank-card__top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }
            .haven-bank-card__logo {
                display: inline-flex;
                align-items: center;
                height: 40px;
                padding: 6px 12px;
                background: #FFFFFF;
                border-radius: 10px;
                box-shadow: 0 1px 4px rgba(43, 33, 26, 0.12);
            }
            .haven-bank-card__logo img {
                display: block;
                height: 26px !important;
                width: auto !important;
                max-width: 120px;
                object-fit: contain;
            }
            .haven-bank-wordmark {
                display: inline-flex;
                align-items: center;
                height: 28px;
                padding: 0 12px;
                border-radius: 6px;
                background: var(--bank-bg);
                color: var(--bank-fg) !important;
                border-bottom: 3px solid var(--bank-accent);
                font-family: "Montserrat", "Poppins", sans-serif;
                font-size: 16px;
                font-weight: 800;
                font-style: italic;
                letter-spacing: 0.02em;
                line-height: 1;
                white-space: nowrap;
            }
            .haven-bank-card__logo--icon {
                gap: 8px;
                font-family: "Cinzel", serif;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: 0.06em;
                color: #645345;
            }
            .haven-bank-card__logo--icon i {
                font-size: 18px;
                color: #AC873C;
            }
            .haven-bank-card__address {
                font-size: 14px !important;
                line-height: 1.5;
            }
            .haven-bank-card__chip {
                width: 38px;
                height: 28px;
                border-radius: 6px;
                background: linear-gradient(135deg, #E7D39F 0%, #C9A85B 55%, #E9D7A5 100%);
                box-shadow: inset 0 0 0 1px rgba(100, 83, 69, 0.35);
            }
            .haven-bank-card__body {
                display: flex;
                flex-direction: column;
                gap: 2px;
                text-align: left;
            }
            .haven-bank-card__label {
                margin: 6px 0 0;
                font-family: "Cinzel", serif;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: #645345;
            }
            .haven-bank-card__number {
                margin: 0;
                font-family: "Poppins", sans-serif;
                font-size: 21px;
                font-weight: 600;
                letter-spacing: 0.08em;
                color: #2B211A;
                font-variant-numeric: tabular-nums;
                overflow-wrap: anywhere;
            }
            .haven-bank-card__name {
                margin: 0;
                font-family: "Poppins", sans-serif;
                font-size: 15px;
                font-weight: 500;
                color: #2B211A;
                overflow-wrap: anywhere;
            }
            .haven-bank-card__actions {
                display: flex;
                justify-content: flex-end;
            }
            .elementor-1556 .haven-bank-card__copy {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 16px !important;
                border: none;
                border-radius: 999px !important;
                background: #AC873C;
                color: #FFFFFF;
                font-family: "Poppins", sans-serif;
                font-size: 13px !important;
                font-weight: 500;
                cursor: pointer;
                transition: transform 0.2s ease, opacity 0.2s ease;
            }
            .elementor-1556 .haven-bank-card__copy:hover {
                opacity: 0.9;
                transform: translateY(-1px);
            }
            .elementor-1556 .haven-bank-card__copy .elementor-button-content-wrapper {
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            /* Best Wishes / RSVP Cream Theme Harmonized with post-1556.css */
            .elementor-1556 .elementor-element.elementor-element-45292bd9 .saic-wrapper {
                background-color: rgba(255, 255, 255, 0.45);
                border: 1px solid rgba(100, 83, 69, 0.3);
                border-radius: 8px;
                color: #1F1813;
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 .saic-wrap-link {
                padding: 14px 16px 10px;
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 .saic-wrap-form {
                padding: 15px 16px;
                border-top: 1px solid rgba(100, 83, 69, 0.18);
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 input.saic-input,
            .elementor-1556 .elementor-element.elementor-element-45292bd9 select.saic-select,
            .elementor-1556 .elementor-element.elementor-element-45292bd9 textarea.saic-textarea {
                width: 100%;
                padding: 9px 14px !important;
                background: #FFFFFF !important;
                color: #2B211A !important;
                border: 1px solid #C8BAAC !important;
                border-radius: 6px !important;
                font-size: 14px !important;
                font-family: "Poppins", sans-serif;
                box-sizing: border-box;
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 .saic-wrap-submit {
                margin-top: 14px !important;
                text-align: right;
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 .saic-submit-btn {
                background-color: #AC873C;
                color: #FFFFFF;
                font-weight: 600;
                font-size: 13.5px;
                padding: 10px 22px;
                border: none;
                border-radius: 999px;
                cursor: pointer;
                transition: opacity 0.2s ease, transform 0.2s ease, background-color 0.2s ease;
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 .saic-submit-btn:hover {
                background-color: #8F6E2E;
                transform: translateY(-1px);
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 ul.saic-container-comments {
                display: block !important;
                list-style: none;
                padding: 0;
                margin: 0;
                max-height: 440px;
                overflow-y: auto;
                border-top: 1px solid rgba(100, 83, 69, 0.18);
            }

            .elementor-1556 .elementor-element.elementor-element-45292bd9 ul.saic-container-comments li.saic-item-comment {
                padding: 12px 16px !important;
                border-bottom: 1px solid rgba(100, 83, 69, 0.12);
            }
        </style>
    @endpush

    @push('alpine-components')
        <style>
            /* Floating Control Pill, Dock, Lightbox, Toast & Footer (placed outside <head> for WhatsApp OG safety) */
            /* Guest Photobooth */
            html.haven-pb-lock, html.haven-pb-lock body { overflow: hidden !important; }
            .haven-pb { position: fixed; inset: 0; z-index: 100050; display: flex; flex-direction: column; background: #0d0a0b; color: #FFF8EF; font-family: "Poppins", sans-serif; }
            .haven-pb-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: max(10px, env(safe-area-inset-top)) 12px 8px; }
            .haven-pb-title { font-family: "Cinzel", serif; font-size: 13px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: #E7D39F; }
            .haven-pb-icon { min-width: 44px; height: 44px; padding: 0 12px; border-radius: 22px; border: 1px solid rgba(231, 211, 159, 0.35); background: rgba(255, 255, 255, 0.08); color: #FFF8EF; display: inline-flex; align-items: center; justify-content: center; gap: 6px; font-size: 13px; cursor: pointer; }
            .haven-pb-icon[aria-pressed="true"] { background: #E7D39F; color: #2B211A; }
            .haven-pb-icon svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
            .haven-pb-stage { flex: 1 1 auto; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 12px; }
            .haven-pb-shot { position: relative; height: 100%; max-height: 100%; max-width: 100%; aspect-ratio: 9 / 16; border-radius: 18px; overflow: hidden; background: #000; box-shadow: 0 12px 40px rgba(0, 0, 0, 0.5); }
            .haven-pb-shot video, .haven-pb-shot canvas, .haven-pb-shot img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
            .haven-pb-msg { position: absolute; left: 16px; right: 16px; top: 50%; transform: translateY(-50%); z-index: 3; padding: 14px 16px; border-radius: 14px; background: rgba(13, 10, 11, 0.82); font-size: 13px; line-height: 1.5; text-align: center; }
            .haven-pb-count { position: absolute; inset: 0; z-index: 4; display: flex; align-items: center; justify-content: center; font-family: "Cinzel", serif; font-size: 120px; color: #fff; text-shadow: 0 4px 30px rgba(0, 0, 0, 0.6); }
            .haven-pb-flash { position: absolute; inset: 0; z-index: 5; background: #fff; }
            .haven-pb-controls { padding: 10px 12px max(14px, env(safe-area-inset-bottom)); }
            .haven-pb-chips { display: flex; gap: 8px; overflow-x: auto; padding: 2px 2px 10px; scrollbar-width: none; }
            .haven-pb-chips::-webkit-scrollbar { display: none; }
            .haven-pb-chip { flex: 0 0 auto; padding: 8px 14px; border-radius: 999px; border: 1px solid rgba(231, 211, 159, 0.3); background: rgba(255, 255, 255, 0.06); color: #FFF8EF; font-size: 12.5px; cursor: pointer; white-space: nowrap; }
            .haven-pb-chip[aria-pressed="true"] { background: #E7D39F; border-color: #E7D39F; color: #2B211A; font-weight: 600; }
            .haven-pb-sep { flex: 0 0 1px; background: rgba(231, 211, 159, 0.3); margin: 4px 2px; }
            .haven-pb-row { display: flex; align-items: center; justify-content: space-between; max-width: 360px; margin: 0 auto; }
            .haven-pb-shutter { width: 76px; height: 76px; border-radius: 50%; border: 4px solid #FFF8EF; background: rgba(255, 255, 255, 0.2); padding: 6px; cursor: pointer; }
            .haven-pb-shutter span { display: block; width: 100%; height: 100%; border-radius: 50%; background: #FFF8EF; transition: transform 0.15s ease; }
            .haven-pb-shutter:active span { transform: scale(0.9); }
            .haven-pb-shutter:disabled { opacity: 0.45; cursor: not-allowed; }
            .haven-pb-round { width: 52px; height: 52px; border-radius: 50%; border: 1px solid rgba(231, 211, 159, 0.35); background: rgba(255, 255, 255, 0.08); color: #FFF8EF; display: flex; align-items: center; justify-content: center; cursor: pointer; }
            .haven-pb-round svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
            .haven-pb-round:disabled { opacity: 0.35; cursor: not-allowed; }
            .haven-pb-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(0, 1fr)); gap: 10px; max-width: 460px; margin: 0 auto; }
            .haven-pb-action { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 12px 8px; border-radius: 14px; border: 1px solid rgba(231, 211, 159, 0.3); background: rgba(255, 255, 255, 0.06); color: #FFF8EF; font-size: 13px; font-weight: 600; cursor: pointer; }
            .haven-pb-action--main { background: #E7D39F; border-color: #E7D39F; color: #2B211A; }
            .haven-pb-action svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }

            .haven-speed-chip {
                position: absolute;
                right: calc(100% + 8px);
                top: 50%;
                transform: translateY(-50%);
                background: rgba(58, 45, 36, 0.94);
                color: #E7D39F;
                border: 1px solid rgba(231, 211, 159, 0.35);
                border-radius: 999px;
                padding: 5px 10px;
                font-size: 11px;
                font-weight: 700;
                cursor: pointer;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.28);
                white-space: nowrap;
            }

            .haven-bottom-dock {
                position: fixed;
                bottom: 18px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 9500;
                display: flex;
                align-items: center;
                gap: 4px;
                padding: 6px 12px;
                background: rgba(58, 45, 36, 0.94);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(231, 211, 159, 0.38);
                border-radius: 50px;
                box-shadow: 0 10px 30px rgba(34, 24, 17, 0.45);
                max-width: calc(100vw - 74px);
                overflow-x: auto;
                scrollbar-width: none;
            }

            .haven-bottom-dock::-webkit-scrollbar {
                display: none;
            }

            .haven-bottom-dock .dock-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-width: 44px;
                height: 44px;
                padding: 0 4px;
                color: #FFFBF5;
                border-radius: 50%;
                text-decoration: none;
                transition: background-color 0.2s ease, color 0.2s ease;
                flex-shrink: 0;
            }

            .haven-bottom-dock .dock-btn:hover {
                background: rgba(231, 211, 159, 0.18);
                color: #E7D39F;
            }

            .haven-bottom-dock .dock-btn i {
                font-size: 15px;
                margin-bottom: 2px;
            }

            .haven-bottom-dock .dock-btn span {
                font-size: 9px;
                font-family: "Poppins", sans-serif;
                letter-spacing: 0.01em;
            }

            @media (min-width: 768px) {
                .haven-bottom-dock {
                    left: 85%;
                    max-width: calc(30vw - 64px);
                }
            }

            .haven-lightbox {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.92);
                z-index: 99999;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .haven-toast {
                position: fixed;
                bottom: 82px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(58, 45, 36, 0.96);
                color: #E7D39F;
                border: 1px solid #AC873C;
                padding: 10px 20px;
                border-radius: 30px;
                font-size: 13px;
                font-weight: 500;
                font-family: "Poppins", sans-serif;
                z-index: 100000;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
                white-space: nowrap;
            }

            /* Dual-Slide Ken Burns Crossfade */
            .haven-kenburns-wrapper {
                position: relative;
                overflow: hidden;
                width: 100%;
            }

            .haven-kb-slide {
                position: absolute;
                inset: 0;
                background-size: cover;
                background-position: center center;
                will-change: transform, opacity;
            }

            .haven-kb-slide-1 {
                animation: havenKenBurnsSlide1 16s ease-in-out infinite;
            }

            .haven-kb-slide-2 {
                animation: havenKenBurnsSlide2 16s ease-in-out infinite;
            }

            @keyframes havenKenBurnsSlide1 {
                0% { opacity: 1; transform: scale(1); }
                45% { opacity: 1; transform: scale(1.12); }
                55% { opacity: 0; transform: scale(1.15); }
                95% { opacity: 0; transform: scale(1); }
                100% { opacity: 1; transform: scale(1); }
            }

            @keyframes havenKenBurnsSlide2 {
                0% { opacity: 0; transform: scale(1); }
                45% { opacity: 0; transform: scale(1); }
                55% { opacity: 1; transform: scale(1.02); }
                95% { opacity: 1; transform: scale(1.14); }
                100% { opacity: 0; transform: scale(1.15); }
            }

            /* Luxury ExoInvite Footer harmonized to Silent Haven Antique Gold & Walnut Palette */
            .elementor-1556 .elementor-element.elementor-element-25bbf2e3.haven-footer-wrap {
                display: block !important;
                background: linear-gradient(180deg, #9B7732 0%, #645345 100%) !important;
                padding: 26px 18px 104px !important;
            }

            .elementor-1556 .haven-footer-card {
                position: relative;
                overflow: hidden;
                text-align: center;
                max-width: 420px;
                width: 100%;
                margin: 0 auto;
                background: linear-gradient(155deg, #4C3B2F 0%, #362920 58%, #221913 100%);
                border: 1px solid rgba(231, 211, 159, 0.5);
                border-radius: 26px;
                padding: 28px 20px 24px;
                color: #FFF9F0;
                box-shadow: 0 18px 38px rgba(34, 24, 17, 0.42);
            }

            .elementor-1556 .haven-footer-card::before {
                content: '';
                position: absolute;
                inset: 7px;
                border-radius: 20px;
                border: 1px dashed rgba(231, 211, 159, 0.3);
                pointer-events: none;
            }

            .elementor-1556 .haven-footer-card::after {
                content: '';
                position: absolute;
                top: -50%;
                left: 50%;
                transform: translateX(-50%);
                width: 240px;
                height: 180px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(231, 211, 159, 0.16) 0%, transparent 72%);
                pointer-events: none;
            }

            .elementor-1556 .haven-footer-cta {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                margin-top: 14px;
                padding: 9px 20px;
                border-radius: 999px;
                background: rgba(172, 135, 60, 0.24);
                border: 1px solid rgba(231, 211, 159, 0.55);
                color: #F6E6BC !important;
                font-family: 'Poppins', sans-serif;
                font-size: 11.5px;
                font-weight: 600;
                letter-spacing: 0.4px;
                text-decoration: none !important;
                transition: all 0.25s ease;
            }

            .elementor-1556 .haven-footer-cta:hover {
                background: #E7D39F;
                color: #2B211A !important;
                transform: translateY(-1px);
            }
        </style>

        <!-- Lottie Runtime & Alpine Controller loaded outside <head> before Livewire initializes Alpine -->
        <script src="{{ asset('themes/3d-silent-haven/assets/elementor-pro/lib/lottie/lottie.min.js') }}" defer></script>
        <script>
            window.silentHavenTheme = function (targetTimestamp, config = {}) {
                return {
                    isOpened: false,
                    coverBtnVisible: false,
                    heroTextVisible: false,
                    isPlaying: false,
                    userPausedMusic: false,
                    pendingMusicUnlock: false,
                    menuCollapsed: true,
                    autoScrolling: false,
                    scrollSpeed: 1,
                    scrollProgress: 0,
                    autoScrollFrame: null,
                    wakeLockSentinel: null,
                    wakeLockActive: false,
                    hasAutoScrolledOnce: false,
                    heroFallbackTimer: null,
                    autoScrollFallbackTimer: null,
                    lightboxOpen: false,
                    lightboxImg: '',
                    toastShow: false,
                    toastMessage: '',
                    toastTimer: null,
                    days: 0,
                    hours: 0,
                    minutes: 0,
                    seconds: 0,
                    targetTime: Number(targetTimestamp || 0) * 1000,
                    lottieRetries: 0,

                    init() {
                        if (!this.isOpened) {
                            document.body.classList.add('stop-scrolling');
                        }

                        this.fitOneLineNames();
                        if (document.fonts && document.fonts.ready) {
                            document.fonts.ready.then(() => this.fitOneLineNames());
                        }
                        let fitTimer = null;
                        window.addEventListener('resize', () => {
                            clearTimeout(fitTimer);
                            fitTimer = setTimeout(() => this.fitOneLineNames(), 150);
                        });

                        this.updateCountdown();
                        setInterval(() => this.updateCountdown(), 1000);

                        setTimeout(() => {
                            this.coverBtnVisible = true;
                            this.revealElementsIn(document.getElementById('cover'));
                        }, 200);

                        this.initObservers();
                        this.initLotties();
                        this.initVideoReplay();
                        this.initScrollListeners();

                        const song = document.getElementById('song');
                        if (song && !song.dataset.iosSynced) {
                            song.dataset.iosSynced = '1';
                            song.addEventListener('play', () => {
                                this.isPlaying = true;
                                this.pendingMusicUnlock = false;
                            });
                            song.addEventListener('pause', () => {
                                this.isPlaying = false;
                            });
                        }

                        const warmHeroMedia = () => {
                            const heroVideo = document.getElementById('heroVideo');
                            if (heroVideo && heroVideo.preload === 'none') {
                                heroVideo.preload = 'metadata';
                            }
                            const songEl = document.getElementById('song');
                            if (songEl && songEl.preload === 'none') {
                                songEl.preload = 'metadata';
                            }
                        };
                        if (document.readyState === 'complete') {
                            setTimeout(warmHeroMedia, 300);
                        } else {
                            window.addEventListener('load', warmHeroMedia, { once: true });
                        }
                    },

                    // Keep couple names on one line: shrink the font until the text fits its box.
                    fitOneLineNames() {
                        this.$nextTick(() => {
                            this.$root.querySelectorAll('.haven-one-line').forEach((el) => {
                                el.style.removeProperty('font-size');
                                const box = el.parentElement;
                                if (!box || box.clientWidth === 0) return;
                                const boxStyle = window.getComputedStyle(box);
                                const elStyle = window.getComputedStyle(el);
                                const available = box.clientWidth
                                    - parseFloat(boxStyle.paddingLeft) - parseFloat(boxStyle.paddingRight)
                                    - parseFloat(elStyle.paddingLeft) - parseFloat(elStyle.paddingRight);
                                // Measure the text itself (scrollWidth ignores end padding), undoing any entrance-animation scale.
                                const textWidth = () => {
                                    const range = document.createRange();
                                    range.selectNodeContents(el);
                                    const scale = el.offsetWidth ? el.getBoundingClientRect().width / el.offsetWidth : 1;
                                    return range.getBoundingClientRect().width / (scale || 1);
                                };
                                let size = parseFloat(elStyle.fontSize) || 16;
                                const minSize = Math.max(10, size * 0.45);
                                let guard = 0;
                                while (textWidth() > available + 0.5 && size > minSize && guard < 60) {
                                    size -= 1;
                                    el.style.setProperty('font-size', size + 'px', 'important');
                                    guard++;
                                }
                            });
                        });
                    },

                    openInvitation() {
                        if (this.isOpened) return;
                        this.isOpened = true;
                        document.body.classList.remove('stop-scrolling');
                        setTimeout(() => this.fitOneLineNames(), 400);

                        this.playMusic();

                        const heroVideo = document.getElementById('heroVideo');
                        if (heroVideo) {
                            heroVideo.muted = true;
                            heroVideo.defaultMuted = true;
                            heroVideo.playsInline = true;
                            heroVideo.preload = 'auto';
                            heroVideo.loop = false;
                            if (heroVideo.readyState >= 1) {
                                heroVideo.currentTime = 0;
                            }
                            heroVideo.play().then(() => {
                                const songEl = document.getElementById('song');
                                if (songEl && songEl.paused && !this.userPausedMusic) {
                                    this.playMusic();
                                }
                            }).catch(() => { });
                        }

                        // Sync .motionText reveal with 14s video motion climax (matching 3d-silent-haven/index.html)
                        clearTimeout(this.heroFallbackTimer);
                        this.heroFallbackTimer = setTimeout(() => {
                            this.revealHeroText();
                        }, 14500);

                        // Safety fallback to start gentle auto-scroll after video duration
                        clearTimeout(this.autoScrollFallbackTimer);
                        this.autoScrollFallbackTimer = setTimeout(() => {
                            this.triggerInitialAutoScroll();
                        }, 21500);

                        this.scrollTo('.motionSection', 'instant');
                    },

                    revealHeroText() {
                        if (this.heroTextVisible) return;
                        this.heroTextVisible = true;
                        this.$nextTick(() => {
                            this.revealElementsIn(document.querySelector('.motionText'));
                        });
                    },

                    triggerInitialAutoScroll() {
                        if (!this.isOpened || this.hasAutoScrolledOnce) return;
                        this.hasAutoScrolledOnce = true;
                        if (!this.autoScrolling) {
                            this.autoScrolling = true;
                            this.startScroll();
                            this.showToast('Auto scroll aktif');
                        }
                    },

                    revealElementsIn(container) {
                        if (!container) return;
                        container.querySelectorAll('.elementor-invisible').forEach((el) => {
                            this.animateElement(el);
                        });
                    },

                    animateElement(el) {
                        if (!el || !el.classList.contains('elementor-invisible')) return;
                        let anim = 'fadeInUp';
                        let delay = 0;
                        try {
                            const raw = el.getAttribute('data-settings');
                            if (raw) {
                                const cfg = JSON.parse(raw);
                                const isMobile = window.innerWidth < 768;
                                anim = isMobile
                                    ? (cfg._animation_mobile || cfg._animation || 'fadeInUp')
                                    : (cfg._animation || cfg._animation_mobile || 'fadeInUp');
                                delay = parseInt(cfg._animation_delay || 0, 10) || 0;
                            }
                        } catch (e) { }

                        setTimeout(() => {
                            el.classList.remove('elementor-invisible');
                            if (anim && anim !== 'none') {
                                el.classList.add('animated', anim);
                            }
                        }, delay);
                    },

                    initObservers() {
                        const animTargets = Array.from(document.querySelectorAll('.elementor-invisible')).filter(
                            (el) => !el.closest('.motionText') && !el.closest('#cover')
                        );
                        if ('IntersectionObserver' in window) {
                            const animObserver = new IntersectionObserver((entries) => {
                                entries.forEach((entry) => {
                                    if (entry.isIntersecting) {
                                        this.animateElement(entry.target);
                                        animObserver.unobserve(entry.target);
                                    }
                                });
                            }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

                            animTargets.forEach((el) => animObserver.observe(el));
                        } else {
                            animTargets.forEach((el) => this.animateElement(el));
                        }

                        const timelineItems = Array.from(document.querySelectorAll('#story .jet-timeline-item'));
                        const progressEl = document.querySelector('#story .jet-timeline__line-progress');
                        if (timelineItems.length > 0 && 'IntersectionObserver' in window) {
                            const tlObserver = new IntersectionObserver((entries) => {
                                entries.forEach((entry) => {
                                    if (entry.isIntersecting) {
                                        entry.target.classList.add('is--show', 'is--active');
                                        if (progressEl) {
                                            const activeCount = timelineItems.filter((item) => item.classList.contains('is--active')).length;
                                            const pct = Math.min(100, Math.round((activeCount / timelineItems.length) * 100));
                                            progressEl.style.height = pct + '%';
                                        }
                                    }
                                });
                            }, { threshold: 0.18 });

                            timelineItems.forEach((item) => tlObserver.observe(item));
                        } else {
                            timelineItems.forEach((item) => item.classList.add('is--show', 'is--active'));
                            if (progressEl) progressEl.style.height = '100%';
                        }
                    },

                    initLotties() {
                        if (typeof window.lottie === 'undefined') {
                            if (this.lottieRetries < 40) {
                                this.lottieRetries++;
                                setTimeout(() => this.initLotties(), 150);
                            }
                            return;
                        }

                        const rootEl = this.$root.closest('.haven-theme-root') || document.querySelector('.haven-theme-root');
                        const fallbackJsonUrl = (rootEl && rootEl.dataset.lottieUrl) ? rootEl.dataset.lottieUrl : (config.lottieUrl || '');

                        document.querySelectorAll('.elementor-widget-lottie .e-lottie__animation').forEach((target) => {
                            if (target.dataset.lottieLoaded === '1') return;
                            const widget = target.closest('.elementor-widget-lottie');
                            const jsonUrl = widget?.dataset?.lottieUrl || fallbackJsonUrl;
                            if (!jsonUrl) return;

                            target.dataset.lottieLoaded = '1';
                            target.innerHTML = '';
                            try {
                                const anim = window.lottie.loadAnimation({
                                    container: target,
                                    renderer: 'svg',
                                    loop: true,
                                    autoplay: true,
                                    path: jsonUrl,
                                });
                                if (anim && typeof anim.setSpeed === 'function') {
                                    anim.setSpeed(0.7);
                                }
                            } catch (e) { }
                        });
                    },

                    initVideoReplay() {
                        const heroVideo = document.getElementById('heroVideo');
                        const heroSection = document.querySelector('.motionSection');
                        if (!heroVideo || !heroSection) return;

                        heroVideo.loop = false;

                        heroVideo.addEventListener('timeupdate', () => {
                            if (heroVideo.currentTime >= 14.0 && !this.heroTextVisible) {
                                this.revealHeroText();
                            }
                            if (heroVideo.duration && heroVideo.currentTime >= (heroVideo.duration - 0.35)) {
                                this.triggerInitialAutoScroll();
                            }
                        });

                        heroVideo.addEventListener('ended', () => {
                            this.revealHeroText();
                            this.triggerInitialAutoScroll();
                        });

                        let hasLeftHero = false;
                        if ('IntersectionObserver' in window) {
                            const videoObserver = new IntersectionObserver((entries) => {
                                entries.forEach((entry) => {
                                    if (!entry.isIntersecting) {
                                        hasLeftHero = true;
                                        heroVideo.pause();
                                    } else if (hasLeftHero && this.isOpened) {
                                        hasLeftHero = false;
                                        heroVideo.currentTime = 0;
                                        heroVideo.play().catch(() => { });
                                    }
                                });
                            }, { threshold: 0.25 });

                            videoObserver.observe(heroSection);
                        }
                    },

                    initScrollListeners() {
                        const updateProgress = () => {
                            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                            if (docHeight <= 0) {
                                this.scrollProgress = 0;
                                return;
                            }
                            this.scrollProgress = Math.min(100, Math.max(0, Math.round((window.scrollY / docHeight) * 100)));
                        };

                        window.addEventListener('scroll', updateProgress, { passive: true });
                        updateProgress();

                        const cancelAutoOnInteract = (e) => {
                            if (!this.autoScrolling) return;
                            if (e.target && e.target.closest && (e.target.closest('.zipill-panel') || e.target.closest('.haven-bottom-dock'))) {
                                return;
                            }
                            this.autoScrolling = false;
                            this.stopScroll();
                        };

                        window.addEventListener('wheel', cancelAutoOnInteract, { passive: true });
                        window.addEventListener('touchstart', cancelAutoOnInteract, { passive: true });
                        window.addEventListener('keydown', cancelAutoOnInteract, { passive: true });

                        document.addEventListener('visibilitychange', () => {
                            if (document.visibilityState === 'visible' && this.autoScrolling) {
                                this.requestWakeLock();
                            }
                        });
                        window.addEventListener('pagehide', () => this.releaseWakeLock());
                    },

                    playMusic() {
                        const audio = document.getElementById('song');
                        if (!audio) return;

                        this.userPausedMusic = false;
                        if (audio.preload !== 'auto') {
                            audio.preload = 'auto';
                        }
                        if (audio.readyState === 0 && !audio.currentSrc && audio.src) {
                            audio.load();
                        }

                        try {
                            const playPromise = audio.play();
                            if (playPromise && typeof playPromise.then === 'function') {
                                playPromise.then(() => {
                                    this.isPlaying = true;
                                    this.pendingMusicUnlock = false;
                                }).catch(() => {
                                    this.isPlaying = false;
                                    this.armIosAudioUnlock();
                                });
                            } else {
                                this.isPlaying = !audio.paused;
                            }
                        } catch (e) {
                            this.isPlaying = false;
                            this.armIosAudioUnlock();
                        }
                    },

                    armIosAudioUnlock() {
                        if (this.pendingMusicUnlock || this.userPausedMusic) return;
                        this.pendingMusicUnlock = true;

                        const cleanup = () => {
                            window.removeEventListener('touchend', tryUnlock, true);
                            window.removeEventListener('click', tryUnlock, true);
                        };

                        const tryUnlock = () => {
                            if (this.userPausedMusic) {
                                this.pendingMusicUnlock = false;
                                cleanup();
                                return;
                            }
                            const audio = document.getElementById('song');
                            if (!audio) {
                                this.pendingMusicUnlock = false;
                                cleanup();
                                return;
                            }
                            if (audio.preload !== 'auto') {
                                audio.preload = 'auto';
                            }
                            if (audio.readyState === 0 && !audio.currentSrc && audio.src) {
                                audio.load();
                            }
                            try {
                                const p = audio.play();
                                if (p && typeof p.then === 'function') {
                                    p.then(() => {
                                        this.isPlaying = true;
                                        this.pendingMusicUnlock = false;
                                        cleanup();
                                    }).catch(() => { });
                                }
                            } catch (e) { }
                        };

                        window.addEventListener('touchend', tryUnlock, { capture: true, passive: true });
                        window.addEventListener('click', tryUnlock, { capture: true, passive: true });
                    },

                    pauseMusic() {
                        this.userPausedMusic = true;
                        this.pendingMusicUnlock = false;
                        const audio = document.getElementById('song');
                        if (audio) {
                            audio.pause();
                            this.isPlaying = false;
                        }
                    },

                    toggleMusic() {
                        if (this.isPlaying) {
                            this.pauseMusic();
                        } else {
                            this.playMusic();
                        }
                    },

                    toggleMenu() {
                        this.menuCollapsed = !this.menuCollapsed;
                    },

                    scrollTo(selector, behavior = 'smooth') {
                        const el = document.querySelector(selector);
                        if (el) {
                            el.scrollIntoView({ behavior, block: 'start' });
                        }
                    },

                    toggleAutoScroll() {
                        this.autoScrolling = !this.autoScrolling;
                        if (this.autoScrolling) {
                            this.startScroll();
                        } else {
                            this.stopScroll();
                        }
                    },

                    async requestWakeLock() {
                        if (!this.autoScrolling || !('wakeLock' in navigator) || !navigator.wakeLock) return;
                        if (this.wakeLockSentinel && !this.wakeLockSentinel.released) return;

                        try {
                            const sentinel = await navigator.wakeLock.request('screen');
                            if (!this.autoScrolling) {
                                sentinel.release().catch(() => { });
                                return;
                            }
                            this.wakeLockSentinel = sentinel;
                            this.wakeLockActive = true;
                            sentinel.addEventListener('release', () => {
                                if (this.wakeLockSentinel === sentinel) {
                                    this.wakeLockSentinel = null;
                                    this.wakeLockActive = false;
                                }
                            });
                        } catch (e) { }
                    },

                    releaseWakeLock() {
                        const sentinel = this.wakeLockSentinel;
                        this.wakeLockSentinel = null;
                        this.wakeLockActive = false;
                        if (sentinel && !sentinel.released) {
                            sentinel.release().catch(() => { });
                        }
                    },

                    startScroll() {
                        if (this.autoScrollFrame) {
                            cancelAnimationFrame(this.autoScrollFrame);
                            this.autoScrollFrame = null;
                        }
                        this.requestWakeLock();
                        const step = () => {
                            if (!this.autoScrolling) return;
                            const distance = 1.2 * this.scrollSpeed;
                            window.scrollBy({ top: distance, behavior: 'instant' });
                            if ((window.innerHeight + window.scrollY) >= document.documentElement.scrollHeight - 8) {
                                this.autoScrolling = false;
                                this.stopScroll();
                                return;
                            }
                            this.autoScrollFrame = requestAnimationFrame(step);
                        };
                        this.autoScrollFrame = requestAnimationFrame(step);
                    },

                    stopScroll() {
                        if (this.autoScrollFrame) {
                            cancelAnimationFrame(this.autoScrollFrame);
                            this.autoScrollFrame = null;
                        }
                        this.releaseWakeLock();
                    },

                    cycleScrollSpeed() {
                        this.scrollSpeed = this.scrollSpeed >= 3 ? 1 : this.scrollSpeed + 1;
                    },

                    openLightbox(url) {
                        this.lightboxImg = url;
                        this.lightboxOpen = true;
                    },

                    copyToClipboard(text) {
                        if (!text) return;
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(text).then(() => {
                                this.showToast('Berhasil disalin: ' + text);
                            }).catch(() => this.fallbackCopy(text));
                        } else {
                            this.fallbackCopy(text);
                        }
                    },

                    fallbackCopy(text) {
                        try {
                            const ta = document.createElement('textarea');
                            ta.value = text;
                            ta.style.position = 'fixed';
                            ta.style.opacity = '0';
                            document.body.appendChild(ta);
                            ta.select();
                            document.execCommand('copy');
                            ta.remove();
                            this.showToast('Berhasil disalin: ' + text);
                        } catch (e) {
                            this.showToast('Gagal menyalin');
                        }
                    },

                    showToast(msg) {
                        this.toastMessage = msg;
                        this.toastShow = true;
                        clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => {
                            this.toastShow = false;
                        }, 2500);
                    },

                    updateCountdown() {
                        const now = Date.now();
                        const distance = this.targetTime - now;
                        if (distance <= 0) {
                            this.days = 0;
                            this.hours = 0;
                            this.minutes = 0;
                            this.seconds = 0;
                            return;
                        }
                        this.days = Math.floor(distance / (1000 * 60 * 60 * 24));
                        this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        this.seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    }
                };
            };
        </script>
        <script>
            /* Guest photobooth: camera (or a gallery photo) + invitation frame, saved as a 1080x1920 JPEG. */
            window.havenPhotobooth = function (cfg) {
                const W = 1080, H = 1920;
                const FILTERS = [
                    { key: 'original', label: 'Original', css: 'none' },
                    { key: 'hangat', label: 'Hangat', css: 'sepia(0.22) saturate(1.12) brightness(1.03)' },
                    { key: 'cerah', label: 'Cerah', css: 'brightness(1.08) contrast(1.05) saturate(1.15)' },
                    { key: 'lembut', label: 'Lembut', css: 'brightness(1.07) contrast(0.9) saturate(0.92)' },
                    { key: 'klasik', label: 'Klasik', css: 'sepia(0.5) contrast(1.06) brightness(0.98)' },
                    { key: 'mono', label: 'Hitam Putih', css: 'grayscale(1) contrast(1.12)' },
                ];
                // Non-reactive state (Alpine must not proxy MediaStream / canvases)
                let stream = null, resultBlob = null, flowers = null, fonts = null, customFrame = null;

                const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
                const hexRgb = (hex) => { const h = hex.replace('#', ''); const f = h.length === 3 ? h.split('').map((c) => c + c).join('') : h; return [0, 2, 4].map((i) => parseInt(f.substr(i, 2), 16)); };

                // CSS filter list -> one affine colour matrix (W3C Filter Effects formulas)
                const filterMatrix = (css) => {
                    let m = [1, 0, 0, 0, 1, 0, 0, 0, 1], t = [0, 0, 0];
                    const apply = (n, o) => {
                        const mul = (a, b) => [0, 1, 2].flatMap((r) => [0, 1, 2].map((c) => a[r * 3] * b[c] + a[r * 3 + 1] * b[3 + c] + a[r * 3 + 2] * b[6 + c]));
                        const nt = [0, 1, 2].map((r) => n[r * 3] * t[0] + n[r * 3 + 1] * t[1] + n[r * 3 + 2] * t[2] + o[r]);
                        m = mul(n, m); t = nt;
                    };
                    (css.match(/[a-z-]+\([^)]*\)/g) || []).forEach((fn) => {
                        const name = fn.split('(')[0], v = parseFloat(fn.split('(')[1]);
                        if (name === 'brightness') apply([v, 0, 0, 0, v, 0, 0, 0, v], [0, 0, 0]);
                        else if (name === 'contrast') { const o = (0.5 - 0.5 * v) * 255; apply([v, 0, 0, 0, v, 0, 0, 0, v], [o, o, o]); }
                        else if (name === 'saturate') apply([0.213 + 0.787 * v, 0.715 - 0.715 * v, 0.072 - 0.072 * v, 0.213 - 0.213 * v, 0.715 + 0.285 * v, 0.072 - 0.072 * v, 0.213 - 0.213 * v, 0.715 - 0.715 * v, 0.072 + 0.928 * v], [0, 0, 0]);
                        else if (name === 'sepia') { const s = 1 - v; apply([0.393 + 0.607 * s, 0.769 - 0.769 * s, 0.189 - 0.189 * s, 0.349 - 0.349 * s, 0.686 + 0.314 * s, 0.168 - 0.168 * s, 0.272 - 0.272 * s, 0.534 - 0.534 * s, 0.131 + 0.869 * s], [0, 0, 0]); }
                        else if (name === 'grayscale') { const s = 1 - v; apply([0.2126 + 0.7874 * s, 0.7152 - 0.7152 * s, 0.0722 - 0.0722 * s, 0.2126 - 0.2126 * s, 0.7152 + 0.2848 * s, 0.0722 - 0.0722 * s, 0.2126 - 0.2126 * s, 0.7152 - 0.7152 * s, 0.0722 + 0.9278 * s], [0, 0, 0]); }
                    });
                    return { m, t };
                };
                const applyFilter = (ctx, css) => {
                    if (!css || css === 'none') return;
                    const { m, t } = filterMatrix(css);
                    const img = ctx.getImageData(0, 0, W, H), p = img.data;
                    for (let i = 0; i < p.length; i += 4) {
                        const r = p[i], g = p[i + 1], b = p[i + 2];
                        p[i] = m[0] * r + m[1] * g + m[2] * b + t[0];
                        p[i + 1] = m[3] * r + m[4] * g + m[5] * b + t[1];
                        p[i + 2] = m[6] * r + m[7] * g + m[8] * b + t[2];
                    }
                    ctx.putImageData(img, 0, 0);
                };
                const drawCover = (ctx, src, sw, sh, mirror) => {
                    const s = Math.max(W / sw, H / sh), dw = sw * s, dh = sh * s;
                    ctx.save();
                    if (mirror) { ctx.translate(W, 0); ctx.scale(-1, 1); }
                    ctx.drawImage(src, (W - dw) / 2, (H - dh) / 2, dw, dh);
                    ctx.restore();
                };
                const loadImage = (url) => new Promise((resolve) => { const i = new Image(); i.onload = () => resolve(i); i.onerror = () => resolve(null); i.src = url; });
                // Duotone the sketch flowers with the invitation's text colour (same idea as the page's ornament tint)
                const tint = (img, hex) => {
                    const c = document.createElement('canvas'); c.width = img.naturalWidth; c.height = img.naturalHeight;
                    const x = c.getContext('2d'); x.drawImage(img, 0, 0);
                    if (!hex) return c;
                    const [tr, tg, tb] = hexRgb(hex), light = [251, 246, 238];
                    const d = x.getImageData(0, 0, c.width, c.height), p = d.data;
                    for (let i = 0; i < p.length; i += 4) {
                        if (!p[i + 3]) continue;
                        const l = (0.299 * p[i] + 0.587 * p[i + 1] + 0.114 * p[i + 2]) / 255;
                        const mix = (base, li) => l < 0.5 ? base * (0.45 + 1.1 * l) : base + (li - base) * ((l - 0.5) / 0.5);
                        p[i] = mix(tr, light[0]); p[i + 1] = mix(tg, light[1]); p[i + 2] = mix(tb, light[2]);
                    }
                    x.putImageData(d, 0, 0);
                    return c;
                };
                const sprig = (ctx, img, x, y, deg, height) => {
                    if (!img) return;
                    const w = height * img.width / img.height;
                    ctx.save(); ctx.translate(x, y); ctx.rotate(deg * Math.PI / 180);
                    ctx.drawImage(img, -w / 2, -height, w, height);
                    ctx.restore();
                };
                const fitFont = (ctx, text, family, start, min, maxWidth) => {
                    let size = start;
                    ctx.font = `${size}px ${family}`;
                    while (ctx.measureText(text).width > maxWidth && size > min) { size -= 4; ctx.font = `${size}px ${family}`; }
                    return size;
                };

                return {
                    isOpen: false, step: 'camera', facing: 'user', streaming: false, canFlip: false, error: '', busy: false,
                    timer: 0, countdown: 0, flash: false, filter: 'original', frame: cfg.customFrame ? 'custom' : 'bunga', resultUrl: '', canShare: false, saving: false,
                    filters: FILTERS,
                    frames: (cfg.customFrame ? [{ key: 'custom', label: 'Bingkai Undangan' }] : []).concat([{ key: 'bunga', label: 'Bingkai Bunga' }, { key: 'klasik', label: 'Bingkai Klasik' }]),

                    currentCss() { const f = FILTERS.find((x) => x.key === this.filter); return f ? f.css : 'none'; },
                    videoStyle() { return 'filter:' + this.currentCss() + ';transform:' + (this.facing === 'user' ? 'scaleX(-1)' : 'none'); },

                    async open() {
                        if (this.isOpen) return;
                        this.isOpen = true; this.step = 'camera'; this.error = '';
                        document.documentElement.classList.add('haven-pb-lock');
                        window.dispatchEvent(new CustomEvent('photobooth-opened'));
                        this.$nextTick(() => this.drawFrame());
                        this.prepare().then(() => this.drawFrame());
                        this.startCamera();
                    },
                    close() {
                        this.stopCamera();
                        this.isOpen = false; this.countdown = 0; this.busy = false;
                        document.documentElement.classList.remove('haven-pb-lock');
                        this.clearResult();
                    },
                    async prepare() {
                        if (cfg.customFrame && customFrame === null) {
                            customFrame = (await loadImage(cfg.customFrame)) || false;
                            if (!customFrame) {
                                // Uploaded frame missing: fall back to the theme frames
                                this.frames = this.frames.filter((f) => f.key !== 'custom');
                                if (this.frame === 'custom') this.frame = 'bunga';
                            }
                        }
                        if (!flowers) {
                            const [a, b] = await Promise.all([loadImage(cfg.flowerA), loadImage(cfg.flowerB)]);
                            flowers = { a: a ? tint(a, cfg.tint) : null, b: b ? tint(b, cfg.tint) : null };
                        }
                        if (!fonts) {
                            const pick = (sel, fallback) => { const el = document.querySelector(sel); return el ? getComputedStyle(el).fontFamily : fallback; };
                            fonts = {
                                title: pick('.custom-font-cover .elementor-heading-title', '"Great Vibes", cursive'),
                                text: pick('.elementor-element-3b6b22a0 .elementor-heading-title', '"Caudex", serif'),
                            };
                            if (document.fonts && document.fonts.load) {
                                await Promise.race([
                                    Promise.all([document.fonts.load(`120px ${fonts.title}`, cfg.title), document.fonts.load(`56px ${fonts.text}`, cfg.subtitle + cfg.date)]).catch(() => {}),
                                    sleep(2500),
                                ]);
                            }
                        }
                    },
                    drawFrame() {
                        const c = this.$refs.overlay; if (!c) return;
                        const ctx = c.getContext('2d');
                        const f = fonts || { title: '"Great Vibes", cursive', text: '"Caudex", serif' };
                        const ink = '#FFFDF8', line = 'rgba(243, 230, 196, 0.95)';
                        ctx.clearRect(0, 0, W, H);
                        if (this.frame === 'custom') {
                            // Couple's own frame, scaled to cover 1080x1920 (drawn once it has loaded)
                            if (customFrame) drawCover(ctx, customFrame, customFrame.naturalWidth, customFrame.naturalHeight, false);
                            return;
                        }
                        ctx.textAlign = 'center'; ctx.textBaseline = 'alphabetic';
                        const bunga = this.frame === 'bunga';

                        // Soft shade behind the text block for legibility
                        const shade = bunga ? ctx.createLinearGradient(0, 0, 0, H * 0.48) : ctx.createLinearGradient(0, H, 0, H * 0.55);
                        shade.addColorStop(0, 'rgba(22, 10, 8, 0.55)'); shade.addColorStop(1, 'rgba(22, 10, 8, 0)');
                        ctx.fillStyle = shade; ctx.fillRect(0, 0, W, H);

                        // Double border
                        ctx.strokeStyle = line;
                        const box = (inset, r, lw) => { ctx.lineWidth = lw; ctx.beginPath(); if (ctx.roundRect) ctx.roundRect(inset, inset, W - inset * 2, H - inset * 2, r); else ctx.rect(inset, inset, W - inset * 2, H - inset * 2); ctx.stroke(); };
                        box(44, 30, 3); box(60, 20, 1.5);

                        if (bunga && flowers) {
                            sprig(ctx, flowers.a, 22, 22, 138, 500);
                            sprig(ctx, flowers.b, W - 26, H - 26, -45, 560);
                            sprig(ctx, flowers.b, 26, H - 26, 45, 380);
                        }

                        ctx.shadowColor = 'rgba(0, 0, 0, 0.55)'; ctx.shadowBlur = 18; ctx.fillStyle = ink;
                        const y0 = bunga ? 470 : H - 480;
                        fitFont(ctx, cfg.subtitle, f.text, 54, 34, 860);
                        ctx.fillText(cfg.subtitle, W / 2, y0);
                        fitFont(ctx, cfg.title, f.title, 150, 64, 880);
                        ctx.fillText(cfg.title, W / 2, y0 + 165);
                        if (cfg.date) { fitFont(ctx, cfg.date, f.text, 58, 34, 760); ctx.fillText(cfg.date, W / 2, y0 + 275); }
                        if (cfg.hashtag) { fitFont(ctx, cfg.hashtag, f.text, 44, 28, 700); ctx.fillText(cfg.hashtag, W / 2, bunga ? H - 120 : y0 + 365); }
                        ctx.shadowBlur = 0; ctx.shadowColor = 'transparent';
                    },
                    async startCamera() {
                        this.stopCamera(); this.error = '';
                        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                            this.error = 'Kamera tidak bisa dibuka di browser ini. Pilih foto dari galeri dengan tombol di kiri bawah.';
                            return;
                        }
                        try {
                            const s = await navigator.mediaDevices.getUserMedia({ video: { facingMode: this.facing, width: { ideal: 1920 }, height: { ideal: 1080 } }, audio: false });
                            if (!this.isOpen || this.step !== 'camera') { s.getTracks().forEach((t) => t.stop()); return; }
                            stream = s;
                            const v = this.$refs.video; v.srcObject = s;
                            await v.play().catch(() => {});
                            this.streaming = true;
                            const devices = await navigator.mediaDevices.enumerateDevices().catch(() => []);
                            this.canFlip = devices.filter((d) => d.kind === 'videoinput').length > 1;
                        } catch (e) {
                            this.streaming = false;
                            this.error = e && (e.name === 'NotAllowedError' || e.name === 'SecurityError')
                                ? 'Izin kamera ditolak. Izinkan akses kamera di pengaturan browser, atau pilih foto dari galeri.'
                                : 'Kamera tidak dapat dibuka. Coba lagi, atau pilih foto dari galeri.';
                        }
                    },
                    stopCamera() {
                        if (stream) { stream.getTracks().forEach((t) => t.stop()); stream = null; }
                        this.streaming = false;
                        if (this.$refs.video) this.$refs.video.srcObject = null;
                    },
                    flip() { this.facing = this.facing === 'user' ? 'environment' : 'user'; this.startCamera(); },
                    async shoot() {
                        if (this.busy || !this.streaming) return;
                        this.busy = true;
                        for (let n = this.timer; n > 0; n--) {
                            this.countdown = n; await sleep(1000);
                            if (!this.isOpen) { this.countdown = 0; this.busy = false; return; }
                        }
                        this.countdown = 0;
                        const v = this.$refs.video;
                        if (!v.videoWidth) { this.busy = false; return; }
                        this.flash = true; setTimeout(() => { this.flash = false; }, 160);
                        await this.compose(v, v.videoWidth, v.videoHeight, this.facing === 'user');
                        this.busy = false;
                    },
                    async fromFile(event) {
                        const file = event.target.files && event.target.files[0];
                        event.target.value = '';
                        if (!file) return;
                        this.busy = true;
                        const url = URL.createObjectURL(file);
                        const img = await loadImage(url);
                        URL.revokeObjectURL(url);
                        if (img) await this.compose(img, img.naturalWidth, img.naturalHeight, false);
                        else this.error = 'Foto tidak bisa dibaca. Coba pilih foto lain.';
                        this.busy = false;
                    },
                    async compose(src, sw, sh, mirror) {
                        await this.prepare(); this.drawFrame();
                        const c = document.createElement('canvas'); c.width = W; c.height = H;
                        const ctx = c.getContext('2d');
                        ctx.fillStyle = '#000'; ctx.fillRect(0, 0, W, H);
                        drawCover(ctx, src, sw, sh, mirror);
                        applyFilter(ctx, this.currentCss());
                        ctx.drawImage(this.$refs.overlay, 0, 0);
                        const blob = await new Promise((r) => c.toBlob(r, 'image/jpeg', 0.92));
                        if (!blob) { this.error = 'Gagal membuat foto. Coba lagi.'; return; }
                        this.clearResult();
                        resultBlob = blob;
                        this.resultUrl = URL.createObjectURL(blob);
                        try { this.canShare = !!(navigator.canShare && navigator.canShare({ files: [this.resultFile()] })); } catch (e) { this.canShare = false; }
                        this.stopCamera();
                        this.step = 'result';
                    },
                    resultFile() { return new File([resultBlob], cfg.filename, { type: 'image/jpeg' }); },
                    clearResult() { if (this.resultUrl) URL.revokeObjectURL(this.resultUrl); this.resultUrl = ''; resultBlob = null; this.canShare = false; },
                    retake() { this.clearResult(); this.step = 'camera'; this.error = ''; this.startCamera(); },
                    download() {
                        if (!this.resultUrl) return;
                        const a = document.createElement('a'); a.href = this.resultUrl; a.download = cfg.filename;
                        document.body.appendChild(a); a.click(); a.remove();
                    },
                    async share() {
                        if (!resultBlob || !navigator.share) return;
                        try { await navigator.share({ files: [this.resultFile()], title: cfg.subtitle + ' ' + cfg.title }); } catch (e) { /* cancelled */ }
                    },
                };
            };
        </script>
    @endpush
@endonce

@php
    $assetBase = 'themes/3d-silent-haven/assets/';
    $isDemoMode = !$invitation->exists;
    $styles = $invitation->custom_styles ?? [];
    $eventType = $invitation->event_type ?? ($styles['event_type'] ?? 'both');
    $nameOrder = $styles['name_order'] ?? 'groom_first';

    // Couple data & ordering
    $groomNick = $invitation->groom_nickname ?: 'Diky';
    $groomFull = $invitation->groom_name ?: 'M. Diky Alhafizh';
    $brideNick = $invitation->bride_nickname ?: 'Yuni';
    $brideFull = $invitation->bride_name ?: 'Tri Wahyuni';

    $formatParents = function (?string $father, ?string $mother, string $defaultFather = 'Nama Ayah', string $defaultMother = 'Nama Ibu'): string {
        $f = trim((string) $father);
        $m = trim((string) $mother);
        if ($f === '' && $m === '') {
            return 'Bpk. ' . $defaultFather . ' & Ibu ' . $defaultMother;
        }
        $fFormatted = $f !== '' ? (preg_match('/^(bpk|bapak|h\.|hj\.|prof\.|dr\.)/i', $f) ? $f : 'Bpk. ' . $f) : '';
        $mFormatted = $m !== '' ? (preg_match('/^(ibu|ny\.|hj\.|prof\.|dr\.)/i', $m) ? $m : 'Ibu ' . $m) : '';
        return collect([$fFormatted, $mFormatted])->filter()->implode(' & ');
    };

    $groomParents = $formatParents($invitation->groom_father, $invitation->groom_mother, 'Lorem', 'Lorema');
    $brideParents = $formatParents($invitation->bride_father, $invitation->bride_mother, 'Lorem', 'Lorema');

    $groomIgRaw = ltrim(trim((string) ($invitation->instagram_groom ?? '')), '@');
    $brideIgRaw = ltrim(trim((string) ($invitation->instagram_bride ?? '')), '@');

    $groomPhotoUrl = $invitation->groom_photo
        ? img_url($invitation->groom_photo)
        : ($isDemoMode ? asset($assetBase . 'img/IMG_0172.jpg') : null);
    $bridePhotoUrl = $invitation->bride_photo
        ? img_url($invitation->bride_photo)
        : ($isDemoMode ? asset($assetBase . 'img/IMG_0246.jpg') : null);

    $groomChildLabel = trim((string) ($styles['groom_child_order'] ?? '')) !== ''
        ? trim((string) $styles['groom_child_order'])
        : 'Putra Pertama Dari';
    $brideChildLabel = trim((string) ($styles['bride_child_order'] ?? '')) !== ''
        ? trim((string) $styles['bride_child_order'])
        : 'Putri Pertama Dari';

    if ($nameOrder === 'bride_first') {
        $firstPerson = [
            'nick' => $brideNick,
            'full' => $brideFull,
            'photo' => $bridePhotoUrl,
            'childLabel' => $brideChildLabel,
            'parents' => $brideParents,
            'ig' => $brideIgRaw,
            'spanClass' => 'wds-jfb-typography-meta-_nama_lengkap_wanita',
            'imgClass' => 'attachment-full size-full wp-image-1991',
        ];
        $secondPerson = [
            'nick' => $groomNick,
            'full' => $groomFull,
            'photo' => $groomPhotoUrl,
            'childLabel' => $groomChildLabel,
            'parents' => $groomParents,
            'ig' => $groomIgRaw,
            'spanClass' => 'wds-jfb-typography-meta-_nama_lengkap_pria',
            'imgClass' => 'attachment-full size-full wp-image-1992',
        ];
        $firstNick = $brideNick;
        $secondNick = $groomNick;
    } else {
        $firstPerson = [
            'nick' => $groomNick,
            'full' => $groomFull,
            'photo' => $groomPhotoUrl,
            'childLabel' => $groomChildLabel,
            'parents' => $groomParents,
            'ig' => $groomIgRaw,
            'spanClass' => 'wds-jfb-typography-meta-_nama_lengkap_pria',
            'imgClass' => 'attachment-full size-full wp-image-1992',
        ];
        $secondPerson = [
            'nick' => $brideNick,
            'full' => $brideFull,
            'photo' => $bridePhotoUrl,
            'childLabel' => $brideChildLabel,
            'parents' => $brideParents,
            'ig' => $brideIgRaw,
            'spanClass' => 'wds-jfb-typography-meta-_nama_lengkap_wanita',
            'imgClass' => 'attachment-full size-full wp-image-1991',
        ];
        $firstNick = $groomNick;
        $secondNick = $brideNick;
    }

    $coverSubtitle = !empty($styles['cover_subtitle']) ? $styles['cover_subtitle'] : 'The Wedding Of';
    $coupleTitle = !empty($styles['cover_title']) ? $styles['cover_title'] : ($firstNick . ' & ' . $secondNick);
    $coverPhotoUrl = $invitation->cover_image
        ? img_url($invitation->cover_image)
        : ($isDemoMode ? asset($assetBase . 'img/IMG_9903-1.jpg') : null);
    $showHashtag = array_key_exists('hashtag_enabled', $styles) ? (bool) $styles['hashtag_enabled'] : true;
    $defaultHashtag = '#' . (preg_replace('/[^A-Za-z0-9]/', '', $firstNick . $secondNick) ?: 'WeddingDay');
    $rawHashtag = trim((string) ($styles['hashtag'] ?? $invitation->hashtag ?? ''));
    $hashtag = $rawHashtag !== '' ? (str_starts_with($rawHashtag, '#') ? $rawHashtag : '#' . $rawHashtag) : $defaultHashtag;
    $showTurutMengundang = array_key_exists('turut_mengundang_enabled', $styles) ? (bool) $styles['turut_mengundang_enabled'] : true;
    $turutMengundangText = trim((string) ($styles['turut_mengundang'] ?? ''));

    // Dates, countdown & calendar
    $mainDateObj = $invitation->event_date;
    if (!$mainDateObj && !empty($styles['event_date'])) {
        try {
            $mainDateObj = \Carbon\Carbon::parse($styles['event_date']);
        } catch (\Throwable $e) {
        }
    }
    if (!$mainDateObj) {
        if ($eventType === 'resepsi_only') {
            $mainDateObj = $invitation->resepsi_date ? \Carbon\Carbon::parse($invitation->resepsi_date) : null;
        } else {
            $mainDateObj = $invitation->akad_date
                ? \Carbon\Carbon::parse($invitation->akad_date)
                : ($invitation->resepsi_date ? \Carbon\Carbon::parse($invitation->resepsi_date) : null);
        }
    }
    $displayDate = $mainDateObj ? $mainDateObj->format('d . m . Y') : '15 . 09 . 2026';

    $targetTimestamp = $invitation->countdownTimestamp();

    $mainAddress = ($eventType === 'resepsi_only')
        ? ($invitation->resepsi_address ?? $invitation->resepsi_venue ?? '')
        : ($invitation->akad_address ?? $invitation->akad_venue ?? $invitation->resepsi_address ?? '');

    $googleCalendarUrl = 'https://www.google.com/calendar/render?' . http_build_query([
        'action' => 'TEMPLATE',
        'text' => 'Pernikahan ' . $coupleTitle,
        'dates' => $invitation->googleCalendarDates('primary', 4),
        'details' => 'Undangan Pernikahan ' . $groomFull . ' & ' . $brideFull,
        'location' => $mainAddress,
    ]);

    $formatEventTime = fn (?string $time, string $fallback = '08:00'): string => $invitation->formatCustomTime($time, $fallback, true);

    // Music
    $musicRaw = $invitation->background_music;
    if (!empty($musicRaw)) {
        $musicSrc = str_starts_with($musicRaw, 'http')
            ? $musicRaw
            : img_url($musicRaw);
    } else {
        $musicSrc = asset($assetBase . 'media/Arsy-Widianto-Tiara-Andini-Terindah-Di-Dunia.mp3');
    }
    $musicExt = strtolower(pathinfo((string) parse_url($musicSrc, PHP_URL_PATH), PATHINFO_EXTENSION));
    $musicMime = match ($musicExt) {
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'm4a' => 'audio/mp4',
        'aac' => 'audio/aac',
        'webm' => 'audio/webm',
        default => 'audio/mpeg',
    };

    // Event & Feature Visibility
    $showAkad = in_array($eventType, ['akad_only', 'both']) && ($invitation->akad_date || $invitation->akad_venue || $invitation->akad_maps_link || !isset($styles['event_type']));
    $showResepsi = in_array($eventType, ['resepsi_only', 'both']) && ($invitation->resepsi_date || $invitation->resepsi_venue || $invitation->resepsi_maps_link || !isset($styles['event_type']));
    $unduhDate = $styles['unduh_mantu_date'] ?? $invitation->unduh_mantu_date ?? null;
    $unduhVenue = $styles['unduh_mantu_venue'] ?? $invitation->unduh_mantu_venue ?? null;
    $showUnduhMantu = !empty($unduhDate) || !empty($unduhVenue);
    $streamingLink = $styles['streaming_link'] ?? $invitation->streaming_link ?? null;
    $showStreaming = !empty($streamingLink);

    $showCountdown = (bool) ($styles['countdown_enabled'] ?? true);
    $showGallery = (bool) ($invitation->enable_gallery ?? true);
    $showGift = (bool) ($invitation->enable_gift ?? !empty($invitation->bank_accounts));
    $showRsvp = (bool) (($invitation->enable_rsvp ?? true) || ($invitation->enable_wishes ?? true));

    // Text blocks
    $welcomeMessage = !empty($styles['welcome_message'])
        ? $styles['welcome_message']
        : 'Dengan memohon rahmat dan ridho Allah Swt. kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan putra-putri kami:';
    $quoteVerse = trim((string) ($styles['quran_verse'] ?? '')) !== ''
        ? $styles['quran_verse']
        : '“Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”';
    $quranRef = array_key_exists('quran_ref', $styles)
        ? trim((string) ($styles['quran_ref'] ?? ''))
        : 'Q.S Ar-Rum : 21';

    // Gallery & Optional Photos
    $uploadedPhotos = $invitation->relationLoaded('photos') ? $invitation->photos : $invitation->photos()->get();
    $demoGalleryFiles = [
        'img/IMG_0065.jpg',
        'img/IMG_0085.jpg',
        'img/IMG_0098.jpg',
        'img/IMG_0110.jpg',
        'img/IMG_0146.jpg',
        'img/IMG_0160.jpg',
        'img/IMG_0172-6f8f52.jpg',
        'img/IMG_0198.jpg',
        'img/IMG_0250-b5823b.jpg',
        'img/IMG_0261.jpg',
    ];
    if ($uploadedPhotos->count() > 0) {
        $galleryPhotos = $uploadedPhotos->map(fn ($p) => img_url($p->path))->values()->all();
    } elseif ($isDemoMode) {
        $galleryPhotos = array_map(fn ($f) => asset($assetBase . $f), $demoGalleryFiles);
    } else {
        $galleryPhotos = [];
    }
    // Gallery collage: keep each photo's own proportion (wide photos span the full row)
    $readImageRatio = function (?string $absolutePath): ?float {
        if (!$absolutePath || !is_file($absolutePath)) {
            return null;
        }
        try {
            return \Illuminate\Support\Facades\Cache::rememberForever(
                'img-ratio:' . md5($absolutePath . '|' . filemtime($absolutePath)),
                function () use ($absolutePath) {
                    $size = @getimagesize($absolutePath);

                    return ($size && $size[1] > 0) ? round($size[0] / $size[1], 4) : null;
                }
            );
        } catch (\Throwable $e) {
            return null;
        }
    };
    if ($uploadedPhotos->count() > 0) {
        $galleryRatios = $uploadedPhotos->map(fn ($p) => $readImageRatio(\Illuminate\Support\Facades\Storage::disk('public')->path($p->path)))->values()->all();
    } elseif ($isDemoMode) {
        $galleryRatios = array_map(fn ($f) => $readImageRatio(public_path($assetBase . $f)), $demoGalleryFiles);
    } else {
        $galleryRatios = [];
    }
    $galleryItems = [];
    foreach ($galleryPhotos as $gIdx => $gUrl) {
        $ratio = $galleryRatios[$gIdx] ?? null;
        $galleryItems[] = [
            'url' => $gUrl,
            'wide' => $ratio !== null && $ratio >= 1.2,
            'ratio' => $ratio !== null ? max(1.2, min(2.4, $ratio)) : null,
        ];
    }
    $showGallery = $showGallery && (count($galleryPhotos) > 0 || !empty($styles['youtube_url']));

    $youtubeEmbedUrl = null;
    $youtubeRaw = trim((string) ($styles['youtube_url'] ?? ''));
    if ($youtubeRaw !== '') {
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,15})~', $youtubeRaw, $ytMatch)) {
            $youtubeEmbedUrl = 'https://www.youtube.com/embed/' . $ytMatch[1] . '?rel=0';
        } elseif (str_starts_with($youtubeRaw, 'https://www.youtube.com/embed/') || str_starts_with($youtubeRaw, 'https://www.youtube-nocookie.com/embed/')) {
            $youtubeEmbedUrl = $youtubeRaw;
        }
    }

    $quoteImageRaw = $styles['quote_image'] ?? null;
    $quotePhotoUrl = !empty($quoteImageRaw)
        ? img_url($quoteImageRaw)
        : ($isDemoMode ? asset($assetBase . 'img/IMG_0250.jpg') : null);

    $closingImageRaw = $styles['closing_image'] ?? null;
    $closingPhotoUrl = !empty($closingImageRaw)
        ? img_url($closingImageRaw)
        : ($isDemoMode ? asset($assetBase . 'img/IMG_9928-1.jpg') : null);

    // Love Story
    $defaultStories = [
        [
            'date' => '2023',
            'title' => 'Awal yang Gak Disangka',
            'description' => 'Semua berawal dari hal sederhana—entah itu chat random, ketemu tanpa sengaja, atau cuma “iseng kenal”. Tapi dari situ, perlahan tumbuh rasa yang gak pernah direncanakan.',
            'image' => $isDemoMode ? asset($assetBase . 'img/IMG_9873-1.jpg') : null,
        ],
        [
            'date' => '2024',
            'title' => 'Makin Dekat, Makin Nyaman',
            'description' => 'Hari-hari mulai diisi dengan cerita, tawa, dan perhatian kecil. Dari yang awalnya biasa aja, jadi tempat pulang paling nyaman.',
            'image' => $isDemoMode ? asset($assetBase . 'img/IMG_9875.jpg') : null,
        ],
        [
            'date' => '2025',
            'title' => 'Melewati Segalanya Bareng',
            'description' => 'Gak selalu mulus, ada beda pendapat, ada jarak, ada ujian. Tapi justru di situ, cinta makin kuat karena selalu pilih untuk bertahan.',
            'image' => $isDemoMode ? asset($assetBase . 'img/IMG_9881.jpg') : null,
        ],
    ];
    $filteredStories = (is_array($invitation->love_story) && !empty($invitation->love_story))
        ? array_values(array_filter($invitation->love_story, function ($story) {
            if (!is_array($story)) {
                return false;
            }
            return trim((string) ($story['title'] ?? '')) !== ''
                || trim((string) ($story['description'] ?? ($story['story'] ?? ''))) !== ''
                || trim((string) ($story['date'] ?? '')) !== '';
        }))
        : [];
    $rawStories = !empty($filteredStories)
        ? $filteredStories
        : ($isDemoMode ? $defaultStories : []);
    $demoStoryFallback = [
        asset($assetBase . 'img/IMG_9873-1.jpg'),
        asset($assetBase . 'img/IMG_9875.jpg'),
        asset($assetBase . 'img/IMG_9881.jpg'),
    ];
    $loveStories = collect($rawStories)->values()->map(function ($story, $idx) use ($galleryPhotos, $isDemoMode, $demoStoryFallback) {
        $fallbackImg = count($galleryPhotos) > 0
            ? $galleryPhotos[$idx % count($galleryPhotos)]
            : ($isDemoMode ? $demoStoryFallback[$idx % count($demoStoryFallback)] : null);
        $rawImg = $story['image'] ?? null;
        $resolvedImg = null;
        if (!empty($rawImg)) {
            $resolvedImg = (str_starts_with($rawImg, 'http') || str_starts_with($rawImg, '/'))
                ? $rawImg
                : img_url($rawImg);
        } elseif ($isDemoMode || count($galleryPhotos) > 0) {
            $resolvedImg = $fallbackImg;
        }
        return [
            'date' => $story['date'] ?? date('Y'),
            'title' => $story['title'] ?? 'Momen Spesial',
            'description' => $story['description'] ?? ($story['story'] ?? ''),
            'image' => $resolvedImg,
        ];
    })->all();
    $showLoveStory = count($loveStories) > 0;

    // Wedding Gift Accounts
    // Physical gift card: recipient & address set in the Builder, with defaults
    $giftAddressEnabled = ! array_key_exists('gift_address_enabled', $styles) || (bool) $styles['gift_address_enabled'];
    $giftAddress = trim((string) ($styles['gift_address'] ?? '')) ?: trim((string) $mainAddress);
    $giftRecipient = trim((string) ($styles['gift_recipient'] ?? '')) ?: trim($firstNick . ' & ' . $secondNick, ' &');
    if (! $giftAddressEnabled) {
        $giftAddress = '';
    }
    $defaultBanks = [
        ['bank' => 'BCA', 'account_number' => '1234567890', 'account_name' => $groomFull],
        ['bank' => 'BNI', 'account_number' => '0987654321', 'account_name' => $brideFull],
    ];
    $bankAccounts = (!empty($invitation->bank_accounts) && is_array($invitation->bank_accounts))
        ? array_values(array_filter($invitation->bank_accounts, fn ($acc) => !empty($acc['account_number']) || !empty($acc['bank'])))
        : ($showGift && $isDemoMode ? $defaultBanks : []);

    $resolveBankLogo = function (?string $bankName) use ($assetBase): ?string {
        $b = strtolower(trim((string) $bankName));
        if (str_contains($b, 'bca syariah') || $b === 'bcas') {
            return asset($assetBase . 'img/logo-bcas-full-color-1.png');
        }
        if (str_contains($b, 'bca')) {
            return asset($assetBase . 'img/1200px-Bank_Central_Asia.svg-1.png');
        }
        if (str_contains($b, 'bni')) {
            return asset($assetBase . 'img/bank_bni-1.png');
        }
        if (str_contains($b, 'aceh')) {
            return asset($assetBase . 'img/bank_bank-aceh-1.png');
        }
        return null;
    };

    // Banks without an image logo get a wordmark badge in the bank's own colors
    $resolveBankBadge = function (?string $bankName): array {
        $raw = trim((string) $bankName);
        $b = strtolower($raw);
        $brands = [
            'bri' => ['label' => 'BRI', 'bg' => '#00529C', 'fg' => '#FFFFFF', 'accent' => '#F37021'],
            'mandiri' => ['label' => 'mandiri', 'bg' => '#003D79', 'fg' => '#FFFFFF', 'accent' => '#FFB700'],
            'bsi' => ['label' => 'BSI', 'bg' => '#00A39D', 'fg' => '#FFFFFF', 'accent' => '#F8AD3C'],
            'syariah indonesia' => ['label' => 'BSI', 'bg' => '#00A39D', 'fg' => '#FFFFFF', 'accent' => '#F8AD3C'],
            'btn' => ['label' => 'BTN', 'bg' => '#0057A8', 'fg' => '#FFFFFF', 'accent' => '#F7B500'],
            'cimb' => ['label' => 'CIMB Niaga', 'bg' => '#7A0016', 'fg' => '#FFFFFF', 'accent' => '#FFFFFF'],
            'permata' => ['label' => 'PermataBank', 'bg' => '#00843D', 'fg' => '#FFFFFF', 'accent' => '#C8102E'],
            'danamon' => ['label' => 'Danamon', 'bg' => '#003F87', 'fg' => '#FFFFFF', 'accent' => '#F7A21B'],
            'jago' => ['label' => 'Jago', 'bg' => '#FDB813', 'fg' => '#1C1C1C', 'accent' => '#1C1C1C'],
            'seabank' => ['label' => 'SeaBank', 'bg' => '#EE4D2D', 'fg' => '#FFFFFF', 'accent' => '#FFFFFF'],
            'dana' => ['label' => 'DANA', 'bg' => '#108EE9', 'fg' => '#FFFFFF', 'accent' => '#FFFFFF'],
            'gopay' => ['label' => 'gopay', 'bg' => '#00AED6', 'fg' => '#FFFFFF', 'accent' => '#FFFFFF'],
            'ovo' => ['label' => 'OVO', 'bg' => '#4C3494', 'fg' => '#FFFFFF', 'accent' => '#FFFFFF'],
            'shopeepay' => ['label' => 'ShopeePay', 'bg' => '#EE4D2D', 'fg' => '#FFFFFF', 'accent' => '#FFFFFF'],
        ];
        foreach ($brands as $needle => $brand) {
            if ($b === $needle || preg_match('/\\b' . preg_quote($needle, '/') . '\\b/', $b)) {
                return $brand;
            }
        }

        return ['label' => $raw !== '' ? $raw : 'BANK', 'bg' => '#645345', 'fg' => '#FFFFFF', 'accent' => '#AC873C'];
    };

    // Optional appearance overrides (Builder > Settings)
    $customTextColor = \App\Domain\Invitations\Definitions\WeddingTypeDefinition::normalizeHexColor($styles['text_color'] ?? '');
    // Flower & ornament tint: duotone gradient from a dark shade of the text color to a soft light tint
    $ornamentTintTables = null;
    if ($customTextColor !== '') {
        $tintRgb = array_map('hexdec', str_split(ltrim($customTextColor, '#'), 2));
        $tintStops = function (int $channel, float $whiteEnd): string {
            $c = $channel / 255;
            $dark = $c * 0.45;
            $light = (0.92 * 251 + 0.08 * $channel) / 255;
            $soft = ($c + $light) / 2;

            return implode(' ', array_map(fn ($v) => number_format(min(1, max(0, $v)), 3, '.', ''), [$dark, $c, $soft, $light, $whiteEnd]));
        };
        $ornamentTintTables = [
            'r' => $tintStops($tintRgb[0], 0.985),
            'g' => $tintStops($tintRgb[1], 0.970),
            'b' => $tintStops($tintRgb[2], 0.965),
        ];
    }
    $backgroundImageRaw = trim((string) ($styles['background_image'] ?? ''));
    $backgroundImageUrl = $backgroundImageRaw !== ''
        ? ((str_starts_with($backgroundImageRaw, 'http') || str_starts_with($backgroundImageRaw, '/')) ? $backgroundImageRaw : img_url($backgroundImageRaw))
        : null;

    // Guest photobooth (Builder > Photobooth Tamu, on by default)
    $photoboothEnabled = ! array_key_exists('photobooth_enabled', $styles) || (bool) $styles['photobooth_enabled'];
    $photoboothConfig = [
        'subtitle' => $coverSubtitle,
        'title' => $coupleTitle,
        'date' => $displayDate,
        'hashtag' => ($showHashtag && $hashtag !== '') ? $hashtag : '',
        'tint' => $customTextColor,
        'flowerA' => asset($assetBase . 'img/BUNGA-2.png'),
        'flowerB' => asset($assetBase . 'img/BUNGA-3-e1769501488142.png'),
        'filename' => 'photobooth-' . (\Illuminate\Support\Str::slug($coupleTitle) ?: 'undangan') . '.jpg',
        // Builder > Bingkai Photobooth Sendiri (transparent PNG/WebP, served without watermark)
        // Same-origin path so the canvas stays exportable even if APP_URL's host differs
        'customFrame' => ! empty($styles['photobooth_frame']) ? (string) parse_url(img_url((string) $styles['photobooth_frame']), PHP_URL_PATH) : '',
    ];

    $lottieJsonUrl = asset($assetBase . 'media/animation_lnbjd092-1-1-2.json');
    $wishesList = $wishes ?? collect([]);
    $wishesCount = $totalWishesCount ?? $wishesList->count();
    $rsvpAttendingGuests = (int) ($attendingGuestsCount ?? $wishesList
        ->filter(fn ($w) => in_array($w->attendance_status ?? null, ['confirmed', 'present'], true))
        ->sum(fn ($w) => max(1, (int) ($w->pax ?? 1))));
@endphp

<div @class([
        'haven-theme-root elementor-kit-7 elementor-page-1556',
        'haven-custom-text' => $customTextColor !== '',
        'haven-custom-bg' => $backgroundImageUrl !== null,
    ]) data-lottie-url="{{ $lottieJsonUrl }}"
    x-data="silentHavenTheme({{ $targetTimestamp }})"
    x-on:photobooth-opened.window="if (autoScrolling) toggleAutoScroll()">

    @if($ornamentTintTables)
        <svg width="0" height="0" aria-hidden="true" focusable="false" style="position: absolute; width: 0; height: 0; overflow: hidden;">
            <filter id="havenOrnamentTint" color-interpolation-filters="sRGB">
                <feColorMatrix type="matrix" values="0.2126 0.7152 0.0722 0 0  0.2126 0.7152 0.0722 0 0  0.2126 0.7152 0.0722 0 0  0 0 0 1 0" />
                <feComponentTransfer>
                    <feFuncR type="table" tableValues="{{ $ornamentTintTables['r'] }}" />
                    <feFuncG type="table" tableValues="{{ $ornamentTintTables['g'] }}" />
                    <feFuncB type="table" tableValues="{{ $ornamentTintTables['b'] }}" />
                </feComponentTransfer>
            </filter>
        </svg>
    @endif

    @if($customTextColor !== '' || $backgroundImageUrl)
        <style>
            @if($customTextColor !== '')
            /* Custom text color (Builder > Warna Tulisan): recolor every text in the invitation body,
               while text on filled buttons / badges and on the cover & hero photo stays readable. */
            .haven-custom-text {
                --haven-text-color: {{ $customTextColor }};
            }

            /* Flowers & ornaments follow the text color (duotone tint via #havenOrnamentTint) */
            .haven-custom-text #cover {
                background-image: none !important;
            }
            .haven-custom-text #cover > .haven-cover-tint-bg {
                position: absolute;
                inset: 0;
                z-index: 0;
                background: url('{{ asset('themes/3d-silent-haven/assets/img/REFRENSI-6-COVER-BUKA-UNDANGAN.jpg') }}') center center / cover no-repeat;
                filter: url('#havenOrnamentTint');
                pointer-events: none;
            }
            .haven-custom-text #cover > .elementor-element-46b6893a {
                position: relative;
                z-index: 1;
            }
            .haven-custom-text img[src*="/img/BUNGA-"],
            .haven-custom-text #hero .elementor-background-video-container,
            .haven-custom-text .elementor-1556 .elementor-element.elementor-element-b4f49ae::before,
            .haven-custom-text .elementor-1556 .elementor-element.elementor-element-b4f49ae > .elementor-motion-effects-container > .elementor-motion-effects-layer::before {
                filter: url('#havenOrnamentTint');
            }
            .haven-custom-text #hero {
                background-image: none !important;
            }
            .haven-custom-text .elementor-element-67dd464f :is(h1, h2, h3, h4, h5, h6, p, span, a, li, label, strong, em, b, small, .elementor-heading-title, .elementor-icon-box-title, .elementor-icon-box-description, .elementor-widget-text-editor, .jet-timeline-item__card-date):not(.haven-footer-wrap *),
            .haven-custom-text .elementor-element-67dd464f :is(.elementor-icon i, .elementor-icon svg, i.fas, i.far, i.fab):not(.haven-footer-wrap *) {
                color: var(--haven-text-color) !important;
                fill: var(--haven-text-color) !important;
            }
            .haven-custom-text .elementor-element-67dd464f .haven-bank-wordmark:not(.haven-footer-wrap *) {
                color: var(--bank-fg) !important;
            }
            .haven-custom-text .elementor-element-67dd464f :is(.elementor-button, .saic-submit-btn, .haven-gift-bank-badge, .elementor-countdown-item, .jet-timeline-item__point-content, button):not(.haven-footer-wrap *),
            .haven-custom-text .elementor-element-67dd464f :is(.elementor-button, .saic-submit-btn, .haven-gift-bank-badge, .elementor-countdown-item, .jet-timeline-item__point-content, button) :is(*, .elementor-icon i.fa):not(.haven-footer-wrap *) {
                color: #FFFFFF !important;
                fill: #FFFFFF !important;
            }
            .haven-custom-text .elementor-element-67dd464f :is(.elementor-button, .saic-submit-btn, .elementor-countdown-item, .jet-timeline-item__point-content):not(.haven-footer-wrap *) {
                background-color: var(--haven-text-color) !important;
                background-image: none !important;
                border-color: var(--haven-text-color) !important;
            }
            .haven-custom-text .elementor-element-67dd464f .jet-timeline__line-progress {
                background-color: var(--haven-text-color) !important;
            }
            .haven-custom-text .elementor-element-67dd464f :is(input, select, textarea) {
                color: var(--haven-text-color) !important;
            }
            @endif

            @if($backgroundImageUrl)
            /* Custom background photo (Builder > Foto Background) replaces the textured page background. */
            .haven-custom-bg {
                --haven-bg-photo: url('{{ $backgroundImageUrl }}');
            }
            .haven-custom-bg .elementor-1556 .elementor-element.elementor-element-67dd464f::before {
                background-image: linear-gradient(rgba(255, 250, 244, 0.35), rgba(255, 250, 244, 0.35)), var(--haven-bg-photo) !important;
                background-size: cover !important;
                background-position: center center !important;
                background-repeat: no-repeat !important;
            }
            .haven-custom-bg .elementor-1556 .elementor-element:is(.elementor-element-628cf8fb, .elementor-element-282adc1c, .elementor-element-77b89692, .elementor-element-731ceb4d, .elementor-element-4493175d, .elementor-element-2b5f278a, .elementor-element-54af4a40, .elementor-element-f68429, .elementor-element-45d4953e, .elementor-element-792aeea0, .elementor-element-6e39e63b):not(.elementor-motion-effects-element-type-background) {
                background-image: none !important;
                background-color: transparent !important;
            }
            @media (min-width: 768px) {
                .haven-custom-bg .elementor-1556 .elementor-element.elementor-element-3e09bcba {
                    background-image: var(--haven-bg-photo) !important;
                    background-position: center center !important;
                }
            }
            @endif
        </style>
    @endif

    <!-- Elementor Page Wrapper -->
    <div data-elementor-type="single-post" data-elementor-id="1556"
        class="elementor elementor-1556 elementor-location-single post-1376 post type-post status-publish format-standard has-post-thumbnail hentry category-art-non-adat art-non-adat-3d-silent-haven">

        <!-- Audio Element -->
        <div wire:ignore style="position: absolute; width: 0; height: 0; overflow: hidden; opacity: 0; pointer-events: none;" aria-hidden="true">
            <audio id="song" loop preload="none" playsinline webkit-playsinline src="{{ $musicSrc }}">
                <source src="{{ $musicSrc }}" type="{{ $musicMime }}">
            </audio>
        </div>

        <!-- Outer Elementor Container: 4234f327 -->
        <div class="has_eae_slider elementor-element elementor-element-4234f327 e-con-full e-flex e-con e-parent"
            data-e-type="container" data-element_type="container" data-id="4234f327">

            <!-- 1. Desktop Left Sticky Sidebar Column (3e09bcba) -->
            <div id="sidebar"
                class="has_eae_slider elementor-element elementor-element-3e09bcba elementor-hidden-mobile e-con-full e-flex e-con e-child"
                data-e-type="container" data-element_type="container" data-id="3e09bcba">
                <div class="elementor-element elementor-element-2f57f14f elementor-widget elementor-widget-heading"
                    data-e-type="widget" data-element_type="widget" data-id="2f57f14f" data-widget_type="heading.default">
                    <p class="elementor-heading-title elementor-size-default">{{ $coverSubtitle }}</p>
                </div>
                <div class="elementor-element elementor-element-176a3dbc elementor-widget elementor-widget-heading"
                    data-e-type="widget" data-element_type="widget" data-id="176a3dbc" data-widget_type="heading.default">
                    <h2 class="elementor-heading-title elementor-size-default haven-one-line">{{ $coupleTitle }}</h2>
                </div>
                <div class="elementor-element elementor-element-6217142a elementor-widget elementor-widget-heading"
                    data-e-type="widget" data-element_type="widget" data-id="6217142a" data-widget_type="heading.default">
                    <p class="elementor-heading-title elementor-size-default">{{ $displayDate }}</p>
                </div>
            </div>

            <!-- Main Right / Mobile Scrollable Content Column (67dd464f) -->
            <div class="has_eae_slider elementor-element elementor-element-67dd464f e-con-full e-flex e-con e-child"
                data-e-type="container" data-element_type="container" data-id="67dd464f">

                <!-- 2. Opening Cover Overlay (58976065 / #cover) -->
                <div id="cover" :class="{ 'cover-hidden': isOpened }"
                    class="has_eae_slider elementor-element elementor-element-58976065 e-con-full cover e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="58976065">
                    @if($ornamentTintTables)
                        <div class="haven-cover-tint-bg" aria-hidden="true"></div>
                    @endif
                    <div class="has_eae_slider elementor-element elementor-element-46b6893a e-con-full e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="46b6893a">
                        <div class="elementor-element elementor-element-3b6b22a0 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h2 class="elementor-heading-title elementor-size-default">{{ $coverSubtitle }}</h2>
                        </div>
                        <div class="elementor-element elementor-element-4ff5eb81 animated-slow custom-font-cover elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h2 class="elementor-heading-title elementor-size-default haven-one-line">{{ $coupleTitle }}</h2>
                        </div>
                        <div class="elementor-element haven-cover-date animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">{{ $displayDate }}</p>
                        </div>
                        @if($coverPhotoUrl)
                            <div class="elementor-element elementor-element-60d49de4 animated-slow elementor-invisible elementor-widget elementor-widget-image"
                                data-settings='{"_animation":"zoomIn"}' data-widget_type="image.default">
                                <div class="haven-cover-frame">
                                    <img alt="{{ $coupleTitle }}" class="attachment-large size-large wp-image-1996"
                                        fetchpriority="high" decoding="async" src="{{ $coverPhotoUrl }}" />
                                </div>
                            </div>
                        @endif
                        <div class="elementor-element elementor-element-64bc7843 elementor-widget elementor-widget-spacer"
                            data-widget_type="spacer.default">
                            <div class="elementor-spacer">
                                <div class="elementor-spacer-inner"></div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-5ea97105 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h2 class="elementor-heading-title elementor-size-default">Kepada Yth: <br />Bapak/Ibu/Saudara/i</h2>
                        </div>
                        <div class="elementor-element elementor-element-6bbd389e animated-slow namatamu elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h2 class="elementor-heading-title elementor-size-default">{{ $guestName ?? 'Tamu Undangan' }}</h2>
                        </div>
                        <div id="tombolbuka" :class="{ 'btnVisibleAfterLoad': coverBtnVisible }"
                            class="elementor-element elementor-element-9ed6440 elementor-align-center animated-slow tombolbuka elementor-invisible elementor-widget elementor-widget-button"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="button.default">
                            <a @click.prevent="openInvitation()"
                                class="elementor-button elementor-button-link elementor-size-sm" href="#sc">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-icon">
                                        <i aria-hidden="true" class="far fa-envelope-open"></i>
                                    </span>
                                    <span class="elementor-button-text">Buka Undangan</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. 3D Motion Hero Section (4e1f5b2f / .motionSection) -->
                <div id="hero"
                    class="has_eae_slider elementor-element elementor-element-4e1f5b2f e-con-full motionSection e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="4e1f5b2f">
                    <div class="elementor-background-video-container" wire:ignore>
                        <video class="elementor-background-video-hosted" id="heroVideo" muted playsinline preload="none"
                            poster="{{ asset($assetBase . 'img/REFRENSI-6-FALLBACK.jpg') }}" role="presentation">
                            <source src="{{ asset($assetBase . 'media/REFRENSI-6-MOTION.mp4') }}" type="video/mp4" />
                        </video>
                    </div>
                    <div :class="{ 'motionText--visible': heroTextVisible }"
                        class="has_eae_slider elementor-element elementor-element-655b793c e-con-full motionText e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="655b793c">
                        <div class="elementor-element elementor-element-34f1777a elementor-widget elementor-widget-spacer"
                            data-widget_type="spacer.default">
                            <div class="elementor-spacer">
                                <div class="elementor-spacer-inner"></div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-201c427b elementor-absolute animated-slow elementor-align-center elementor-widget elementor-widget-lottie"
                            data-lottie-url="{{ $lottieJsonUrl }}" data-widget_type="lottie.default" wire:ignore>
                            <div class="e-lottie__container">
                                <div class="e-lottie__animation"></div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-442ef6fe animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h2 class="elementor-heading-title elementor-size-default">{{ $coverSubtitle }}</h2>
                        </div>
                        <div class="elementor-element elementor-element-2b7d33e9 animated-slow wdsdv-enabled--yes custom-font-opening elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h1 class="elementor-heading-title elementor-size-default">{{ $firstNick }}</h1>
                        </div>
                        <div class="elementor-element elementor-element-4a2cd2d0 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h1 class="elementor-heading-title elementor-size-default">&amp;</h1>
                        </div>
                        <div class="elementor-element elementor-element-16e0e800 animated-slow wdsdv-enabled--yes custom-font-opening elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h1 class="elementor-heading-title elementor-size-default">{{ $secondNick }}</h1>
                        </div>
                        <div class="elementor-element elementor-element-419554f9 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                            <h1 class="elementor-heading-title elementor-size-default">{{ $displayDate }}</h1>
                        </div>
                        @if($showHashtag && $hashtag !== '')
                            <div class="elementor-element elementor-element-3682fdda animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"zoomIn"}' data-widget_type="heading.default">
                                <h1 class="elementor-heading-title elementor-size-default">{{ $hashtag }}</h1>
                            </div>
                        @endif
                        <div class="elementor-element elementor-element-1c18e215 elementor-align-center elementor-mobile-align-center animated-slow elementor-invisible elementor-widget elementor-widget-button"
                            data-settings='{"_animation_mobile":"fadeInDown","_animation":"zoomIn"}'
                            data-widget_type="button.default">
                            <a @click.prevent="scrollTo('#sc')"
                                class="elementor-button elementor-size-sm" href="#sc" aria-label="Scroll ke bawah">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-text">I</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 4. Quote Section (b4f49ae / #sc) -->
                <div id="sc"
                    class="has_eae_slider elementor-element elementor-element-b4f49ae e-con-full e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="b4f49ae">
                    @if($quotePhotoUrl)
                        <div class="elementor-element elementor-element-49e6337 elementor-widget elementor-widget-image"
                            data-widget_type="image.default">
                            <div class="haven-quote-frame">
                                <img alt="{{ $coupleTitle }}" class="attachment-full size-full wp-image-1997"
                                    loading="lazy" decoding="async" src="{{ $quotePhotoUrl }}" />
                            </div>
                        </div>
                    @endif
                    <div class="elementor-element elementor-element-f097d69 elementor-invisible elementor-widget elementor-widget-text-editor"
                        data-settings='{"_animation":"fadeInUp","_animation_delay":300,"_animation_mobile":"fadeInDown"}'
                        data-widget_type="text-editor.default">
                        {!! nl2br(e($quoteVerse)) !!}
                    </div>
                    @if($quranRef !== '')
                        <div class="elementor-element elementor-element-14ac8b09 elementor-invisible elementor-widget elementor-widget-text-editor"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                            data-widget_type="text-editor.default">
                            {{ $quranRef }}
                        </div>
                    @endif
                    <div class="elementor-element elementor-element-623a8354 elementor-widget elementor-widget-spacer"
                        data-widget_type="spacer.default">
                        <div class="elementor-spacer">
                            <div class="elementor-spacer-inner"></div>
                        </div>
                    </div>
                </div>

                <!-- 5. Couple Section (2e156129 -> 66ece5 / #couple) -->
                <div id="couple"
                    class="has_eae_slider elementor-element elementor-element-2e156129 e-con-full tes e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="2e156129">
                    <div class="has_eae_slider elementor-element elementor-element-66ece5 e-con-full wdsdv-enabled--yes e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="66ece5">
                        <div class="elementor-element elementor-element-68d5626e elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300,"_animation_mobile":"fadeInDown"}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Assalamualaikum Warahmatullaahi
                                Wabarakaatuh <br />{{ $welcomeMessage }}</p>
                        </div>
                        <div class="elementor-element elementor-element-3843e21a elementor-widget elementor-widget-spacer"
                            data-widget_type="spacer.default">
                            <div class="elementor-spacer">
                                <div class="elementor-spacer-inner"></div>
                            </div>
                        </div>

                        <!-- Mempelai Pertama -->
                        @if(!empty($firstPerson['photo']))
                            <div class="elementor-element elementor-element-2781605e elementor-widget elementor-widget-image"
                                data-widget_type="image.default">
                                <div class="haven-couple-frame haven-couple-frame--start">
                                    <img alt="{{ $firstPerson['full'] }}" class="{{ $firstPerson['imgClass'] }}"
                                        loading="lazy" decoding="async" src="{{ $firstPerson['photo'] }}" />
                                </div>
                            </div>
                        @endif
                        <div class="elementor-element elementor-element-db4daf7 elementor-absolute box elementor-widget elementor-widget-image"
                            data-settings='{"_position":"absolute"}' data-widget_type="image.default">
                            <img alt="" class="attachment-large size-large wp-image-1553" width="526" height="857"
                                loading="lazy" decoding="async" src="{{ asset($assetBase . 'img/BUNGA-2.png') }}" />
                        </div>
                        <div class="elementor-element elementor-element-7b19be1f custom-font-nama-panjang elementor-widget elementor-widget-heading"
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default haven-one-line"><span
                                    class="{{ $firstPerson['spanClass'] }}">{{ $firstPerson['full'] }}</span>@if(filled($firstPerson['nick']))<span class="haven-nickname"> ({{ $firstPerson['nick'] }})</span>@endif</p>
                        </div>
                        <div class="elementor-element elementor-element-34a391b0 elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300,"_animation_mobile":"fadeInDown"}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">{{ $firstPerson['childLabel'] }}</p>
                        </div>
                        <div class="elementor-element elementor-element-43f287b0 elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300,"_animation_mobile":"fadeInDown"}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">{{ $firstPerson['parents'] }}</p>
                        </div>
                        @if(!empty($firstPerson['ig']))
                            <div class="elementor-element elementor-element-19e0a7d2 elementor-align-left animated-slow wdsdv-enabled--yes elementor-invisible elementor-widget elementor-widget-button"
                                data-settings='{"_animation":"zoomIn"}' data-widget_type="button.default">
                                <a class="elementor-button elementor-button-link elementor-size-md"
                                    href="https://www.instagram.com/{{ $firstPerson['ig'] }}" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-text">@ {{ $firstPerson['ig'] }}</span>
                                    </span>
                                </a>
                            </div>
                        @endif

                        <!-- Divider "&" -->
                        <div class="elementor-element elementor-element-157d131e elementor-widget elementor-widget-heading"
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">&amp;</p>
                        </div>

                        <!-- Mempelai Kedua -->
                        @if(!empty($secondPerson['photo']))
                            <div class="elementor-element elementor-element-322da7a elementor-widget elementor-widget-image"
                                data-widget_type="image.default">
                                <div class="haven-couple-frame haven-couple-frame--end">
                                    <img alt="{{ $secondPerson['full'] }}" class="{{ $secondPerson['imgClass'] }}"
                                        loading="lazy" decoding="async" src="{{ $secondPerson['photo'] }}" />
                                </div>
                            </div>
                        @endif
                        <div class="elementor-element elementor-element-8bf7db5 elementor-absolute box1 elementor-widget elementor-widget-image"
                            data-settings='{"_position":"absolute"}' data-widget_type="image.default">
                            <img alt="" class="attachment-large size-large wp-image-1554" width="526" height="857"
                                loading="lazy" decoding="async"
                                src="{{ asset($assetBase . 'img/BUNGA-3-e1769501488142.png') }}" />
                        </div>
                        <div class="elementor-element elementor-element-2241623b custom-font-nama-panjang elementor-widget elementor-widget-heading"
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default haven-one-line"><span
                                    class="{{ $secondPerson['spanClass'] }}">{{ $secondPerson['full'] }}</span>@if(filled($secondPerson['nick']))<span class="haven-nickname"> ({{ $secondPerson['nick'] }})</span>@endif</p>
                        </div>
                        <div class="elementor-element elementor-element-6dbec4b9 elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300,"_animation_mobile":"fadeInDown"}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">{{ $secondPerson['childLabel'] }}</p>
                        </div>
                        <div class="elementor-element elementor-element-1a5ed421 elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300,"_animation_mobile":"fadeInDown"}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">{{ $secondPerson['parents'] }}</p>
                        </div>
                        @if(!empty($secondPerson['ig']))
                            <div class="elementor-element elementor-element-625c1a35 elementor-align-right animated-slow wdsdv-enabled--yes elementor-invisible elementor-widget elementor-widget-button"
                                data-settings='{"_animation":"zoomIn"}' data-widget_type="button.default">
                                <a class="elementor-button elementor-button-link elementor-size-md"
                                    href="https://www.instagram.com/{{ $secondPerson['ig'] }}" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-text">@ {{ $secondPerson['ig'] }}</span>
                                    </span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 6. Countdown Section (7ee8da43 / #countdown) -->
                @if($showCountdown)
                    <div id="countdown"
                        class="has_eae_slider elementor-element elementor-element-7ee8da43 e-con-full e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="7ee8da43">
                        <div class="elementor-element elementor-element-4089ca76 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn","_animation_delay":300}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Counting The Days</p>
                        </div>
                        <div class="elementor-element elementor-element-446e990e elementor-countdown--label-block elementor-widget elementor-widget-countdown"
                            data-widget_type="countdown.default">
                            <div class="elementor-countdown-wrapper">
                                <div class="elementor-countdown-item"><span
                                        class="elementor-countdown-digits elementor-countdown-days"
                                        x-text="days">0</span> <span class="elementor-countdown-label">Hari</span></div>
                                <div class="elementor-countdown-item"><span
                                        class="elementor-countdown-digits elementor-countdown-hours"
                                        x-text="hours">0</span> <span class="elementor-countdown-label">Jam</span></div>
                                <div class="elementor-countdown-item"><span
                                        class="elementor-countdown-digits elementor-countdown-minutes"
                                        x-text="minutes">0</span> <span class="elementor-countdown-label">Menit</span></div>
                                <div class="elementor-countdown-item"><span
                                        class="elementor-countdown-digits elementor-countdown-seconds"
                                        x-text="seconds">0</span> <span class="elementor-countdown-label">Detik</span></div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-3ec7032d elementor-align-center elementor-invisible elementor-widget elementor-widget-wds_calendar"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                            data-widget_type="wds_calendar.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-button-wrapper">
                                    <a class="elementor-button-link elementor-button elementor-size-xs"
                                        href="{{ $googleCalendarUrl }}" rel="nofollow noopener noreferrer" role="button"
                                        target="_blank">
                                        <span class="elementor-button-content-wrapper wds-flexbox">
                                            <span class="elementor-button-icon elementor-align-icon-row">
                                                <i aria-hidden="true" class="far fa-calendar-alt"></i>
                                            </span>
                                            <span class="elementor-button-text">Save on the calendar</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 7. Events Section (7bcea2a7 / #events) -->
                <div id="events"
                    class="has_eae_slider elementor-element elementor-element-7bcea2a7 e-con-full e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="7bcea2a7">
                    @if($showAkad)
                        <div class="has_eae_slider elementor-element elementor-element-6f5ef6d6 e-con-full e-flex e-con e-child"
                            data-e-type="container" data-element_type="container" data-id="6f5ef6d6">
                            <div class="elementor-element elementor-element-94fcebe elementor-widget elementor-widget-heading"
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Akad Nikah</p>
                            </div>
                            <div class="elementor-element elementor-element-51bb25e8 elementor-widget elementor-widget-heading"
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->akad_date ? \Carbon\Carbon::parse($invitation->akad_date)->locale('id')->isoFormat('dddd') : 'Senin' }}
                                </p>
                            </div>
                            <div class="elementor-element elementor-element-705624ee elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"zoomIn","_animation_delay":200}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->akad_date ? \Carbon\Carbon::parse($invitation->akad_date)->locale('id')->isoFormat('D MMMM Y') : '10 Agustus 2026' }}
                                </p>
                            </div>
                            <div class="elementor-element elementor-element-3e71ffc4 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->formatEventTime('akad', true) }}</p>
                            </div>
                            <div class="elementor-element elementor-element-15663c78 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
                                data-settings='{"_animation":"fadeInDown","_animation_delay":300}'
                                data-widget_type="icon.default">
                                <div class="elementor-icon-wrapper">
                                    <div class="elementor-icon">
                                        <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-1eaef0fc elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->akad_venue ?: 'Kediaman Mempelai Wanita' }}</p>
                            </div>
                            <div class="elementor-element elementor-element-3dd9420 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp"}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->akad_address ?: 'Lokasi akan diinformasikan lebih lanjut.' }}</p>
                            </div>
                            @if(!empty($invitation->akad_maps_link))
                                <div class="elementor-element elementor-element-6a68be07 elementor-align-center wdsdv-enabled--yes elementor-invisible elementor-widget elementor-widget-button"
                                    data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                    data-widget_type="button.default">
                                    <a class="elementor-button elementor-button-link elementor-size-xs"
                                        href="{{ $invitation->akad_maps_link }}" target="_blank" rel="noopener noreferrer">
                                        <span class="elementor-button-content-wrapper">
                                            <span class="elementor-button-icon">
                                                <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                            </span>
                                            <span class="elementor-button-text">Open Maps</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($showResepsi)
                        <div class="has_eae_slider elementor-element elementor-element-d4db82c e-con-full wdsdv-enabled--yes e-flex e-con e-child"
                            data-e-type="container" data-element_type="container" data-id="d4db82c">
                            <div class="elementor-element elementor-element-739d6fd5 elementor-widget elementor-widget-heading"
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Resepsi</p>
                            </div>
                            <div class="elementor-element elementor-element-5d70735a elementor-widget elementor-widget-heading"
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->resepsi_date ? \Carbon\Carbon::parse($invitation->resepsi_date)->locale('id')->isoFormat('dddd') : 'Rabu' }}
                                </p>
                            </div>
                            <div class="elementor-element elementor-element-4364971a elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"zoomIn","_animation_delay":200}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->resepsi_date ? \Carbon\Carbon::parse($invitation->resepsi_date)->locale('id')->isoFormat('D MMMM Y') : '26 Agustus 2026' }}
                                </p>
                            </div>
                            <div class="elementor-element elementor-element-103e2391 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->formatEventTime('resepsi', true) }}</p>
                            </div>
                            <div class="elementor-element elementor-element-1b7b6ebc elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
                                data-settings='{"_animation":"fadeInDown","_animation_delay":300}'
                                data-widget_type="icon.default">
                                <div class="elementor-icon-wrapper">
                                    <div class="elementor-icon">
                                        <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-327cf312 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->resepsi_venue ?: 'Kediaman Mempelai Wanita' }}</p>
                            </div>
                            <div class="elementor-element elementor-element-46337ce2 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp"}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $invitation->resepsi_address ?: 'Lokasi akan diinformasikan lebih lanjut.' }}</p>
                            </div>
                            @if(!empty($invitation->resepsi_maps_link))
                                <div class="elementor-element elementor-element-137a310b elementor-align-center wdsdv-enabled--yes elementor-invisible elementor-widget elementor-widget-button"
                                    data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                    data-widget_type="button.default">
                                    <a class="elementor-button elementor-button-link elementor-size-xs"
                                        href="{{ $invitation->resepsi_maps_link }}" target="_blank" rel="noopener noreferrer">
                                        <span class="elementor-button-content-wrapper">
                                            <span class="elementor-button-icon">
                                                <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                            </span>
                                            <span class="elementor-button-text">Open Maps</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($showUnduhMantu)
                        <div class="has_eae_slider elementor-element elementor-element-54c43c45 e-con-full wdsdv-enabled--yes e-flex e-con e-child"
                            data-e-type="container" data-element_type="container" data-id="54c43c45">
                            <div class="elementor-element elementor-element-30fc8a0e elementor-widget elementor-widget-heading"
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Unduh Mantu</p>
                            </div>
                            @if($unduhDate)
                                <div class="elementor-element elementor-element-4a87de19 elementor-widget elementor-widget-heading"
                                    data-widget_type="heading.default">
                                    <p class="elementor-heading-title elementor-size-default">
                                        {{ \Carbon\Carbon::parse($unduhDate)->locale('id')->isoFormat('dddd') }}</p>
                                </div>
                                <div class="elementor-element elementor-element-6a8aa672 elementor-invisible elementor-widget elementor-widget-heading"
                                    data-settings='{"_animation":"zoomIn","_animation_delay":200}'
                                    data-widget_type="heading.default">
                                    <p class="elementor-heading-title elementor-size-default">
                                        {{ \Carbon\Carbon::parse($unduhDate)->locale('id')->isoFormat('D MMMM Y') }}</p>
                                </div>
                            @endif
                            <div class="elementor-element elementor-element-52109521 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $formatEventTime($styles['unduh_mantu_time'] ?? null, '11:00') }}</p>
                            </div>
                            <div class="elementor-element elementor-element-74bea6f9 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
                                data-settings='{"_animation":"fadeInDown","_animation_delay":300}'
                                data-widget_type="icon.default">
                                <div class="elementor-icon-wrapper">
                                    <div class="elementor-icon">
                                        <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-6c321ee8 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $unduhVenue ?: 'Kediaman Mempelai Pria' }}</p>
                            </div>
                            <div class="elementor-element elementor-element-77f3f6f2 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp"}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">
                                    {{ $styles['unduh_mantu_address'] ?? $invitation->resepsi_address ?? '' }}</p>
                            </div>
                            @if(!empty($styles['unduh_mantu_maps_link']))
                                <div class="elementor-element elementor-element-5f131faa elementor-align-center wdsdv-enabled--yes elementor-invisible elementor-widget elementor-widget-button"
                                    data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                    data-widget_type="button.default">
                                    <a class="elementor-button elementor-button-link elementor-size-xs"
                                        href="{{ $styles['unduh_mantu_maps_link'] }}" target="_blank" rel="noopener noreferrer">
                                        <span class="elementor-button-content-wrapper">
                                            <span class="elementor-button-icon">
                                                <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                            </span>
                                            <span class="elementor-button-text">Open Maps</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($showStreaming)
                        <div class="has_eae_slider elementor-element elementor-element-244a73b5 e-con-full wdsdv-enabled--yes e-flex e-con e-child"
                            data-e-type="container" data-element_type="container" data-id="244a73b5">
                            <div class="elementor-element elementor-element-442667dd elementor-widget elementor-widget-heading"
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Live Streaming</p>
                            </div>
                            <div class="elementor-element elementor-element-3e9e2224 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp"}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Kami mengundang
                                    Bapak/Ibu/Saudara/i untuk menyaksikan Pernikahan kami secara Virtual yang disiarkan
                                    langsung melalui Sosial Media di bawah ini</p>
                            </div>
                            <div class="elementor-element elementor-element-7c01140f elementor-align-center elementor-invisible elementor-widget elementor-widget-button"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="button.default">
                                <a class="elementor-button elementor-button-link elementor-size-xs"
                                    href="{{ $streamingLink }}" target="_blank" rel="noopener noreferrer">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-icon">
                                            <i aria-hidden="true" class="fas fa-video"></i>
                                        </span>
                                        <span class="elementor-button-text">Klik Disini</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 8. Gallery Section (6235d156 / #gallery) -->
                @if($showGallery)
                    <div id="gallery"
                        class="has_eae_slider elementor-element elementor-element-6235d156 e-con-full wdsdv-enabled--yes e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="6235d156">
                        <div class="elementor-element elementor-element-4e814b6d animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn","_animation_delay":300}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Our Gallery</p>
                        </div>
                        <div class="elementor-element elementor-element-745ce99e elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn","_animation_delay":300}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Constantly, consistently, continually,
                                You.</p>
                        </div>
                        @if($youtubeEmbedUrl)
                            <div class="elementor-element elementor-element-393f542e elementor-widget elementor-widget-video"
                                data-widget_type="video.default">
                                <div class="elementor-wrapper elementor-open-inline">
                                    <iframe class="elementor-video" src="{{ $youtubeEmbedUrl }}" allowfullscreen
                                        loading="lazy"
                                        style="width: 100%; aspect-ratio: 16 / 9; border: 0; border-radius: 6px;"></iframe>
                                </div>
                            </div>
                        @endif
                        @if(count($galleryPhotos) > 0)
                            <div class="elementor-element elementor-element-5c8a64ce elementor-widget elementor-widget-gallery"
                                data-widget_type="gallery.default">
                                <div class="elementor-gallery__container">
                                    @foreach($galleryItems as $gIdx => $galleryItem)
                                        @php $photoUrl = $galleryItem['url']; @endphp
                                        <a href="{{ $photoUrl }}" wire:key="gallery-{{ $gIdx }}"
                                            @click.prevent="openLightbox('{{ $photoUrl }}')"
                                            @class(['e-gallery-item elementor-gallery-item elementor-animated-content', 'is-wide' => $galleryItem['wide']])
                                            @if($galleryItem['wide']) style="aspect-ratio: {{ $galleryItem['ratio'] }} / 1;" @endif>
                                            <img src="{{ $photoUrl }}" alt="Galeri {{ $gIdx + 1 }}" loading="lazy" />
                                            <div class="elementor-gallery-item__overlay"></div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- 9. Love Story Section (6b406613 / #story) -->
                @if($showLoveStory)
                    <div id="story"
                        class="has_eae_slider elementor-element elementor-element-6b406613 e-con-full wdsdv-enabled--yes e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="6b406613">
                        <div class="elementor-element elementor-element-1b5461a2 elementor-widget-mobile__width-initial elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInLeft"}' data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Love Story</p>
                        </div>
                        <div class="elementor-element elementor-element-63167efb elementor-absolute elementor-invisible elementor-widget elementor-widget-image"
                            data-settings='{"_animation":"fadeInRight","_animation_delay":200,"_animation_mobile":"rotateInDownRight","_position":"absolute"}'
                            data-widget_type="image.default">
                            <img alt="" class="attachment-full size-full wp-image-1555" width="526" height="857"
                                loading="lazy" decoding="async" src="{{ asset($assetBase . 'img/BUNGA-4.png') }}" />
                        </div>
                        <div class="elementor-element elementor-element-5f44c025 elementor-widget__width-initial elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_mobile":"fadeInDown","_animation_delay":300}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Every love story is beautiful, but ours
                                is my favorite.</p>
                        </div>
                        <div class="elementor-element elementor-element-321976f9 elementor-widget elementor-widget-jet-timeline"
                            data-widget_type="jet-timeline.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-jet-timeline jet-elements">
                                    <div class="jet-timeline jet-timeline--align-left jet-timeline--align-middle">
                                        <div class="jet-timeline__line">
                                            <div class="jet-timeline__line-progress"></div>
                                        </div>
                                        <div class="jet-timeline-list">
                                            @foreach($loveStories as $sIdx => $story)
                                                <div class="jet-timeline-item jet-timeline-item--animated elementor-repeater-item-a1d724f-{{ $sIdx }} jet-timeline-item--image-inside is--show"
                                                    wire:key="story-{{ $sIdx }}">
                                                    <div class="timeline-item__card">
                                                        <div class="timeline-item__card-inner">
                                                            @if(!empty($story['image']))
                                                                <div class="timeline-item__card-img">
                                                                    <img alt="{{ $story['title'] }}"
                                                                        class="attachment-full size-full" loading="lazy"
                                                                        decoding="async" width="1280" height="1920"
                                                                        src="{{ $story['image'] }}" />
                                                                </div>
                                                            @endif
                                                            <div class="timeline-item__card-content">
                                                                <div class="timeline-item__meta">
                                                                    <div class="timeline-item__meta-content">
                                                                        {{ $story['date'] }}</div>
                                                                </div>
                                                                <h5 class="timeline-item__card-title">{{ $story['title'] }}</h5>
                                                                <div class="timeline-item__card-desc">
                                                                    {{ $story['description'] }}</div>
                                                            </div>
                                                        </div>
                                                        <div class="timeline-item__card-arrow"></div>
                                                    </div>
                                                    <div class="timeline-item__point">
                                                        <div
                                                            class="timeline-item__point-content timeline-item__point-content--icon">
                                                            <span class="jet-elements-icon"><i aria-hidden="true"
                                                                    class="fas fa-hand-holding-heart"></i></span>
                                                        </div>
                                                    </div>
                                                    <div class="timeline-item__meta">
                                                        <div class="timeline-item__meta-content">{{ $story['date'] }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 10. Wedding Gift Section (6ca44354 / #gift) -->
                @if($showGift)
                    <div id="gift"
                        class="has_eae_slider elementor-element elementor-element-6ca44354 e-con-full e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="6ca44354">
                        <div class="has_eae_slider elementor-element elementor-element-411c9f23 e-con-full e-flex e-con e-child"
                            data-e-type="container" data-element_type="container" data-id="411c9f23">
                            <div class="elementor-element elementor-element-28d27928 elementor-view-default elementor-widget elementor-widget-icon"
                                data-widget_type="icon.default">
                                <div class="elementor-icon-wrapper">
                                    <div class="elementor-icon">
                                        <i aria-hidden="true" class="fas fa-gifts"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-5e1d6c91 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"zoomIn","_animation_delay":200}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Wedding Gift</p>
                            </div>
                            <div class="elementor-element elementor-element-61661e8e elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Doa restu Anda merupakan karunia
                                    yang sangat berarti bagi kami. Dan jika memberi adalah ungkapan tanda kasih Anda, Anda
                                    dapat memberi kado secara cashless.</p>
                            </div>

                            <!-- Gift Physical Address Card -->
                            @if(!empty($giftAddress))
                                <div class="haven-bank-card haven-bank-card--address">
                                    <div class="haven-bank-card__top">
                                        <div class="haven-bank-card__logo haven-bank-card__logo--icon">
                                            <i aria-hidden="true" class="fas fa-gift"></i>
                                            <span>Kirim Kado</span>
                                        </div>
                                    </div>
                                    <div class="haven-bank-card__body">
                                        <p class="haven-bank-card__label">Nama Penerima</p>
                                        <p class="haven-bank-card__name">{{ $giftRecipient }}</p>
                                        <p class="haven-bank-card__label">Alamat Penerima</p>
                                        <p class="haven-bank-card__name haven-bank-card__address">{{ $giftAddress }}</p>
                                    </div>
                                    <div class="haven-bank-card__actions">
                                        <button type="button" @click.prevent="copyToClipboard(@js($giftAddress))"
                                            class="elementor-button haven-bank-card__copy">
                                            <span class="elementor-button-content-wrapper">
                                                <span><i aria-hidden="true" class="far fa-copy"></i></span>
                                                <span class="elementor-button-text">Salin Alamat</span>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            <!-- Dynamic Bank Account Cards (282adc1c) -->
                            @foreach($bankAccounts as $bIdx => $account)
                                @php
                                    $bankLogo = $resolveBankLogo($account['bank'] ?? '');
                                    $bankBadge = $bankLogo ? null : $resolveBankBadge($account['bank'] ?? '');
                                    $accNumber = (string) ($account['account_number'] ?? '');
                                    $accNumberDisplay = trim(chunk_split(preg_replace('/\s+/', '', $accNumber), 4, ' '));
                                    $accName = (string) ($account['account_name'] ?? $coupleTitle);
                                @endphp
                                <div class="haven-bank-card" wire:key="bank-{{ $bIdx }}">
                                    <div class="haven-bank-card__top">
                                        <div class="haven-bank-card__logo">
                                            @if($bankLogo)
                                                <img alt="{{ $account['bank'] ?? 'Bank' }}" loading="lazy" src="{{ $bankLogo }}" />
                                            @else
                                                <span class="haven-bank-wordmark"
                                                    style="--bank-bg: {{ $bankBadge['bg'] }}; --bank-fg: {{ $bankBadge['fg'] }}; --bank-accent: {{ $bankBadge['accent'] }};">{{ $bankBadge['label'] }}</span>
                                            @endif
                                        </div>
                                        <span class="haven-bank-card__chip" aria-hidden="true"></span>
                                    </div>
                                    <div class="haven-bank-card__body">
                                        <p class="haven-bank-card__label">No. Rekening</p>
                                        <p class="haven-bank-card__number">{{ $accNumberDisplay }}</p>
                                        <p class="haven-bank-card__label">Atas Nama</p>
                                        <p class="haven-bank-card__name">{{ $accName }}</p>
                                    </div>
                                    @if($accNumber !== '')
                                        <div class="haven-bank-card__actions">
                                            <button type="button" @click.prevent="copyToClipboard(@js(preg_replace('/\s+/', '', $accNumber)))"
                                                class="elementor-button haven-bank-card__copy">
                                                <span class="elementor-button-content-wrapper">
                                                    <span><i aria-hidden="true" class="far fa-copy"></i></span>
                                                    <span class="elementor-button-text">Salin Rekening</span>
                                                </span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 11. Best Wishes / RSVP Section (62b59e6f / #rsvp) -->
                @if($showRsvp)
                    <div id="rsvp"
                        class="has_eae_slider elementor-element elementor-element-62b59e6f e-con-full e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="62b59e6f">
                        <div class="elementor-element elementor-element-b0f0de4 elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"zoomIn","_animation_delay":200}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">RSVP &amp; Wishes</p>
                        </div>
                        <div class="elementor-element elementor-element-1244522a elementor-invisible elementor-widget elementor-widget-heading"
                            data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                            data-widget_type="heading.default">
                            <p class="elementor-heading-title elementor-size-default">Mohon konfirmasi kehadiran Anda serta sampaikan doa dan ucapan terbaik
                            </p>
                        </div>

                        <div class="elementor-element elementor-element-45292bd9 elementor-widget elementor-widget-wds_rsvp"
                            data-widget_type="wds_rsvp.default">
                            <div class="elementor-widget-container">
                                <div class="saic-wrapper saic-default saic-border saic-full">
                                    <!-- Ucapan Counter -->
                                    <div class="saic-wrap-link">
                                        <a href="#rsvp" @click.prevent
                                            class="saic-link saic-icon-link saic-icon-link-true">
                                            <i class="far fa-comments" style="margin-right: 6px; color: #AC873C;"></i>
                                            <span style="font-weight: 600; color: #1F1813;">{{ $wishesCount }}</span>
                                            <span style="color: #1F1813;">Ucapan</span>
                                            <span style="margin: 0 8px; color: #C8BAAC;">|</span>
                                            <i class="fas fa-user-check" style="margin-right: 6px; color: #AC873C;"></i>
                                            <span style="font-weight: 600; color: #1F1813;">{{ $rsvpAttendingGuests }}</span>
                                            <span style="color: #1F1813;">Tamu Hadir</span>
                                        </a>
                                    </div>

                                    <!-- Livewire RSVP & Wishes Form -->
                                    <div class="saic-wrap-form saic-clearfix">
                                        <form wire:submit.prevent="submitRSVP">
                                            @if (session()->has('rsvp_success'))
                                                <div
                                                    style="background: rgba(22, 163, 74, 0.14); border: 1px solid #16a34a; color: #14532d; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; text-align: center; font-weight: 500;">
                                                    <i class="fas fa-check-circle"
                                                        style="margin-right: 6px;"></i>{{ session('rsvp_success') }}
                                                </div>
                                            @endif

                                            <p class="comment-form-author saic-field-1" style="margin-bottom: 12px;">
                                                <input type="text" wire:model="rsvpName" class="saic-input"
                                                    placeholder="Nama Anda" required />
                                                @error('rsvpName') <span
                                                    style="display:block; color:#b91c1c; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                                                @enderror
                                            </p>

                                            <div class="saic-wrap-attendance" style="margin-bottom: 12px;">
                                                <label class="haven-rsvp-label" style="display: block; font-size: 12px; font-weight: 600; letter-spacing: 0.04em; color: #645345; margin-bottom: 6px; text-align: left;">Konfirmasi Kehadiran</label>
                                                <select wire:model.live="rsvpStatus" class="saic-select" required>
                                                    <option value="confirmed">Hadir</option>
                                                    <option value="declined">Tidak Hadir</option>
                                                    <option value="tentative">Masih Ragu</option>
                                                </select>
                                                @error('rsvpStatus') <span
                                                    style="display:block; color:#b91c1c; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            @if($rsvpStatus === 'confirmed')
                                                <div class="saic-wrap-guest" style="margin-bottom: 12px;">
                                                    <select wire:model="rsvpGuests" class="saic-select">
                                                        <option value="1">1 Orang</option>
                                                        <option value="2">2 Orang</option>
                                                        <option value="3">3 Orang</option>
                                                        <option value="4">4 Orang</option>
                                                        <option value="5">5 Orang</option>
                                                    </select>
                                                    @error('rsvpGuests') <span
                                                        style="display:block; color:#b91c1c; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            @endif

                                            <div class="saic-wrap-textarea" style="margin-bottom: 12px;">
                                                <textarea wire:model="rsvpMessage" class="saic-textarea"
                                                    placeholder="Tulis doa restu &amp; ucapan terbaik Anda..." rows="3"
                                                    required></textarea>
                                                @error('rsvpMessage') <span
                                                    style="display:block; color:#b91c1c; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="saic-wrap-submit saic-clearfix">
                                                <button type="submit" class="saic-submit-btn">
                                                    <span wire:loading.remove wire:target="submitRSVP"><i
                                                            class="fas fa-paper-plane"
                                                            style="margin-right: 6px;"></i>Kirim RSVP &amp; Ucapan</span>
                                                    <span wire:loading wire:target="submitRSVP"><i
                                                            class="fas fa-spinner fa-spin"
                                                            style="margin-right: 6px;"></i>Mengirim...</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Wishes Feed -->
                                    <ul class="saic-container-comments">
                                        @forelse ($wishesList as $wish)
                                            <li class="saic-item-comment" wire:key="wish-{{ $wish->id }}">
                                                <div style="display: flex; align-items: flex-start; gap: 10px;">
                                                    <div
                                                        style="width: 34px; height: 34px; border-radius: 50%; background: rgba(172,135,60,0.16); color: #645345; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; border: 1px solid rgba(172,135,60,0.45);">
                                                        {{ strtoupper(substr($wish->name ?? 'T', 0, 1)) }}
                                                    </div>
                                                    <div class="saic-comment-content" style="margin-left: 0; flex: 1;">
                                                        <div class="saic-comment-info"
                                                            style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px; margin-bottom: 4px;">
                                                            <span class="saic-commenter-name" style="color: #1F1813; font-weight: 600;">{{ $wish->name }}</span>
                                                            @if ($wish->attendance_status === 'confirmed' || $wish->attendance_status === 'present')
                                                                <span
                                                                    style="background: rgba(22,163,74,0.12); color: #166534; border: 1px solid rgba(22,163,74,0.35); font-size: 11px; padding: 2px 8px; border-radius: 12px;"><i
                                                                        class="fas fa-check"
                                                                        style="margin-right: 4px;"></i>Hadir
                                                                    ({{ $wish->pax ?? 1 }})</span>
                                                            @elseif ($wish->attendance_status === 'declined' || $wish->attendance_status === 'notpresent')
                                                                <span
                                                                    style="background: rgba(220,38,38,0.12); color: #991b1b; border: 1px solid rgba(220,38,38,0.35); font-size: 11px; padding: 2px 8px; border-radius: 12px;"><i
                                                                        class="fas fa-times"
                                                                        style="margin-right: 4px;"></i>Tidak Hadir</span>
                                                            @elseif ($wish->attendance_status === 'tentative' || $wish->attendance_status === 'notsure')
                                                                <span
                                                                    style="background: rgba(180,83,9,0.12); color: #92400e; border: 1px solid rgba(180,83,9,0.35); font-size: 11px; padding: 2px 8px; border-radius: 12px;"><i
                                                                        class="fas fa-question"
                                                                        style="margin-right: 4px;"></i>Masih Ragu</span>
                                                            @endif
                                                        </div>
                                                        <div class="saic-comment-text"
                                                            style="color: #2B211A; font-size: 13px; line-height: 1.5; margin-bottom: 4px;">
                                                            <p style="color: #2B211A;">{{ $wish->message }}</p>
                                                        </div>
                                                        <div class="saic-comment-time"
                                                            style="font-size: 10px; color: #6B5D52; text-align: right;">
                                                            {{ $wish->created_at ? $wish->created_at->diffForHumans() : 'Baru saja' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        @empty
                                            <li
                                                style="text-align: center; color: #5E5046; padding: 20px; font-size: 13px;">
                                                Belum ada ucapan. Jadilah yang pertama memberikan doa restu!
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($showTurutMengundang)
                    <!-- 12. Turut Mengundang Section (45bee847 -> 1327ef11) -->
                    <div class="has_eae_slider elementor-element elementor-element-45bee847 e-con-full e-flex e-con e-child"
                        data-e-type="container" data-element_type="container" data-id="45bee847">
                        <div class="has_eae_slider elementor-element elementor-element-1327ef11 e-con-full e-flex e-con e-child"
                            data-e-type="container" data-element_type="container" data-id="1327ef11">
                            <div class="elementor-element elementor-element-45b76c85 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"zoomIn","_animation_delay":200}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Turut Mengundang</p>
                            </div>
                            <div class="elementor-element elementor-element-6105e3e7 elementor-invisible elementor-widget elementor-widget-heading"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                                data-widget_type="heading.default">
                                <p class="elementor-heading-title elementor-size-default">Dengan segala hormat, kami sekeluarga
                                    turut mengundang Bapak/Ibu/Saudara(i) untuk berkenan hadir dan memberikan doa restu pada
                                    acara tersebut:</p>
                            </div>
                            <div class="elementor-element elementor-element-561d488e elementor-widget elementor-widget-text-editor"
                                data-widget_type="text-editor.default"
                                style="text-align: center; font-family: 'Caudex', serif; font-size: 14px; line-height: 1.8; color: #1F1813;">
                                @if($turutMengundangText !== '')
                                    {!! nl2br(e($turutMengundangText)) !!}
                                @elseif($nameOrder === 'bride_first')
                                    <strong>Keluarga Besar Mempelai Wanita</strong><br />
                                    {{ $brideParents }}<br /><br />
                                    <strong>Keluarga Besar Mempelai Pria</strong><br />
                                    {{ $groomParents }}
                                @else
                                    <strong>Keluarga Besar Mempelai Pria</strong><br />
                                    {{ $groomParents }}<br /><br />
                                    <strong>Keluarga Besar Mempelai Wanita</strong><br />
                                    {{ $brideParents }}
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 13. Closing Section (6e39e63b) -->
                <div class="has_eae_slider elementor-element elementor-element-6e39e63b e-con-full e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="6e39e63b">
                    @if($closingPhotoUrl)
                        <div class="elementor-element elementor-element-3840bd33 elementor-widget elementor-widget-image"
                            data-widget_type="image.default">
                            <div class="haven-closing-frame">
                                <img alt="{{ $coupleTitle }}" class="attachment-full size-full wp-image-2008"
                                    loading="lazy" decoding="async" src="{{ $closingPhotoUrl }}" />
                            </div>
                        </div>
                    @endif
                    <div class="elementor-element elementor-element-3d9f0283 elementor-invisible elementor-widget elementor-widget-text-editor"
                        data-settings='{"_animation":"fadeInUp","_animation_delay":300}'
                        data-widget_type="text-editor.default">
                        Menjadi sebuah kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dalam hari
                        bahagia ini. Terima kasih atas segala doa, ucapan dan perhatian yang diberikan.
                    </div>
                    <div class="elementor-element elementor-element-5feb91c1 custom-font-closing elementor-invisible elementor-widget elementor-widget-heading"
                        data-settings='{"_animation":"fadeInUp","_animation_mobile":"zoomIn"}'
                        data-widget_type="heading.default">
                        <h2 class="elementor-heading-title elementor-size-default haven-one-line">{{ $coupleTitle }}</h2>
                    </div>
                </div>

                <!-- 14. ExoInvite Luxury Footer (25bbf2e3) -->
                <footer class="has_eae_slider elementor-element elementor-element-25bbf2e3 haven-footer-wrap e-con-full e-flex e-con e-child"
                    data-e-type="container" data-element_type="container" data-id="25bbf2e3">
                    <div class="haven-footer-card">
                        <div style="position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;">
                            {{-- Minimalist Botanical Diamond Ornament --}}
                            <svg width="38" height="16" viewBox="0 0 38 16" fill="none" aria-hidden="true" style="margin-bottom:8px;opacity:0.92;">
                                <path d="M1 8h10M27 8h10" stroke="#E7D39F" stroke-width="0.9" stroke-linecap="round" stroke-opacity="0.72"/>
                                <path d="M19 1.5L25.5 8L19 14.5L12.5 8L19 1.5Z" fill="#E7D39F" fill-opacity="0.16" stroke="#E7D39F" stroke-width="1.1"/>
                                <path d="M19 4.5L22.5 8L19 11.5L15.5 8L19 4.5Z" fill="#E7D39F" fill-opacity="0.35" stroke="#E7D39F" stroke-width="0.9"/>
                                <circle cx="19" cy="8" r="1.4" fill="#E7D39F"/>
                            </svg>
                            <span style="font-family:'Cinzel',serif;font-size:9.5px;font-weight:600;letter-spacing:3.2px;text-transform:uppercase;color:#E7D39F;margin-bottom:10px;">
                                Digital Invitation By
                            </span>
                            <a href="{{ url('/') }}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                                <img alt="ExoInvite Logo" loading="lazy" src="{{ asset('assets/svg/logo-light.svg') }}"
                                    style="width:162px;max-width:72%;height:auto;display:block;filter:drop-shadow(0 4px 12px rgba(0,0,0,0.32));" />
                            </a>
                            <p style="font-family:'Caudex',serif;font-size:0.95rem;font-style:italic;color:rgba(255,248,239,0.84);margin:10px auto 0 !important;max-width:270px;line-height:1.55;">
                                Wujudkan undangan digital elegan &amp; berkesan untuk setiap momen istimewa Anda.
                            </p>
                            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="haven-footer-cta">
                                <span>Buat Undangan Seperti Ini</span>
                                <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                            <div style="width:110px;height:1px;background:linear-gradient(90deg,transparent,rgba(231,211,159,0.45),transparent);margin:18px auto 12px;"></div>
                            <div style="font-family:'Poppins',sans-serif;font-size:10.5px;color:rgba(231,211,159,0.72);letter-spacing:0.6px;">
                                &copy; {{ date('Y') }} ExoInvite &bull; All Rights Reserved
                            </div>
                        </div>
                    </div>
                </footer>

            </div>
        </div>
    </div>

    <!-- Right-Edge Luxury Control Pill (matching pill.css .zipill-panel.zipill-luxury) -->
    <div class="zipill-panel zipill-luxury zipill-live" data-side="right" role="group" aria-label="Kontrol undangan"
        x-show="isOpened" x-transition.opacity style="display: none;">
        @if($photoboothEnabled)
            <!-- Photobooth -->
            <button type="button" class="zipill-button" data-action="camera" data-tooltip="Photobooth"
                @click="$dispatch('open-photobooth')" title="Photobooth" aria-label="Buka photobooth">
                <svg class="zipill-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 8h3l2-3h6l2 3h3v11H4z"></path>
                    <circle cx="12" cy="13" r="3.5"></circle>
                </svg>
            </button>
        @endif
        <!-- Toggle Menu Dock -->
        <button type="button" class="zipill-button" @click="toggleMenu()" :aria-pressed="!menuCollapsed"
            :title="menuCollapsed ? 'Buka Menu Navigasi' : 'Tutup Menu Navigasi'" aria-label="Menu Navigasi">
            <svg class="zipill-icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9"></circle>
                <polygon points="15.5 8.5 13.5 13.5 8.5 15.5 10.5 10.5 15.5 8.5"></polygon>
            </svg>
            <span class="zipill-status-dot" aria-hidden="true"></span>
        </button>

        <!-- Auto Scroll Toggle + Live Circular Progress -->
        <button type="button" class="zipill-button" data-action="scroll" @click="toggleAutoScroll()"
            :aria-pressed="autoScrolling" :title="autoScrolling ? 'Hentikan Auto Scroll' : 'Mulai Auto Scroll'"
            :style="'--zipill-progress: ' + scrollProgress" aria-label="Gulir otomatis">
            <svg class="zipill-progress" viewBox="0 0 40 40" aria-hidden="true">
                <circle class="zipill-progress-track" cx="20" cy="20" r="17"></circle>
                <circle class="zipill-progress-value" cx="20" cy="20" r="17" pathLength="100"></circle>
            </svg>
            <span data-icon-idle x-show="!autoScrolling">
                <svg class="zipill-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 4v15m-5-5 5 5 5-5M8 4h8"></path>
                </svg>
            </span>
            <span data-icon-active x-show="autoScrolling" style="display: none;">
                <svg class="zipill-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 5v14M15 5v14"></path>
                </svg>
            </span>
            <span x-show="autoScrolling" @click.stop="cycleScrollSpeed()" class="haven-speed-chip"
                x-text="scrollSpeed + 'x'" title="Ubah kecepatan scroll" style="display: none;">1x</span>
        </button>

        <!-- Music Toggle -->
        <button type="button" class="zipill-button" data-action="music" @click="toggleMusic()" :aria-pressed="isPlaying"
            :title="isPlaying ? 'Jeda Musik' : 'Putar Musik'" aria-label="Putar musik">
            <svg class="zipill-icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10 17V6l10-2v11M10 9l10-2"></path>
                <ellipse cx="7" cy="17" rx="3" ry="2.5"></ellipse>
                <ellipse cx="17" cy="15" rx="3" ry="2.5"></ellipse>
            </svg>
            <span class="zipill-status-dot" aria-hidden="true"></span>
        </button>
    </div>

    @if($photoboothEnabled)
        <!-- Guest Photobooth (camera + invitation frame) -->
        <div x-data="havenPhotobooth(@js($photoboothConfig))" x-on:open-photobooth.window="open()"
            x-on:keydown.escape.window="if (isOpen) close()">
            <div class="haven-pb" x-show="isOpen" x-transition.opacity role="dialog" aria-modal="true" aria-label="Photobooth" style="display: none;">
                <div class="haven-pb-top">
                    <button type="button" class="haven-pb-icon" @click="close()" aria-label="Tutup photobooth">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"></path></svg>
                    </button>
                    <span class="haven-pb-title" x-text="step === 'result' ? 'Hasil Foto' : 'Photobooth'">Photobooth</span>
                    <button type="button" class="haven-pb-icon" x-show="step === 'camera'" @click="timer = timer ? 0 : 3"
                        :aria-pressed="timer > 0" title="Timer 3 detik" aria-label="Timer 3 detik">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="13" r="8"></circle><path d="M12 9v4l2.5 2M9 2h6"></path></svg>
                        <span x-text="timer ? '3 dtk' : 'Timer'">Timer</span>
                    </button>
                    <span x-show="step !== 'camera'" style="min-width: 44px;"></span>
                </div>

                <div class="haven-pb-stage">
                    <div class="haven-pb-shot" x-show="step === 'camera'">
                        <video x-ref="video" playsinline muted autoplay :style="videoStyle()"></video>
                        <canvas x-ref="overlay" width="1080" height="1920" aria-hidden="true"></canvas>
                        <div class="haven-pb-msg" x-show="error" x-text="error" style="display: none;"></div>
                        <div class="haven-pb-count" x-show="countdown > 0" x-text="countdown" style="display: none;"></div>
                        <div class="haven-pb-flash" x-show="flash" x-transition.opacity.duration.150ms style="display: none;"></div>
                    </div>
                    <div class="haven-pb-shot" x-show="step === 'result'" style="display: none;">
                        <img :src="resultUrl" alt="Hasil foto photobooth">
                    </div>
                </div>

                <div class="haven-pb-controls" x-show="step === 'camera'">
                    <div class="haven-pb-chips" role="group" aria-label="Bingkai dan filter">
                        <template x-for="f in frames" :key="f.key">
                            <button type="button" class="haven-pb-chip" :aria-pressed="frame === f.key" @click="frame = f.key; drawFrame()" x-text="f.label"></button>
                        </template>
                        <span class="haven-pb-sep" aria-hidden="true"></span>
                        <template x-for="f in filters" :key="f.key">
                            <button type="button" class="haven-pb-chip" :aria-pressed="filter === f.key" @click="filter = f.key" x-text="f.label"></button>
                        </template>
                    </div>
                    <div class="haven-pb-row">
                        <button type="button" class="haven-pb-round" @click="$refs.file.click()" :disabled="busy" aria-label="Pilih foto dari galeri" title="Pilih dari galeri">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"></rect><circle cx="9" cy="10" r="2"></circle><path d="M21 16l-5-5-9 9"></path></svg>
                        </button>
                        <button type="button" class="haven-pb-shutter" @click="shoot()" :disabled="busy || !streaming" aria-label="Ambil foto"><span></span></button>
                        <button type="button" class="haven-pb-round" @click="flip()" :disabled="busy || !canFlip" aria-label="Ganti kamera depan/belakang" title="Ganti kamera">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h3l2-3h6l2 3h3v11H4z"></path><path d="M9.5 13.5a2.5 2.5 0 0 0 4.6 1.3M14.5 12.5a2.5 2.5 0 0 0-4.6-1.3"></path></svg>
                        </button>
                    </div>
                    <input type="file" x-ref="file" accept="image/*" class="hidden" style="display: none;" @change="fromFile($event)">
                </div>

                <div class="haven-pb-controls" x-show="step === 'result'" style="display: none;">
                    <div class="haven-pb-actions">
                        <button type="button" class="haven-pb-action" @click="retake()">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7"></path></svg>
                            Foto Ulang
                        </button>
                        <button type="button" class="haven-pb-action haven-pb-action--main" @click="download()">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m-5-5 5 5 5-5M5 20h14"></path></svg>
                            Simpan
                        </button>
                        <button type="button" class="haven-pb-action" x-show="canShare" @click="share()">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"></circle><circle cx="6" cy="12" r="2.5"></circle><circle cx="18" cy="19" r="2.5"></circle><path d="M8.2 10.8l7.6-4.4M8.2 13.2l7.6 4.4"></path></svg>
                            Bagikan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Responsive Bottom Navigation Dock -->
    <div class="haven-bottom-dock" x-show="isOpened && !menuCollapsed"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">
        <a href="#hero" @click.prevent="scrollTo('#hero')" class="dock-btn" title="Awal">
            <i class="fas fa-home"></i><span>Awal</span>
        </a>
        <a href="#couple" @click.prevent="scrollTo('#couple')" class="dock-btn" title="Mempelai">
            <i class="fas fa-heart"></i><span>Pasangan</span>
        </a>
        @if($showCountdown)
            <a href="#countdown" @click.prevent="scrollTo('#countdown')" class="dock-btn" title="Waktu">
                <i class="fas fa-clock"></i><span>Waktu</span>
            </a>
        @endif
        <a href="#events" @click.prevent="scrollTo('#events')" class="dock-btn" title="Acara">
            <i class="fas fa-calendar-alt"></i><span>Acara</span>
        </a>
        @if($showGallery)
            <a href="#gallery" @click.prevent="scrollTo('#gallery')" class="dock-btn" title="Galeri">
                <i class="fas fa-images"></i><span>Galeri</span>
            </a>
        @endif
        @if($showLoveStory)
            <a href="#story" @click.prevent="scrollTo('#story')" class="dock-btn" title="Kisah">
                <i class="fas fa-book-open"></i><span>Cerita</span>
            </a>
        @endif
        @if($showGift)
            <a href="#gift" @click.prevent="scrollTo('#gift')" class="dock-btn" title="Kado">
                <i class="fas fa-gift"></i><span>Kado</span>
            </a>
        @endif
        @if($showRsvp)
            <a href="#rsvp" @click.prevent="scrollTo('#rsvp')" class="dock-btn" title="RSVP & Ucapan">
                <i class="fas fa-envelope-open-text"></i><span>RSVP</span>
            </a>
        @endif
        <button type="button" @click="menuCollapsed = true" title="Sembunyikan Menu"
            style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; background: rgba(255,255,255,0.12); color: #E7D39F; border: 1px solid rgba(231,211,159,0.35); border-radius: 50%; margin-left: 4px; cursor: pointer; flex-shrink: 0;">
            <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
        </button>
    </div>

    <!-- Lightbox Modal for Gallery -->
    <div x-show="lightboxOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" @click="lightboxOpen = false" class="haven-lightbox" style="display: none;">
        <img :src="lightboxImg" alt="Preview Galeri"
            style="max-width: 95vw; max-height: 90vh; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.8); object-fit: contain;" />
        <button type="button" @click="lightboxOpen = false" aria-label="Tutup galeri"
            style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.2); border: none; color: #fff; width: 40px; height: 40px; border-radius: 50%; font-size: 18px; cursor: pointer;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Toast Notification -->
    <div x-show="toastShow" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="haven-toast"
        style="display: none;">
        <i class="fas fa-check-circle" style="margin-right: 6px;"></i>
        <span x-text="toastMessage">Tersalin!</span>
    </div>
</div>
