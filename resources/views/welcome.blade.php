<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Job Portal') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #475569;
            --brand: #2563eb;
            --brand-dark: #1d4ed8;
            --ring: rgba(37, 99, 235, 0.25);
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: "Inter", system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
        }

        .container {
            width: min(1100px, 92vw);
            margin-inline: auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid var(--border);
        }

        .nav-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 72px;
        }

        .brand {
            font-weight: 800;
            text-decoration: none;
            color: var(--text);
            letter-spacing: -0.02em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            padding: 0.4rem 0.7rem;
            border-radius: 0.6rem;
        }

        .nav-links a:hover,
        .nav-links a:focus-visible {
            color: var(--text);
            background: #eff6ff;
            outline: none;
        }

        .hero {
            padding: 5rem 0 4rem;
        }

        .hero-grid {
            display: grid;
            gap: 2rem;
            align-items: center;
            grid-template-columns: 1.1fr 0.9fr;
        }

        h1 {
            font-size: clamp(2rem, 4vw, 3.5rem);
            line-height: 1.1;
            margin: 0 0 1rem;
            letter-spacing: -0.03em;
        }

        p.lead {
            margin: 0;
            color: var(--muted);
            font-size: clamp(1rem, 1.8vw, 1.2rem);
            max-width: 60ch;
        }

        .btn-group {
            margin-top: 1.8rem;
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .btn {
            border: 1px solid transparent;
            border-radius: 0.8rem;
            padding: 0.75rem 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s ease;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
            box-shadow: 0 10px 20px -12px var(--ring);
        }

        .btn-primary:hover,
        .btn-primary:focus-visible {
            background: var(--brand-dark);
            outline: none;
        }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover,
        .btn-secondary:focus-visible {
            border-color: #cbd5e1;
            outline: none;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1rem;
            padding: 1.2rem;
            box-shadow: 0 12px 30px -24px rgba(15, 23, 42, 0.4);
        }

        .stats {
            display: grid;
            gap: 0.9rem;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-top: 1.2rem;
        }

        .stat-value {
            font-size: 1.3rem;
            font-weight: 800;
            margin: 0;
        }

        .stat-label {
            margin: 0.2rem 0 0;
            color: var(--muted);
            font-size: 0.9rem;
        }

        section {
            padding: 4rem 0;
        }

        h2 {
            margin: 0 0 0.8rem;
            font-size: clamp(1.5rem, 2.8vw, 2.2rem);
            letter-spacing: -0.02em;
        }

        .muted {
            color: var(--muted);
            margin: 0;
            max-width: 70ch;
        }

        .feature-grid {
            margin-top: 1.5rem;
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 2rem 0;
            color: var(--muted);
            text-align: center;
            font-size: 0.95rem;
        }

        @media (max-width: 900px) {
            .hero-grid,
            .feature-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .nav-wrap {
                align-items: flex-start;
                flex-direction: column;
                padding: 0.8rem 0;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
@php
    $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : '#';
    $jobsUrl = \Illuminate\Support\Facades\Route::has('jobs.index') ? route('jobs.index') : '#features';
    $employerUrl = \Illuminate\Support\Facades\Route::has('employer.jobs.create')
        ? route('employer.jobs.create')
        : (\Illuminate\Support\Facades\Route::has('jobs.create') ? route('jobs.create') : '#mission');
@endphp

<nav class="navbar">
    <div class="container nav-wrap">
        <a href="#home" class="brand">JobPortal</a>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#mission">Mission</a>
            <a href="#features">Features</a>
            <a href="{{ $loginUrl }}">Login</a>
        </div>
    </div>
</nav>

<header id="home" class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Find meaningful work and hire with confidence.</h1>
            <p class="lead">A modern job portal connecting candidates with verified employers through a fast, transparent, and mobile-friendly experience.</p>
            <div class="btn-group">
                <a href="{{ $jobsUrl }}" class="btn btn-primary">Explore Jobs</a>
                <a href="{{ $employerUrl }}" class="btn btn-secondary">Post a Job</a>
            </div>
        </div>
        <aside class="card" aria-label="Job portal highlights">
            <h2 style="font-size: 1.2rem; margin-bottom: 0.2rem;">Platform Snapshot</h2>
            <p class="muted">Built for speed, clarity, and better hiring outcomes.</p>
            <div class="stats">
                <div>
                    <p class="stat-value">10k+</p>
                    <p class="stat-label">Active seekers</p>
                </div>
                <div>
                    <p class="stat-value">2.4k</p>
                    <p class="stat-label">Employers</p>
                </div>
                <div>
                    <p class="stat-value">95%</p>
                    <p class="stat-label">Application completion</p>
                </div>
            </div>
        </aside>
    </div>
</header>

<section id="mission">
    <div class="container">
        <h2>Our mission</h2>
        <p class="muted">We help people discover opportunities that fit their goals while giving employers the tools to attract qualified talent faster. Every listing is designed to be informative, searchable, and easy to apply to on any device.</p>
    </div>
</section>

<section id="features">
    <div class="container">
        <h2>What makes this portal effective</h2>
        <p class="muted">Everything from search to application is optimized to reduce friction for both candidates and employers.</p>
        <div class="feature-grid">
            <article class="card">
                <h3>Smart Discovery</h3>
                <p class="muted">Filter by location, work mode, and skill match to find relevant opportunities quickly.</p>
            </article>
            <article class="card">
                <h3>Verified Employers</h3>
                <p class="muted">Employer workflows support cleaner listings and higher trust for applicants.</p>
            </article>
            <article class="card">
                <h3>Fast Applications</h3>
                <p class="muted">A concise apply flow helps candidates complete submissions without drop-off.</p>
            </article>
        </div>
    </div>
</section>

<footer>
    <div class="container">© {{ date('Y') }} {{ config('app.name', 'JobPortal') }}. All rights reserved.</div>
</footer>
</body>
</html>
