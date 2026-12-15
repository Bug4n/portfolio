@props(['code', 'eyebrow', 'title', 'message'])

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1C1F26">
    <title>{{ $code }} | {{ $title }}</title>
    <style>
        :root{color-scheme:dark;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif;color:#E8ECF4;background:#1C1F26}
        *{box-sizing:border-box}
        body{min-height:100vh;margin:0;display:grid;place-items:center;padding:24px;background:radial-gradient(circle at 85% 15%,rgba(47,107,224,.13),transparent 30rem),#1C1F26}
        main{position:relative;width:min(100%,760px);overflow:hidden;padding:clamp(2rem,7vw,5rem);border:1px solid rgba(255,255,255,.025);border-radius:30px;background:#1C1F26;box-shadow:14px 14px 28px #101216,-14px -14px 28px #272B35}
        .brand{display:inline-flex;align-items:center;gap:12px;margin-bottom:clamp(2rem,6vw,4rem);color:#E8ECF4;text-decoration:none;font-weight:600}
        .brand-mark{display:grid;width:42px;height:42px;place-items:center;border:1px solid rgba(141,176,255,.12);border-radius:14px;background:#1C1F26;color:#8DB0FF;box-shadow:5px 5px 10px #101216,-5px -5px 10px #272B35}
        .eyebrow{margin:0 0 12px;color:#8DB0FF;font-size:.85rem;font-weight:700;letter-spacing:.13em;text-transform:uppercase}
        .code{display:inline-block;margin:0 0 24px;padding:.18em .3em .28em;border-radius:22px;background:#1C1F26;box-shadow:inset 6px 6px 12px #101216,inset -6px -6px 12px #272B35;color:#8DB0FF;font-size:clamp(5rem,18vw,9rem);font-weight:700;letter-spacing:-.08em;line-height:.82}
        h1{max-width:14ch;margin:0;font-size:clamp(2rem,5vw,3rem);letter-spacing:-.04em;line-height:1.08}
        .message{max-width:42ch;margin:18px 0 28px;color:#A3ADC2;line-height:1.7}
        .actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
        .actions a{min-height:46px;display:inline-flex;align-items:center;justify-content:center;padding:10px 18px;border:0;border-radius:12px;background:#1C1F26;box-shadow:6px 6px 12px #101216,-6px -6px 12px #272B35;color:#E8ECF4;text-decoration:none;font-weight:600;transition:box-shadow .18s,color .18s,transform .18s}
        .actions a.primary{background:#2F6BE0;box-shadow:6px 6px 12px rgba(16,18,22,.62),-5px -5px 12px rgba(39,43,53,.82);color:#fff}
        .actions a:hover{box-shadow:inset 4px 4px 8px #101216,inset -4px -4px 8px #272B35;color:#8DB0FF;transform:translateY(1px)}
        .actions a.primary:hover{box-shadow:inset 4px 4px 8px rgba(16,18,22,.48),inset -4px -4px 8px rgba(141,176,255,.18);color:#fff}
        a:focus-visible{outline:3px solid #8DB0FF;outline-offset:3px}
        @media(max-width:480px){body{padding:16px}main{border-radius:22px}.actions{align-items:stretch}.actions a{width:100%}}
        @media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <main>
        <a class="brand" href="{{ url('/') }}" aria-label="Return to portfolio home">
            <span class="brand-mark" aria-hidden="true">&lt;/&gt;</span>
            <span>Von Cedric P. Miranda <span aria-hidden="true">/</span> Web developer</span>
        </a>
        <p class="eyebrow">{{ $eyebrow }}</p>
        <p class="code" aria-hidden="true">{{ $code }}</p>
        <h1>{{ $title }}</h1>
        <p class="message">{{ $message }}</p>
        <div class="actions">
            <a class="primary" href="{{ url('/') }}">Return to portfolio</a>
            <a href="{{ url('/#contact') }}">Contact me</a>
        </div>
    </main>
</body>
</html>
