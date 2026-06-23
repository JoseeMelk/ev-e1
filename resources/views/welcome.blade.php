@extends('layouts.app')

@section('title', 'JoseeMelk — Dev')

@section('content')

<div class="min-vh-100 d-flex flex-column" style="background:#0d1117">

    {{-- ── Subtle grid background ── --}}
    <style>
        body { background: #0d1117; }
        .hero-grid {
            background-image:
                linear-gradient(rgba(99,102,241,.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,.07) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .glow-purple { color: #a78bfa; }
        .glow-green  { color: #34d399; }

        .dev-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 16px;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
            text-decoration: none;
            display: block;
        }
        .dev-card:hover {
            transform: translateY(-4px);
            border-color: #6366f1;
            box-shadow: 0 0 0 1px #6366f1, 0 16px 40px rgba(99,102,241,.2);
        }
        .dev-card.green:hover {
            border-color: #34d399;
            box-shadow: 0 0 0 1px #34d399, 0 16px 40px rgba(52,211,153,.15);
        }

        .card-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }
        .icon-purple { background: rgba(99,102,241,.15); }
        .icon-green  { background: rgba(52,211,153,.12); }

        .badge-tech {
            background: #21262d;
            border: 1px solid #30363d;
            color: #8b949e;
            font-size: .7rem;
            font-weight: 600;
            padding: .25rem .6rem;
            border-radius: 6px;
            letter-spacing: .03em;
        }
        .badge-tech.php    { border-color: #7c3aed44; color: #a78bfa; background: #1e1a2e; }
        .badge-tech.laravel{ border-color: #ef444444; color: #f87171; background: #2a1a1a; }
        .badge-tech.pg     { border-color: #0ea5e944; color: #38bdf8; background: #0d1e2e; }
        .badge-tech.nginx  { border-color: #22c55e44; color: #4ade80; background: #0d2215; }
        .badge-tech.bs     { border-color: #8b5cf644; color: #c084fc; background: #1c1428; }

        .avatar-ring {
            width: 72px; height: 72px;
            border-radius: 50%;
            border: 2px solid #30363d;
            background: #21262d;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .avatar-initials {
            font-size: 1.5rem; font-weight: 800;
            background: linear-gradient(135deg, #a78bfa, #34d399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .dot-online {
            width: 10px; height: 10px; border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 2px #0d1117, 0 0 8px #34d399;
            display: inline-block;
        }

        .terminal-line {
            font-family: 'Courier New', monospace;
            font-size: .78rem;
            color: #8b949e;
            line-height: 1.8;
        }
        .terminal-line .prompt { color: #34d399; }
        .terminal-line .cmd    { color: #e2e8f0; }
        .terminal-line .out    { color: #6e7681; }

        .arrow-icon {
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity .2s, transform .2s;
        }
        .dev-card:hover .arrow-icon { opacity: 1; transform: translateX(0); }

        .divider-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, #30363d 30%, #30363d 70%, transparent);
        }
    </style>

    {{-- Hero --}}
    <div class="hero-grid flex-grow-1 d-flex flex-column align-items-center justify-content-center px-3 py-5">

        {{-- Header identity --}}
        <div class="text-center mb-5">
            <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                <div class="avatar-ring">
                    <span class="avatar-initials">JM</span>
                </div>
                <div class="text-start">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-white" style="font-size:1.1rem">JoseeMelk</span>
                        <span class="dot-online"></span>
                    </div>
                    <div class="text-muted small">Backend Developer</div>
                </div>
            </div>

            <h1 class="fw-bold mb-2" style="font-size:clamp(1.8rem,5vw,2.8rem); color:#e2e8f0; letter-spacing:-.03em">
                Evaluación Técnica
                <span style="background:linear-gradient(135deg,#a78bfa,#34d399);-webkit-background-clip:text;-webkit-text-fill-color:transparent">VPS A</span>
            </h1>
            <p class="text-muted mb-4" style="max-width:460px; margin:0 auto; font-size:.9rem; line-height:1.6">
                Migración MySQL → PostgreSQL · CRUD Laravel · Despliegue en DigitalOcean
            </p>

            {{-- Stack badges --}}
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <span class="badge-tech php">PHP 8</span>
                <span class="badge-tech laravel">Laravel 13</span>
                <span class="badge-tech pg">PostgreSQL</span>
                {{-- <span class="badge-tech nginx">Nginx</span> --}}
                <span class="badge-tech bs">Bootstrap 5</span>
            </div>
        </div>

        {{-- Cards --}}
        <div class="row g-4 w-100" style="max-width:720px">

            {{-- Products panel --}}
            <div class="col-md-6">
                <a href="{{ route('products.index') }}" class="dev-card p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="card-icon icon-purple">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#a78bfa" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3H8a2 2 0 00-2 2v2h12V5a2 2 0 00-2-2z"/>
                            </svg>
                        </div>
                        <svg class="arrow-icon" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#a78bfa" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </div>
                    <h5 class="fw-bold mb-1" style="color:#e2e8f0">Panel de Productos</h5>
                    <p class="text-muted small mb-3" style="font-size:.8rem;line-height:1.5">
                        CRUD completo con búsqueda, filtros, paginación, ordenamiento y exportación a Excel.
                    </p>
                    <div class="divider-line mb-3"></div>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge-tech">CRUD</span>
                        <span class="badge-tech">Filtros</span>
                        <span class="badge-tech">Exportar .xlsx</span>
                    </div>
                </a>
            </div>

            {{-- GitHub --}}
            <div class="col-md-6">
                <a href="https://github.com/JoseeMelk" target="_blank" rel="noopener" class="dev-card green p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="card-icon icon-green">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="#34d399">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.387.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.083-.73.083-.73 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.93 0-1.31.468-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23A11.52 11.52 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.29-1.552 3.297-1.23 3.297-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.807 5.625-5.48 5.92.43.372.823 1.102.823 2.222 0 1.606-.015 2.898-.015 3.293 0 .319.216.694.825.576C20.565 21.796 24 17.298 24 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                        </div>
                        <svg class="arrow-icon" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#34d399" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </div>
                    <h5 class="fw-bold mb-1" style="color:#e2e8f0">GitHub — JoseeMelk</h5>
                    <p class="text-muted small mb-3" style="font-size:.8rem;line-height:1.5">
                        Repositorio del proyecto con historial de commits, documentación y README de despliegue.
                    </p>
                    <div class="divider-line mb-3"></div>
                    <div class="d-flex align-items-center gap-2">
                        <span style="font-size:.75rem; color:#6e7681; font-family:monospace">github.com/JoseeMelk</span>
                    </div>
                </a>
            </div>
        </div>

        {{-- Footer --}}
        <div class="text-center mt-5">
            <p class="text-muted" style="font-size:.75rem">
                Hecho con ☕ por <span class="glow-purple fw-semibold">JoseeMelk</span>
                &nbsp;·&nbsp; Junio 2026
                &nbsp;·&nbsp; <span class="glow-green">DigitalOcean VPS</span>
            </p>
        </div>

    </div>
</div>

@endsection