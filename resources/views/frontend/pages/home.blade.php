@extends('frontend.layouts.master')

@section('title', 'SoCalChinese.com | Southern California Chinese Community Resource Platform')
@section('meta_description', 'Find homes, services, businesses, events, and community resources across Southern California.')

@php
    $assetBase = 'images/socal/';
    $heroSlides = [
        [
            'image' => 'hero-la.jpg',
            'alt' => 'Los Angeles skyline with palm trees at sunset',
            'title' => 'Your Guide to Southern California',
            'subtitle' => 'Find homes • Find services • Find businesses • Connect with your community',
        ],
        [
            'image' => 'dim-sum.jpg',
            'alt' => 'Traditional Chinese dim sum dishes',
            'title' => 'Discover the Best Chinese Food',
            'subtitle' => 'Explore trusted restaurants, local favorites, banquet dining, and more',
        ],
        [
            'image' => 'solar.jpg',
            'alt' => 'Professional services in Southern California',
            'title' => 'Trusted Local Services Near You',
            'subtitle' => 'Connect with experienced professionals serving the SoCal Chinese community',
        ],
    ];
    $quickCategories = [
        ['icon' => 'home', 'label' => 'Home Buying'],
        ['icon' => 'scale', 'label' => 'Attorneys'],
        ['icon' => 'shield', 'label' => 'Doctors'],
        ['icon' => 'utensils', 'label' => 'Food & Dining'],
        ['icon' => 'users', 'label' => 'Senior Services'],
        ['icon' => 'book', 'label' => 'Tutoring'],
        ['icon' => 'sun', 'label' => 'Solar'],
        ['icon' => 'car', 'label' => 'Auto Repair'],
        ['icon' => 'grid', 'label' => 'More Categories'],
    ];
    $foodItems = [
        ['label' => 'Sichuan Cuisine — 川菜', 'img' => 'dim-sum.jpg'],
        ['label' => 'Cantonese Cuisine — 粤菜', 'img' => 'hot-pot.jpg'],
        ['label' => 'Shandong Cuisine — 鲁菜', 'img' => 'banquet.jpg'],
        ['label' => 'Jiangsu Cuisine — 苏菜', 'img' => 'auto-repair.jpg'],
        ['label' => 'Hunan Cuisine — 湘菜', 'img' => 'hot-pot.jpg'],
        ['label' => 'Zhejiang Cuisine — 浙菜', 'img' => 'tax.jpg'],
        ['label' => 'Fujian — 福建菜 / 闽菜', 'img' => 'dim-sum.jpg'],
        ['label' => 'Anhui — 安徽菜 / 徽菜', 'img' => 'banquet.jpg'],
        ['label' => 'Northeast Chinese Cuisine — 东北菜', 'img' => 'hero-la.jpg'],
        ['label' => 'Shanghai Cuisine — 上海菜 / 本帮菜', 'img' => 'banquet.jpg'],
        ['label' => 'Hong Kong — 港式美食', 'img' => 'hot-pot.jpg'],
        ['label' => 'Beijing — 北京菜 / 京菜', 'img' => 'tax.jpg'],
    ];
    $services = [
        ['title' => 'Real Estate & Realtors', 'sub' => 'Real Estate', 'img' => 'hero-la.jpg', 'tags' => ['Buying', 'Selling', 'Agents']],
        ['title' => 'Attorneys', 'sub' => 'Legal Services', 'img' => 'tax.jpg', 'tags' => ['Immigration', 'Litigation', 'Business Law']],
        ['title' => 'Doctors & Healthcare', 'sub' => 'Healthcare', 'img' => 'agent.png', 'tags' => ['Family Medicine', 'Dentist', 'Eye Care']],
        ['title' => 'Senior Services', 'sub' => 'Senior Care', 'img' => 'banquet.jpg', 'tags' => ['Elder Care', 'Assisted Living', 'Health']],
        ['title' => 'Tutoring & Classes', 'sub' => 'Education', 'img' => 'agent.png', 'tags' => ['Math', 'English', 'Music']],
        ['title' => 'Solar Energy', 'sub' => 'Solar Solutions', 'img' => 'solar.jpg', 'tags' => ['Home Solar', 'Commercial', 'Backup Power']],
        ['title' => 'Auto Repair', 'sub' => 'Auto Services', 'img' => 'auto-repair.jpg', 'tags' => ['Maintenance', 'Repair', 'Tires']],
        ['title' => 'Handyman', 'sub' => 'Home Services', 'img' => 'tax.jpg', 'tags' => ['Plumbing', 'Painting', 'Renovation']],
        ['title' => 'Accountants & CPA', 'sub' => 'Financial Services', 'img' => 'tax.jpg', 'tags' => ['Tax Filing', 'Bookkeeping', 'Payroll']],
        ['title' => 'Insurance Services', 'sub' => 'Insurance', 'img' => 'agent.png', 'tags' => ['Home', 'Auto', 'Business']],
        ['title' => 'Business Consulting', 'sub' => 'Professional Services', 'img' => 'hero-la.jpg', 'tags' => ['Startups', 'Strategy', 'Operations']],
        ['title' => 'Fitness & Wellness', 'sub' => 'Health & Fitness', 'img' => 'solar.jpg', 'tags' => ['Training', 'Wellness', 'Classes']],
    ];
    $featured = [
        ['name' => 'Ameriway Realty', 'rating' => '5.0 (128)', 'meta' => 'Real Estate • Irvine', 'img' => 'hero-la.jpg'],
        ['name' => 'Law Offices of Zhang', 'rating' => '5.0 (96)', 'meta' => 'Legal • San Gabriel Valley', 'img' => 'tax.jpg'],
        ['name' => 'Kang Medical Center', 'rating' => '5.0 (68)', 'meta' => 'Healthcare • Alhambra', 'img' => 'agent.png'],
        ['name' => 'Xiang River Restaurant', 'rating' => '4.8 (102)', 'meta' => 'Chinese Cuisine • Rowland Heights', 'img' => 'hot-pot.jpg'],
        ['name' => 'Sunrun Solar', 'rating' => '4.9 (74)', 'meta' => 'Solar Energy • Irvine', 'img' => 'solar.jpg'],
    ];
@endphp

@section('page_css')
    <style>
        .icon {
            width: 34px;
            height: 34px;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .hero {
            position: relative;
            min-height: 420px;
            display: grid;
            align-items: center;
            overflow: hidden;
            background: #ddd;
        }

        .hero::before {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgb(0 0 0 / 0.56) 0%, rgb(0 0 0 / 0.30) 55%, rgb(0 0 0 / 0.20) 100%);
            content: "";
            z-index: 1;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transform: scale(1.03);
            transition: opacity 700ms ease, transform 5s ease;
        }

        .hero-bg.is-active {
            opacity: 1;
            transform: scale(1);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero h1 {
            max-width: 850px;
            margin: 0 auto 8px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(34px, 4.1vw, 55px);
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: #fff;
            text-shadow: 0 2px 16px rgb(0 0 0 / 0.28);
        }

        .hero-sub {
            margin: 0 0 22px;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            text-shadow: 0 1px 8px rgb(0 0 0 / 0.45);
        }

        .hero-copy { display: none; }
        .hero-copy.is-active { display: block; animation: hero-copy-in 500ms ease both; }

        @keyframes hero-copy-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }


        .hero-sub span {
            margin-inline: 8px;
        }

        .search-shell {
            width: min(760px, 100%);
            display: grid;
            grid-template-columns: 180px 1fr 114px;
            gap: 0;
            margin: 0 auto;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 12px 28px rgb(0 0 0 / 0.18);
        }

        .search-shell select,
        .search-shell input,
        .search-shell button {
            min-height: 58px;
            border: 0;
            font: inherit;
            font-weight: 700;
        }

        .search-shell select {
            padding: 0 20px;
            color: #313131;
            border-right: 1px solid #e5e5e5;
            background: #fff;
        }

        .search-field {
            position: relative;
        }

        .search-field::before {
            position: absolute;
            top: 50%;
            left: 18px;
            width: 18px;
            height: 18px;
            border: 2px solid #9ca0a8;
            border-radius: 50%;
            content: "";
            transform: translateY(-50%);
        }

        .search-field::after {
            position: absolute;
            top: 32px;
            left: 34px;
            width: 8px;
            height: 2px;
            background: #9ca0a8;
            content: "";
            transform: rotate(45deg);
        }

        .search-shell input {
            width: 100%;
            padding: 0 16px 0 52px;
            color: #222;
        }

        .search-shell button,
        .red-button {
            color: #fff;
            background: var(--site-red);
            font-weight: 900;
            cursor: pointer;
        }

        .quick-bar {
            position: relative;
            z-index: 3;
            transform: translateY(-48px);
            margin-bottom: -18px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(9, 1fr);
            gap: 0;
            padding: 24px 26px;
            border-radius: 10px;
            background: #fff;
            box-shadow: var(--site-shadow);
        }

        .quick-item {
            display: grid;
            justify-items: center;
            gap: 10px;
            color: var(--site-red);
            text-decoration: none;
        }

        .quick-item span {
            color: #111;
            font-size: 12px;
            font-weight: 800;
        }

        .page-section {
            padding: 22px 0;
        }

        .promo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }

        .promo-card {
            min-height: 204px;
            display: grid;
            grid-template-columns: 1fr 230px;
            align-items: center;
            gap: 20px;
            padding: 26px;
            border: 1px solid var(--site-border);
            border-radius: 10px;
            overflow: hidden;
            background: #fff7ef;
        }

        .promo-card.alt {
            background: #f6f6f4;
        }

        .promo-card h2 {
            margin: 0 0 10px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 25px;
            line-height: 1.05;
        }

        .promo-card p {
            margin: 0 0 18px;
            color: #444;
            font-size: 15px;
            line-height: 1.5;
        }

        .small-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 18px;
            border: 0;
            border-radius: 5px;
            color: #fff;
            background: var(--site-red);
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
        }

        .small-button.dark {
            background: #555;
        }

        .promo-card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            object-position: top center;
        }

        .section-title {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            margin: 10px 0 24px;
            font-size: 25px;
            line-height: 1;
            text-align: center;
        }

        .section-title::after {
            position: absolute;
            bottom: -11px;
            width: 48px;
            height: 3px;
            border-radius: 10px;
            background: var(--site-red);
            content: "";
        }

        .section-title-row { position: relative; }
        .section-title-row .view-link { position: absolute; top: 50%; right: 0; transform: translateY(-50%); }

        .food-layout {
            display: grid;
            grid-template-columns: 410px 1fr;
            gap: 26px;
        }

        .feature-food {
            position: relative;
            min-height: 480px;
            display: flex;
            align-items: end;
            padding: 34px;
            border-radius: 10px;
            overflow: hidden;
            color: #fff;
            background: #111;
        }

        .feature-food img,
        .listing-card img,
        .food-tile img,
        .service-card img,
        .resource-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .feature-food::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgb(0 0 0 / 0.05), rgb(0 0 0 / 0.75));
            content: "";
        }

        .feature-food-content {
            position: relative;
            z-index: 1;
        }

        .feature-food h2 {
            max-width: 310px;
            margin: 0 0 12px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 35px;
            line-height: 1.1;
        }

        .feature-food p {
            max-width: 290px;
            margin: 0 0 18px;
            font-size: 17px;
            line-height: 1.45;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .food-tile {
            position: relative;
            min-height: 118px;
            border-radius: 8px;
            overflow: hidden;
            background: #ddd;
        }

        .food-tile b {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: 10px;
            color: #111;
            background: rgb(255 255 255 / 0.92);
            font-size: 13px;
            text-align: center;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .service-card {
            border: 1px solid var(--site-border);
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 5px 16px rgb(0 0 0 / 0.04);
        }

        .service-img {
            position: relative;
            height: 180px;
            overflow: hidden;
        }

        .service-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .service-body {
            padding: 13px 12px 16px;
            text-align: center;
        }

        .service-body h3 {
            margin: 0 0 4px;
            font-size: 14px;
        }

        .service-body p {
            margin: 0 0 12px;
            color: #666;
            font-size: 12px;
        }

        .tag-row {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .tag-row span,
        .city-pill {
            padding: 6px 12px;
            border: 1px solid #e5e5e2;
            border-radius: 5px;
            color: #555;
            background: #fbfbfa;
            font-size: 10px;
            font-weight: 800;
        }

        .trust-banner {
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            align-items: center;
            gap: 22px;
            margin-top: 18px;
            padding: 18px 24px;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(90deg, #103d63, #285c86);
            overflow: hidden;
        }

        .trust-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            border: 2px solid rgb(255 255 255 / 0.72);
            border-radius: 12px;
            font-size: 28px;
        }

        .trust-banner h2 {
            margin: 0 0 5px;
            font-size: 23px;
        }

        .trust-banner p {
            margin: 0;
            font-size: 14px;
        }

        .trust-people {
            height: 70px;
            width: 220px;
            object-fit: cover;
            object-position: top;
        }

        .outline-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 18px;
            border: 1px solid rgb(255 255 255 / 0.75);
            border-radius: 5px;
            color: #fff;
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
        }

        .resource-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px;
        }

        .resource-card {
            position: relative;
            min-height: 132px;
            padding: 20px;
            border: 1px solid var(--site-border);
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
        }

        .resource-card img {
            left: auto;
            width: 48%;
            opacity: 0.92;
        }

        .resource-card-content {
            position: relative;
            z-index: 1;
            width: 56%;
        }

        .resource-card h3 {
            margin: 0 0 8px;
            font-size: 14px;
        }

        .resource-card p {
            margin: 0 0 12px;
            color: #555;
            font-size: 12px;
            line-height: 1.35;
        }

        .city-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 14px;
        }

        .merchant-banner {
            display: grid;
            grid-template-columns: auto 1fr repeat(3, 110px) 170px;
            align-items: center;
            gap: 24px;
            margin-top: 28px;
            padding: 18px 24px;
            border-radius: 8px;
            background: #fff1dd;
        }

        .merchant-badge {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: #fff;
            background: #c78336;
            font-size: 26px;
        }

        .merchant-banner h3 {
            margin: 0 0 4px;
            font-size: 19px;
        }

        .merchant-banner p,
        .merchant-step small {
            margin: 0;
            color: #555;
            font-size: 12px;
        }

        .merchant-step {
            display: grid;
            justify-items: center;
            gap: 5px;
            text-align: center;
        }

        .merchant-step b {
            color: #b06b22;
            font-size: 20px;
        }

        .merchant-building {
            height: 72px;
            object-fit: cover;
            border-radius: 8px;
        }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .section-head h2 {
            margin: 0;
            font-size: 20px;
        }

        .view-link {
            color: #111;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .listing-wrap {
            position: relative;
        }

        .listing-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 18px;
        }

        .listing-card {
            overflow: hidden;
            border: 1px solid var(--site-border);
            border-radius: 9px;
            background: #fff;
        }

        .listing-image {
            position: relative;
            height: 126px;
            overflow: hidden;
        }

        .listing-body {
            padding: 12px;
        }

        .listing-body h3 {
            margin: 0 0 7px;
            font-size: 14px;
        }

        .rating {
            color: #f3a018;
            font-size: 12px;
            font-weight: 900;
        }

        .listing-body p {
            margin: 6px 0 0;
            color: #555;
            font-size: 12px;
        }

        .arrow-button {
            position: absolute;
            top: 50%;
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid var(--site-border);
            border-radius: 50%;
            color: #555;
            background: #fff;
            box-shadow: var(--site-shadow);
            transform: translateY(-50%);
        }

        .arrow-button.prev {
            left: -50px;
        }

        .arrow-button.next {
            right: -50px;
        }

        .site-footer {
            padding: 32px 0 22px;
            border-top: 1px solid var(--site-border);
            background: #fff;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.45fr 0.8fr 0.9fr 0.8fr 1.3fr;
            gap: 42px;
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            color: #111;
            text-decoration: none;
        }

        .footer-brand img {
            display: block;
            width: 210px;
            height: auto;
        }

        .site-footer p {
            color: #555;
            font-size: 12px;
            line-height: 1.5;
        }

        .site-footer h3 {
            margin: 0 0 12px;
            font-size: 14px;
        }

        .site-footer a:not(.footer-brand) {
            display: block;
            margin-bottom: 7px;
            color: #555;
            font-size: 12px;
            text-decoration: none;
        }

        .socials {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }

        .socials a {
            width: 22px;
            height: 22px;
            display: grid !important;
            place-items: center;
            border-radius: 50%;
            color: #fff !important;
            background: #1ab45f;
            font-size: 8px !important;
        }

        .socials a:nth-child(2) { background: #1877f2; }
        .socials a:nth-child(3) { background: #d62976; }
        .socials a:nth-child(4) { background: #ff0000; }
        .socials a:nth-child(5) { background: #0a66c2; }

        .newsletter {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            margin-top: 14px;
        }

        .newsletter input {
            min-height: 38px;
            min-width: 0;
            padding: 0 12px;
            border: 1px solid var(--site-border);
            border-radius: 5px;
            font: inherit;
            font-size: 12px;
        }

        .newsletter button {
            min-height: 38px;
            padding: 0 16px;
            border: 0;
            border-radius: 5px;
            color: #fff;
            background: var(--site-red);
            font-size: 12px;
            font-weight: 900;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--site-border);
            color: #6a6a6a;
            font-size: 12px;
        }

        @media (max-width: 1180px) {
            .quick-grid {
                grid-template-columns: repeat(5, 1fr);
                row-gap: 20px;
            }

            .food-layout,
            .promo-grid,
            .resource-grid {
                grid-template-columns: 1fr;
            }

            .service-grid,
            .listing-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .merchant-banner {
                grid-template-columns: auto 1fr;
            }

            .merchant-step,
            .merchant-building {
                display: none;
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 760px) {
            .app-container {
                width: min(100% - 24px, 1320px);
            }

            .hero {
                min-height: 410px;
            }

            .hero-sub {
                font-size: 12px;
            }

            .section-title-row .view-link {
                position: static;
                display: block;
                margin: -8px 0 20px;
                text-align: right;
                transform: none;
            }

            .search-shell {
                grid-template-columns: 1fr;
            }

            .search-shell select {
                border-right: 0;
                border-bottom: 1px solid #eee;
            }

            .quick-bar {
                transform: translateY(-28px);
            }

            .quick-grid,
            .food-grid,
            .service-grid,
            .listing-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .promo-card {
                grid-template-columns: 1fr;
            }

            .food-layout {
                gap: 18px;
            }

            .feature-food {
                min-height: 340px;
            }

            .trust-banner {
                grid-template-columns: 1fr;
                text-align: center;
                justify-items: center;
            }

            .trust-people {
                display: none;
            }

            .resource-card-content {
                width: 70%;
            }

            .arrow-button {
                display: none;
            }

            .footer-grid,
            .footer-bottom {
                grid-template-columns: 1fr;
                display: grid;
            }
        }
    </style>
@endsection

@section('page_js')
    <script>
        (() => {
            const hero = document.querySelector('.hero');
            if (!hero) return;

            const backgrounds = [...hero.querySelectorAll('.hero-bg')];
            const copies = [...hero.querySelectorAll('.hero-copy')];
            let current = 0;
            let timer;

            const showSlide = (index) => {
                current = (index + backgrounds.length) % backgrounds.length;
                backgrounds.forEach((item, itemIndex) => item.classList.toggle('is-active', itemIndex === current));
                copies.forEach((item, itemIndex) => item.classList.toggle('is-active', itemIndex === current));
            };

            const start = () => {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                clearInterval(timer);
                timer = setInterval(() => showSlide(current + 1), 5000);
            };

            hero.addEventListener('mouseenter', () => clearInterval(timer));
            hero.addEventListener('mouseleave', start);
            start();
        })();
    </script>
@endsection

@section('content')
    <section class="hero">
        @foreach ($heroSlides as $index => $slide)
            <img class="hero-bg{{ $index === 0 ? ' is-active' : '' }}" src="{{ asset($assetBase . $slide['image']) }}" alt="{{ $slide['alt'] }}">
        @endforeach
        <div class="app-container hero-content">
            @foreach ($heroSlides as $index => $slide)
                <div class="hero-copy{{ $index === 0 ? ' is-active' : '' }}">
                    <h1>{{ $slide['title'] }}</h1>
                    <p class="hero-sub">{{ $slide['subtitle'] }}</p>
                </div>
            @endforeach
            <form class="search-shell">
                <select aria-label="Category">
                    <option>All Categories</option>
                    <option>Real Estate</option>
                    <option>Life Services</option>
                </select>
                <label class="search-field">
                    <input type="search" placeholder="Search services, businesses, locations, keywords">
                </label>
                <button type="submit">Search</button>
            </form>
        </div>
    </section>

    <section class="quick-bar" id="categories">
        <div class="app-container">
            <div class="quick-grid">
                @foreach ($quickCategories as $category)
                    <a class="quick-item" href="#">
                        @include('frontend.pages.partials.inline-icon', ['name' => $category['icon']])
                        <span>{{ $category['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="app-container promo-grid">
            <article class="promo-card">
                <div>
                    <h2>Buy With Confidence<br>Professional Real Estate Services</h2>
                    <p>Homes, investment, school districts, and one-stop real estate solutions.</p>
                    <a class="small-button" href="#">View Listings</a>
                </div>
                <img src="{{ asset($assetBase . 'agent.png') }}" alt="Professional real estate agent">
            </article>
            <article class="promo-card alt">
                <div>
                    <h2>Professional Tax Services<br>Compliant & Reliable Filing</h2>
                    <p>Personal tax, business tax, and tax planning.</p>
                    <a class="small-button dark" href="#">Learn More</a>
                </div>
                <img src="{{ asset($assetBase . 'tax.jpg') }}" alt="Tax documents and calculator">
            </article>
        </div>
    </section>

    <section class="page-section">
        <div class="app-container">
            <div class="section-title-row">
                <h2 class="section-title">Food & Entertainment</h2>
                <a class="view-link" href="#">View All Food →</a>
            </div>
            <div class="food-layout">
                <article class="feature-food">
                    <img src="{{ asset($assetBase . 'dim-sum.jpg') }}" alt="Dim sum in bamboo steamers">
                    <div class="feature-food-content">
                        <h2>Discover the Best Food & Fun in SoCal</h2>
                        <p>Explore authentic flavors and unforgettable experiences.</p>
                        <a class="small-button" href="#">Explore Now</a>
                    </div>
                </article>
                <div class="food-grid">
                    @foreach ($foodItems as $food)
                        <article class="food-tile">
                            <img src="{{ asset($assetBase . $food['img']) }}" alt="{{ $food['label'] }}">
                            <b>{{ $food['label'] }}</b>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="app-container">
            <h2 class="section-title">Professional Services</h2>
            <div class="service-grid">
                @foreach ($services as $service)
                    <article class="service-card">
                        <div class="service-img">
                            <img src="{{ asset($assetBase . $service['img']) }}" alt="{{ $service['title'] }}">
                        </div>
                        <div class="service-body">
                            <h3>{{ $service['title'] }}</h3>
                            <p>{{ $service['sub'] }}</p>
                            <div class="tag-row">
                                @foreach ($service['tags'] as $tag)
                                    <span>{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="trust-banner">
                <div class="trust-icon">♙</div>
                <div>
                    <h2>Trusted Professional Services for Peace of Mind Every Day</h2>
                    <p>Strict screening • User reviews • Real word-of-mouth • Trustworthy recommendations</p>
                </div>
                <img class="trust-people" src="{{ asset($assetBase . 'agent.png') }}" alt="Trusted professional team">
                <a class="outline-button" href="#">Learn How We Vet</a>
            </aside>
        </div>
    </section>

    <section class="page-section">
        <div class="app-container">
            <h2 class="section-title">Community Resources & Events</h2>
            <div class="resource-grid">
                <article class="resource-card">
                    <img src="{{ asset($assetBase . 'hero-la.jpg') }}" alt="Community events">
                    <div class="resource-card-content">
                        <h3>Community Events</h3>
                        <p>Discover local events and connect with the community.</p>
                        <a class="small-button dark" href="#">View Events</a>
                    </div>
                </article>
                <article class="resource-card">
                    <img src="{{ asset($assetBase . 'agent.png') }}" alt="Newcomer resources">
                    <div class="resource-card-content">
                        <h3>Newcomer Resources</h3>
                        <p>Resources and guides to help you settle in and thrive.</p>
                        <a class="small-button dark" href="#">Get Started</a>
                    </div>
                </article>
                <article class="resource-card">
                    <div class="resource-card-content" style="width:100%">
                        <h3>Popular Cities</h3>
                        <div class="city-grid">
                            <span class="city-pill">Los Angeles</span>
                            <span class="city-pill">Irvine</span>
                            <span class="city-pill">San Gabriel Valley</span>
                            <span class="city-pill">Orange County</span>
                            <span class="city-pill">San Diego</span>
                            <span class="city-pill">More Cities</span>
                        </div>
                    </div>
                </article>
            </div>

            <aside class="merchant-banner">
                <div class="merchant-badge">★</div>
                <div>
                    <h3>Featured Merchant Placement <span>– Increase Your Brand Visibility</span></h3>
                    <p>Grow with the Southern California Chinese community.</p>
                </div>
                <div class="merchant-step"><b>◎</b><small>Targeted<br>Exposure</small></div>
                <div class="merchant-step"><b>↗</b><small>Efficient<br>Reach</small></div>
                <div class="merchant-step"><b>♛</b><small>Brand<br>Trust</small></div>
                <img class="merchant-building" src="{{ asset($assetBase . 'hero-la.jpg') }}" alt="Featured merchant storefront">
            </aside>
        </div>
    </section>

    <section class="page-section" style="padding-bottom: 34px">
        <div class="app-container">
            <div class="section-head">
                <h2>Featured Listings</h2>
                <a class="view-link" href="#">View All →</a>
            </div>
            <div class="listing-wrap">
                <button class="arrow-button prev" type="button" aria-label="Previous">‹</button>
                <div class="listing-grid">
                    @foreach ($featured as $listing)
                        <article class="listing-card">
                            <div class="listing-image">
                                <img src="{{ asset($assetBase . $listing['img']) }}" alt="{{ $listing['name'] }}">
                            </div>
                            <div class="listing-body">
                                <h3>{{ $listing['name'] }}</h3>
                                <div class="rating">★ ★ ★ ★ ★ <span>{{ $listing['rating'] }}</span></div>
                                <p>{{ $listing['meta'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <button class="arrow-button next" type="button" aria-label="Next">›</button>
            </div>
        </div>
    </section>
@endsection
