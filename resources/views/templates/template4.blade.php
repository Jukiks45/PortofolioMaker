<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} — {{ $job_title }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Fraunces', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        paper: '#FAF8F5',
                        ink: '#141414',
                        accent: '#B45309',
                        muted: '#6B7280',
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #FAF8F5; color: #141414; }
        .rule { border-top: 1px solid rgba(20, 20, 20, .12); }
        .dropcap::first-letter {
            float: left;
            font-family: 'Fraunces', serif;
            font-size: 3.6rem;
            line-height: .78;
            padding-right: .55rem;
            padding-top: .25rem;
            color: #B45309;
        }
        .link-underline {
            background-image: linear-gradient(currentColor, currentColor);
            background-size: 0% 1px;
            background-repeat: no-repeat;
            background-position: 0 100%;
            transition: background-size .3s ease;
        }
        .link-underline:hover { background-size: 100% 1px; }
        .row-hover { transition: background .25s ease, padding-left .25s ease; }
        .row-hover:hover { background: rgba(180, 83, 9, .05); padding-left: 1rem; }
        @media print {
            nav, footer { display: none !important; }
            body { background: #fff; }
        }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

    {{-- NAV --}}
    <nav class="sticky top-0 z-50 bg-paper/90 backdrop-blur border-b border-ink/10">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#top" class="font-serif text-xl font-semibold tracking-tight">
                {{ $name ?? 'Portfolio' }}
            </a>
            <div class="hidden md:flex items-center gap-7 text-sm text-muted">
                <a href="#about" class="hover:text-ink transition">Tentang</a>
                <a href="#experience" class="hover:text-ink transition">Pengalaman</a>
                <a href="#projects" class="hover:text-ink transition">Proyek</a>
                <a href="#education" class="hover:text-ink transition">Pendidikan</a>
            </div>
            @if(!empty($email))
                <a href="mailto:{{ $email }}" class="text-sm font-medium text-accent link-underline">
                    Hubungi
                </a>
            @endif
        </div>
    </nav>

    <main id="top" class="max-w-5xl mx-auto px-6">

        {{-- HERO --}}
        <section class="py-16 md:py-24 grid md:grid-cols-12 gap-10 items-end">
            <div class="md:col-span-7">
                <p class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold mb-5">
                    Portofolio Profesional
                </p>
                <h1 class="font-serif text-5xl md:text-7xl leading-[.95] tracking-tight mb-6">
                    {{ $name }}
                </h1>
                <p class="text-lg md:text-xl text-muted font-light max-w-xl mb-8">
                    {{ $job_title }}
                </p>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-muted">
                    @if(!empty($address))
                        <span>{{ $address }}</span>
                    @endif
                    @if(!empty($email))
                        <a href="mailto:{{ $email }}" class="link-underline hover:text-ink">{{ $email }}</a>
                    @endif
                    @if(!empty($phone))
                        <span>{{ $phone }}</span>
                    @endif
                </div>
            </div>

            <div class="md:col-span-5">
                <figure class="relative">
                    <div class="absolute -inset-3 border border-ink/10 rounded-[2rem] rotate-2"></div>
                    <img
                        src="{{ $profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) }}"
                        alt="{{ $name }}"
                        class="relative w-full aspect-[4/5] object-cover rounded-[2rem] grayscale-[15%]"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($name) }}'">
                    <figcaption class="mt-4 text-[11px] uppercase tracking-[.2em] text-muted">
                        {{ $job_title }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- ABOUT --}}
        @if(!empty($about))
            <section id="about" class="py-14 md:py-20 rule scroll-mt-20">
                <div class="grid md:grid-cols-12 gap-10">
                    <div class="md:col-span-3">
                        <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold">Tentang</h2>
                    </div>
                    <div class="md:col-span-9">
                        <p class="dropcap text-lg md:text-xl leading-relaxed text-ink/80 font-light">
                            {!! nl2br(e($about)) !!}
                        </p>
                    </div>
                </div>
            </section>
        @endif

        {{-- SKILLS --}}
        @if(!empty($skills))
            <section id="skills" class="py-14 md:py-20 rule scroll-mt-20">
                <div class="grid md:grid-cols-12 gap-10">
                    <div class="md:col-span-3">
                        <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold">Keahlian</h2>
                    </div>
                    <div class="md:col-span-9 flex flex-wrap gap-3">
                        @foreach($skills as $skill)
                            <span class="inline-flex items-center gap-2 border border-ink/15 rounded-full px-4 py-2 text-sm">
                                {{ $skill['name'] }}
                                @if(!empty($skill['level']))
                                    <span class="text-[10px] uppercase tracking-wider text-accent">{{ $skill['level'] }}</span>
                                @endif
                            </span>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- EXPERIENCE --}}
        @if(!empty($experience))
            <section id="experience" class="py-14 md:py-20 rule scroll-mt-20">
                <div class="grid md:grid-cols-12 gap-10">
                    <div class="md:col-span-3">
                        <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold">Pengalaman</h2>
                    </div>
                    <div class="md:col-span-9 space-y-2">
                        @foreach($experience as $exp)
                            <article class="row-hover py-5 rule first:border-t-0">
                                <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-2">
                                    <div>
                                        <h3 class="font-serif text-xl font-semibold">{{ $exp['position'] }}</h3>
                                        <p class="text-sm text-accent">
                                            {{ $exp['company'] }}
                                            @if(!empty($exp['location']))
                                                <span class="text-muted">· {{ $exp['location'] }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <span class="text-xs uppercase tracking-widest text-muted whitespace-nowrap">
                                        {{ $exp['start_date'] }} — {{ $exp['end_date'] ?? 'Sekarang' }}
                                    </span>
                                </div>
                                @if(!empty($exp['description']))
                                    <p class="mt-3 text-sm leading-relaxed text-muted max-w-2xl">
                                        {!! nl2br(e($exp['description'])) !!}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- PROJECTS --}}
        @if(!empty($projects))
            <section id="projects" class="py-14 md:py-20 rule scroll-mt-20">
                <div class="grid md:grid-cols-12 gap-10">
                    <div class="md:col-span-3">
                        <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold">Proyek</h2>
                    </div>
                    <div class="md:col-span-9">
                        @foreach($projects as $project)
                            <article class="row-hover py-6 rule first:border-t-0 grid grid-cols-[auto_1fr] gap-5">
                                <span class="font-serif text-2xl text-accent/60 leading-none pt-1">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div>
                                    <h3 class="font-serif text-xl font-semibold mb-1">
                                        @if(!empty($project['url']))
                                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="link-underline hover:text-accent">
                                                {{ $project['name'] }}
                                            </a>
                                        @else
                                            {{ $project['name'] }}
                                        @endif
                                    </h3>
                                    @if(!empty($project['description']))
                                        <p class="text-sm leading-relaxed text-muted max-w-2xl">
                                            {{ $project['description'] }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- EDUCATION --}}
        @if(!empty($education))
            <section id="education" class="py-14 md:py-20 rule scroll-mt-20">
                <div class="grid md:grid-cols-12 gap-10">
                    <div class="md:col-span-3">
                        <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold">Pendidikan</h2>
                    </div>
                    <div class="md:col-span-9">
                        @foreach($education as $edu)
                            <article class="py-5 rule first:border-t-0 flex flex-col md:flex-row md:items-baseline md:justify-between gap-2">
                                <div>
                                    <h3 class="font-semibold">{{ $edu['degree'] }}</h3>
                                    <p class="text-sm text-muted">
                                        {{ $edu['institution'] }}
                                        @if(!empty($edu['field']))
                                            · {{ $edu['field'] }}
                                        @endif
                                    </p>
                                </div>
                                <span class="text-xs uppercase tracking-widest text-muted whitespace-nowrap">
                                    {{ $edu['start_year'] }} — {{ $edu['end_year'] ?? 'Sekarang' }}
                                </span>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- LANGUAGES & CERTIFICATIONS --}}
        @if(!empty($language) || !empty($certification))
            <section class="py-14 md:py-20 rule">
                <div class="grid md:grid-cols-2 gap-10">
                    @if(!empty($language))
                        <div>
                            <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold mb-4">Bahasa</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($language as $lang)
                                    <span class="border border-ink/15 rounded-full px-4 py-1.5 text-sm">{{ $lang }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if(!empty($certification))
                        <div>
                            <h2 class="text-[11px] uppercase tracking-[.28em] text-accent font-semibold mb-4">Sertifikasi</h2>
                            <ul class="space-y-2">
                                @foreach($certification as $cert)
                                    <li class="text-sm text-muted flex items-start gap-2">
                                        <span class="text-accent mt-0.5">✦</span>
                                        <span>{{ $cert }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </section>
        @endif

    </main>

    <footer class="border-t border-ink/10 mt-10">
        <div class="max-w-5xl mx-auto px-6 py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <p class="font-serif text-2xl">{{ $name }}</p>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-muted">
                @if(!empty($website))
                    <a href="{{ $website }}" target="_blank" rel="noopener" class="link-underline hover:text-ink">{{ $website }}</a>
                @endif
                @if(!empty($email))
                    <a href="mailto:{{ $email }}" class="link-underline hover:text-ink">{{ $email }}</a>
                @endif
                @if(!empty($phone))
                    <span>{{ $phone }}</span>
                @endif
            </div>
        </div>
    </footer>

</body>
</html>
