<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} — {{ $job_title }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        serif: ['Source Serif 4', 'serif'],
                    },
                    colors: {
                        navy: '#0B1220',
                        slate_deep: '#111C31',
                        corporate: '#2563EB',
                        mist: '#F4F7FB',
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #F4F7FB; color: #0F172A; }
        .timeline { position: relative; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 6px;
            bottom: 6px;
            width: 2px;
            background: linear-gradient(#2563EB, rgba(37, 99, 235, .08));
        }
        .timeline-dot {
            position: absolute;
            left: 0;
            top: 6px;
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #fff;
            border: 3px solid #2563EB;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
        }
        .sidebar-link { transition: color .2s ease, transform .2s ease; }
        .sidebar-link:hover { color: #93C5FD; transform: translateX(3px); }
        .card-lift { transition: transform .25s ease, box-shadow .25s ease; }
        .card-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px -24px rgba(15, 23, 42, .45);
        }
        @media print {
            .no-print { display: none !important; }
            aside { position: static !important; width: 100% !important; height: auto !important; }
            main { margin-left: 0 !important; }
            body { background: #fff; }
            .card-lift { box-shadow: none; }
        }
    </style>
</head>
<body class="font-sans antialiased">

    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR --}}
        <aside class="lg:fixed lg:inset-y-0 lg:left-0 lg:w-80 bg-navy text-white lg:overflow-y-auto">
            <div class="p-7 lg:p-8">

                <div class="flex lg:flex-col items-center lg:items-start gap-5 lg:gap-0">
                    <img
                        src="{{ $profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) }}"
                        alt="{{ $name }}"
                        class="w-20 h-20 lg:w-28 lg:h-28 rounded-2xl object-cover ring-2 ring-white/15"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($name) }}'">

                    <div class="lg:mt-6">
                        <h1 class="font-serif text-2xl lg:text-3xl leading-tight">{{ $name }}</h1>
                        <p class="text-sm text-blue-200/80 mt-1">{{ $job_title }}</p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-white/10 space-y-3 text-sm">
                    @if(!empty($email))
                        <a href="mailto:{{ $email }}" class="sidebar-link flex items-start gap-3 text-white/75">
                            <span class="text-blue-300 w-5 shrink-0">✉</span>
                            <span class="break-all">{{ $email }}</span>
                        </a>
                    @endif
                    @if(!empty($phone))
                        <div class="flex items-start gap-3 text-white/75">
                            <span class="text-blue-300 w-5 shrink-0">☎</span>
                            <span>{{ $phone }}</span>
                        </div>
                    @endif
                    @if(!empty($address))
                        <div class="flex items-start gap-3 text-white/75">
                            <span class="text-blue-300 w-5 shrink-0">⌖</span>
                            <span>{{ $address }}</span>
                        </div>
                    @endif
                    @if(!empty($website))
                        <a href="{{ $website }}" target="_blank" rel="noopener" class="sidebar-link flex items-start gap-3 text-white/75">
                            <span class="text-blue-300 w-5 shrink-0">↗</span>
                            <span class="break-all">{{ $website }}</span>
                        </a>
                    @endif
                </div>

                @if(!empty($skills))
                    <div class="mt-8 pt-6 border-t border-white/10">
                        <h2 class="text-[10px] uppercase tracking-[.22em] text-blue-300 font-bold mb-4">Keahlian</h2>
                        <div class="space-y-3.5">
                            @foreach($skills as $skill)
                                @php
                                    $level = strtolower(trim($skill['level'] ?? ''));
                                    $width = match ($level) {
                                        'pemula', 'beginner', 'basic' => 35,
                                        'menengah', 'intermediate' => 60,
                                        'mahir', 'advanced', 'upper intermediate' => 80,
                                        'ahli', 'expert', 'native' => 95,
                                        default => 70,
                                    };
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between gap-3 mb-1.5">
                                        <span class="text-xs text-white/85">{{ $skill['name'] }}</span>
                                        @if(!empty($skill['level']))
                                            <span class="text-[9px] uppercase tracking-wider text-white/40">{{ $skill['level'] }}</span>
                                        @endif
                                    </div>
                                    <div class="h-1.5 rounded-full bg-white/10 overflow-hidden">
                                        <div class="h-full rounded-full bg-gradient-to-r from-blue-400 to-blue-600" style="width: {{ $width }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($language))
                    <div class="mt-8 pt-6 border-t border-white/10">
                        <h2 class="text-[10px] uppercase tracking-[.22em] text-blue-300 font-bold mb-3">Bahasa</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($language as $lang)
                                <span class="px-2.5 py-1 rounded-md bg-white/10 text-[11px] text-white/80">{{ $lang }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </aside>

        {{-- MAIN --}}
        <main class="flex-1 lg:ml-80">
            <div class="max-w-4xl mx-auto px-6 md:px-10 py-10 md:py-16">

                {{-- HEADER --}}
                <header class="mb-12">
                    <p class="text-[11px] uppercase tracking-[.28em] text-corporate font-bold mb-3">Curriculum Vitae</p>
                    <h2 class="font-serif text-3xl md:text-5xl leading-tight text-navy mb-4">
                        {{ $job_title }}
                    </h2>
                    @if(!empty($about))
                        <p class="text-base md:text-lg leading-relaxed text-slate-600 max-w-3xl">
                            {!! nl2br(e($about)) !!}
                        </p>
                    @endif
                </header>

                {{-- EXPERIENCE --}}
                @if(!empty($experience))
                    <section id="experience" class="mb-14 scroll-mt-10">
                        <div class="flex items-center gap-3 mb-7">
                            <h3 class="font-serif text-2xl text-navy">Pengalaman Kerja</h3>
                            <span class="flex-1 h-px bg-slate-200"></span>
                        </div>

                        <div class="timeline pl-9 space-y-8">
                            @foreach($experience as $exp)
                                <article class="relative">
                                    <span class="timeline-dot"></span>
                                    <div class="bg-white rounded-xl border border-slate-200 p-6 card-lift">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-3">
                                            <div>
                                                <h4 class="font-bold text-lg text-navy leading-snug">{{ $exp['position'] }}</h4>
                                                <p class="text-sm font-semibold text-corporate">
                                                    {{ $exp['company'] }}
                                                    @if(!empty($exp['location']))
                                                        <span class="text-slate-400 font-normal">· {{ $exp['location'] }}</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <span class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-slate-500 bg-mist border border-slate-200 rounded-md px-2.5 py-1">
                                                {{ $exp['start_date'] }} — {{ $exp['end_date'] ?? 'Sekarang' }}
                                            </span>
                                        </div>
                                        @if(!empty($exp['description']))
                                            <p class="text-sm leading-relaxed text-slate-600">
                                                {!! nl2br(e($exp['description'])) !!}
                                            </p>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- PROJECTS --}}
                @if(!empty($projects))
                    <section id="projects" class="mb-14 scroll-mt-10">
                        <div class="flex items-center gap-3 mb-7">
                            <h3 class="font-serif text-2xl text-navy">Proyek</h3>
                            <span class="flex-1 h-px bg-slate-200"></span>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            @foreach($projects as $project)
                                <article class="bg-white rounded-xl border border-slate-200 p-5 card-lift flex flex-col">
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <h4 class="font-bold text-navy leading-snug">{{ $project['name'] }}</h4>
                                        @if(!empty($project['url']))
                                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener"
                                               class="text-corporate text-xs font-semibold whitespace-nowrap hover:underline">
                                                Lihat ↗
                                            </a>
                                        @endif
                                    </div>
                                    @if(!empty($project['description']))
                                        <p class="text-sm leading-relaxed text-slate-600">{{ $project['description'] }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- EDUCATION --}}
                @if(!empty($education))
                    <section id="education" class="mb-14 scroll-mt-10">
                        <div class="flex items-center gap-3 mb-7">
                            <h3 class="font-serif text-2xl text-navy">Pendidikan</h3>
                            <span class="flex-1 h-px bg-slate-200"></span>
                        </div>

                        <div class="space-y-4">
                            @foreach($education as $edu)
                                <article class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div>
                                        <h4 class="font-bold text-navy">{{ $edu['degree'] }}</h4>
                                        <p class="text-sm text-slate-600">
                                            {{ $edu['institution'] }}
                                            @if(!empty($edu['field']))
                                                <span class="text-slate-400">· {{ $edu['field'] }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <span class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                        {{ $edu['start_year'] }} — {{ $edu['end_year'] ?? 'Sekarang' }}
                                    </span>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- CERTIFICATIONS --}}
                @if(!empty($certification))
                    <section class="mb-14">
                        <div class="flex items-center gap-3 mb-7">
                            <h3 class="font-serif text-2xl text-navy">Sertifikasi</h3>
                            <span class="flex-1 h-px bg-slate-200"></span>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach($certification as $cert)
                                <div class="bg-white rounded-lg border border-slate-200 px-4 py-3 flex items-start gap-3">
                                    <span class="text-corporate text-sm mt-0.5">✓</span>
                                    <span class="text-sm text-slate-700">{{ $cert }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <footer class="pt-8 border-t border-slate-200 text-xs text-slate-400 flex flex-col sm:flex-row justify-between gap-2">
                    <span>{{ $name }} · {{ $job_title }}</span>
                    <span>Portofolio {{ date('Y') }}</span>
                </footer>

            </div>
        </main>
    </div>

</body>
</html>
