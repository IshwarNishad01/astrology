<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') | Veda Vastu Design Studio</title>
    <link rel="shortcut icon" href="{{ custom_asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --vv-green: #263B32;
            --vv-green-hover: #35534a;
            --vv-gold: #B4935D;
            --vv-gold-dark: #85693a;
            --vv-ivory: #F4F0E7;
            --vv-sand: #ebe5d8;
            --vv-ink: #393A36;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at top center, #faf6ee 0%, var(--vv-ivory) 65%, var(--vv-sand) 100%);
            color: var(--vv-ink);
            font: 16px/1.65 'Manrope', Arial, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .vv-err-top {
            background: var(--vv-green);
            color: #fff;
            text-align: center;
            padding: 8px 16px;
            font-size: 12.5px;
            letter-spacing: .04em;
        }
        .vv-err-head {
            padding: 20px 24px;
            text-align: center;
            background: #fbf7ef;
            border-bottom: 1px solid #e3d9c3;
        }
        .vv-err-head img {
            height: 46px;
            width: auto;
            display: inline-block;
        }
        .vv-err-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
        }
        .vv-err-card {
            width: min(640px, 100%);
            background: #fffdf8;
            border: 1px solid #e3d9c3;
            border-top: 4px solid var(--vv-gold);
            border-radius: 12px;
            padding: clamp(32px, 5vw, 52px) clamp(22px, 5vw, 44px);
            text-align: center;
            box-shadow: 0 18px 44px rgba(38, 59, 50, .09);
        }
        .vv-err-code {
            font: 600 clamp(60px, 10vw, 88px)/1 'Cormorant Garamond', Georgia, serif;
            color: var(--vv-green);
            letter-spacing: .04em;
            margin-bottom: 10px;
        }
        .vv-err-div {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            max-width: 240px;
            margin: 0 auto 18px;
            color: var(--vv-gold);
        }
        .vv-err-div span {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--vv-gold));
            opacity: .75;
        }
        .vv-err-div span:last-child {
            background: linear-gradient(90deg, var(--vv-gold), transparent);
        }
        .vv-err-div svg {
            width: 44px;
            height: 22px;
            flex-shrink: 0;
        }
        .vv-err-eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .24em;
            text-transform: uppercase;
            color: var(--vv-gold-dark);
            margin-bottom: 10px;
        }
        .vv-err-card h1 {
            font: 500 clamp(28px, 4vw, 38px)/1.18 'Cormorant Garamond', Georgia, serif;
            color: var(--vv-green);
            margin-bottom: 14px;
        }
        .vv-err-msg {
            max-width: 480px;
            margin: 0 auto 28px;
            font-size: 15.5px;
            color: #555751;
        }
        .vv-err-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }
        .vv-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 10px 22px;
            border-radius: 5px;
            border: 1px solid var(--vv-gold);
            color: var(--vv-gold-dark);
            background: transparent;
            font: 700 14px 'Manrope', Arial, sans-serif;
            cursor: pointer;
            transition: .25s ease;
        }
        .vv-btn:hover {
            background: var(--vv-gold);
            color: #fff;
            transform: translateY(-2px);
        }
        .vv-btn.solid {
            background: var(--vv-green);
            border-color: var(--vv-green);
            color: #fff;
        }
        .vv-btn.solid:hover {
            background: var(--vv-green-hover);
            border-color: var(--vv-green-hover);
        }
        .vv-btn.tan {
            background: var(--vv-gold);
            border-color: var(--vv-gold);
            color: #1c1c18;
        }
        .vv-btn.tan:hover {
            background: #9f804c;
            border-color: #9f804c;
            color: #fff;
        }
        .vv-err-foot {
            background: #1e2f28;
            color: #d6bd8e;
            text-align: center;
            padding: 16px 20px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="vv-err-top">Veda Vastu Design Studio &bull; Global Consultancy (Remote &amp; In-Person)</div>
    <header class="vv-err-head">
        <a href="{{ url('/') }}">
            <img src="{{ custom_asset('assets/images/veda-vastu-logo-dark.png') }}" alt="Veda Vastu Design Studio">
        </a>
    </header>
    <main class="vv-err-main">
        <section class="vv-err-card" aria-labelledby="err-heading">
            <div class="vv-err-code">@yield('code')</div>
            <div class="vv-err-div" aria-hidden="true">
                <span></span>
                <svg viewBox="0 0 64 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M32 16C38 10 44 6 50 6C55.5 6 58 10.5 58 16C58 21.5 55.5 26 50 26C44 26 38 22 32 16C26 10 20 6 14 6C8.5 6 6 10.5 6 16C6 21.5 8.5 26 14 26C20 26 26 22 32 16Z" />
                </svg>
                <span></span>
            </div>
            <p class="vv-err-eyebrow">@yield('eyebrow')</p>
            <h1 id="err-heading">@yield('heading')</h1>
            <p class="vv-err-msg">@yield('message')</p>
            <div class="vv-err-actions">
                @yield('actions')
            </div>
        </section>
    </main>
    <footer class="vv-err-foot">
        &copy; {{ date('Y') }} Veda Vastu Design Studio. Where Vedic Wisdom Meets Intelligent Design.
    </footer>
</body>
</html>
