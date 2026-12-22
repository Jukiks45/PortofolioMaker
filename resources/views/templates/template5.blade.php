<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} — {{ $job_title }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Archivo Black', 'sans-serif'],
                        sans: ['Space Grotesk', 'sans-serif'],
                    },
                    colors: {
                        ink: '#0A0A0A',
                        acid: '#FFE600',
                        electric: '#2563EB',
                        hot: '#FF5CA8',
                        paper: '#FFFDF5',
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #FFFDF5; color: #0A0A0A; }

        .brutal {
            border: 4px solid #0A0A0A;
            box-shadow: 8px 8px 0 0 #0A0A0A;
        }
        .brutal-sm {
            border: 3px solid #0A0A0A;
            box-shadow: 5px 5px 0 0 #0A0A0A;
        }
        .brutal-flat { border: 3px solid #0A0A0A; }
        .brutal-hover { transition: transform .15s ease, box-shadow .15s ease; }
        .brutal-hover:hover {
            transform: translate(-3px, -3px);
            box-shadow: 11px 11px 0 0 #0A0A0A;
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee 24s linear infinite;
        }
        .marquee-track:hover { animation-play-state: paused; }
        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        .sticker {
            display: inline-block;
            background: #FF5CA8;
            border: 3px solid #0A0A0A;
            box-shadow: 4px 4px 0 0 #0A0A0A;
            transform: rotate(-7deg);
        }
        .highlight {
            background: #FFE600;
            box-decoration-break: clone;
            -webkit-box-decoration-break: clone;
            padding: 0 .15em;
        }
        @media print {
            .marquee-track, .sticker, header nav { display: none !important; }
            body { background: #fff; }
            .brutal, .brutal-sm { box-shadow: none; }
        }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

    {{-- MARQUEE --}}
    <div class="bg-ink text-acid overflow-hidden border-b-4 border-ink">
        <div class="marquee-track py-2.5 text-xs md:text-sm font-bold uppercase tracking-[.2em]">
            <span class="flex shrink-0 items-center gap-6 px-6">
                <span>{{ $name }}</span><span>✦</span>
                <span>{{ $job_title }}</span><span>✦</span>
                <span>Open to work</span><span>✦</span>
                <span>{{ $name }}</span><span>✦</span>
                <span>{{ $job_title }}</span><span>✦</span>
                <span>Open to work</span><span>✦</span>
            </span>
            <span class="flex shrink-0 items-center gap-6 px-6" aria-hidden="true">
                <span>{{ $name }}</span><span>✦</span>
                <span>{{ $job_title }}</span><span>✦</span>
                <span>Open to work</span><span>✦</span>
                <span>{{ $name }}</span><span>✦</span>
                <span>{{ $job_title }}</span><span>✦</span>
                <span>Open to work</span><span>✦</span>
            </span>
        </div>
    </div>

    {{-- NAV --}}
    <header class="sticky top-0 z-50 bg-paper/95 backdrop-blur border-b-4 border-ink">
        <nav class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between gap-4">
            <a href="#top" class="bg-acid brutal-flat px-3 py-1.5 font-display text-sm uppercase tracking-tight">
                {{ $name }}
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-semibold uppercase tracking-wide">
                <a href="#about" class="hover:text-electric transition">Tentang</a>
                <a href="#work" class="hover:text-electric transition">Kerja</a>
                <a href="#projects" class="hover:text-electric transition">Proyek</a>
                <a href="#education" class="hover:text-electric transition">Edu</a>
            </div>
            @if(!empty($email))
                <a href="mailto:{{ $email }}" class="bg-electric text-white brutal-sm px-4 py-2 text-xs font-bold uppercase tracking-widest brutal-hover">
                    Ayo Ngobrol
                </a>
            @endif
        </nav>
    </header>

    <main id="top" class="max-w-6xl mx-auto px-5">

        {{-- HERO --}}
        <section class="py-14 md:py-20 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7">
                <div class="inline-block bg-hot brutal-flat px-3 py-1 text-[11px] font-bold uppercase tracking-[.2em] mb-6 sticker">
                    Portofolio 2026
                </div>
                <h1 class="font-display uppercase text-5xl sm:text-6xl md:text-7xl leading-[.92] tracking-tight mb-5">
                    {{ $name }}
                </h1>
                <p class="text-xl md:text-2xl font-medium mb-6">
                    <span class="highlight">{{ $job_title }}</span>
                </p>

                @if(!empty($about))
                    <p class="text-base md:text-lg leading-relaxed text-ink/70 max-w-2xl mb-8">
                        {{ $about }}
                    </p>
                @endif

                <div class="flex flex-wrap gap-3">
                    @if(!empty($email))
                        <a href="mailto:{{ $email }}" class="bg-ink text-acid brutal-sm px-6 py-3 text-sm font-bold uppercase tracking-widest brutal-hover">
                            Kirim Email
                        </a>
                    @endif
                    @if(!empty($website))
                        <a href="{{ $website }}" target="_blank" rel="noopener" class="bg-white brutal-sm px-6 py-3 text-sm font-bold uppercase tracking-widest brutal-hover">
                            Lihat Website
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="absolute -top-4 -right-3 z-10 bg-acid brutal-flat px-3 py-1.5 text-[11px] font-bold uppercase tracking-widest rotate-6">
                    ★ Siap Direkrut
                </div>
                <div class="brutal bg-hot p-3 rotate-1">
                    <img
                        src="{{ $profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) }}"
                        alt="{{ $name }}"
                        class="w-full aspect-[4/5] object-cover border-4 border-ink bg-white"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($name) }}'">
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3 text-xs font-bold uppercase tracking-widest">
                    @if(!empty($address))
                        <div class="brutal-flat bg-white px-3 py-2">📍 {{ $address }}</div>
                    @endif
                    @if(!empty($phone))
                        <div class="brutal-flat bg-white px-3 py-2">📞 {{ $phone }}</div>
                    @endif
                </div>
            </div>
        </section>

        {{-- ABOUT --}}
        @if(!empty($about))
            <section id="about" class="py-12 md:py-16 scroll-mt-24">
                <div class="brutal bg-white p-7 md:p-10">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="bg-acid brutal-flat px-3 py-1 font-display text-sm uppercase">01</span>
                        <h2 class="font-display uppercase text-2xl md:text-3xl">Tentang Saya</h2>
                    </div>
                    <p class="text-lg leading-relaxed text-ink/75 max-w-3xl">
                        {!! nl2br(e($about)) !!}
                    </p>
                </div>
            </section>
        @endif

        {{-- SKILLS --}}
        @if(!empty($skills))
            <section id="skills" class="py-12 md:py-16 scroll-mt-24">
                <div class="flex items-center gap-3 mb-6">
                    <span class="bg-hot brutal-flat px-3 py-1 font-display text-sm uppercase">02</span>
                    <h2 class="font-display uppercase text-2xl md:text-3xl">Keahlian</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($skills as $skill)
                        <div class="brutal-sm bg-white p-4 brutal-hover">
                            <p class="font-bold text-base leading-tight mb-2">{{ $skill['name'] }}</p>
                            @if(!empty($skill['level']))
                                <span class="inline-block bg-acid border-2 border-ink px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest">
                                    {{ $skill['level'] }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- EXPERIENCE --}}
        @if(!empty($experience))
            <section id="work" class="py-12 md:py-16 scroll-mt-24">
                <div class="flex items-center gap-3 mb-6">
                    <span class="bg-electric brutal-flat px-3 py-1 font-display text-sm uppercase text-white">03</span>
                    <h2 class="font-display uppercase text-2xl md:text-3xl">Pengalaman</h2>
                </div>
                <div class="space-y-5">
                    @foreach($experience as $exp)
                        <article class="brutal-sm bg-white p-6 md:p-7">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3 mb-3">
                                <div>
                                    <h3 class="font-display uppercase text-xl leading-tight">{{ $exp['position'] }}</h3>
                                    <p class="font-bold text-electric mt-1">
                                        {{ $exp['company'] }}
                                        @if(!empty($exp['location']))
                                            <span class="text-ink/50">/ {{ $exp['location'] }}</span>
                                        @endif
                                    </p>
                                </div>
                                <span class="shrink-0 bg-ink text-acid px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest">
                                    {{ $exp['start_date'] }} — {{ $exp['end_date'] ?? 'Sekarang' }}
                                </span>
                            </div>
                            @if(!empty($exp['description']))
                                <p class="text-sm md:text-base leading-relaxed text-ink/70">
                                    {!! nl2br(e($exp['description'])) !!}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- PROJECTS --}}
        @if(!empty($projects))
            <section id="projects" class="py-12 md:py-16 scroll-mt-24">
                <div class="flex items-center gap-3 mb-6">
                    <span class="bg-acid brutal-flat px-3 py-1 font-display text-sm uppercase">04</span>
                    <h2 class="font-display uppercase text-2xl md:text-3xl">Proyek Pilihan</h2>
                </div>
                <div class="grid md:grid-cols-2 gap-5">
                    @foreach($projects as $project)
                        <article class="brutal bg-white p-6 flex flex-col brutal-hover">
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <span class="font-display text-3xl text-electric/30 leading-none">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                @if(!empty($project['url']))
                                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener"
                                       class="bg-hot border-2 border-ink px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest">
                                        Buka ↗
                                    </a>
                                @endif
                            </div>
                            <h3 class="font-display uppercase text-xl leading-tight mb-2">{{ $project['name'] }}</h3>
                            @if(!empty($project['description']))
                                <p class="text-sm leading-relaxed text-ink/65">{{ $project['description'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- EDUCATION + CERTS --}}
        <section id="education" class="py-12 md:py-16 scroll-mt-24 grid md:grid-cols-2 gap-6">
            @if(!empty($education))
                <div>
                    <div class="flex items-center gap-3 mb-5">
                        <span class="bg-hot brutal-flat px-3 py-1 font-display text-sm uppercase">05</span>
                        <h2 class="font-display uppercase text-2xl">Pendidikan</h2>
                    </div>
                    <div class="space-y-4">
                        @foreach($education as $edu)
                            <article class="brutal-sm bg-white p-5">
                                <h3 class="font-bold leading-tight">{{ $edu['degree'] }}</h3>
                                <p class="text-sm text-electric font-semibold mt-1">{{ $edu['institution'] }}</p>
                                @if(!empty($edu['field']))
                                    <p class="text-xs text-ink/50 mt-1">{{ $edu['field'] }}</p>
                                @endif
                                <span class="inline-block mt-3 bg-acid border-2 border-ink px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest">
                                    {{ $edu['start_year'] }} — {{ $edu['end_year'] ?? 'Sekarang' }}
                                </span>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <div class="flex items-center gap-3 mb-5">
                    <span class="bg-electric brutal-flat px-3 py-1 font-display text-sm uppercase text-white">06</span>
                    <h2 class="font-display uppercase text-2xl">Lainnya</h2>
                </div>

                @if(!empty($language))
                    <div class="brutal-sm bg-white p-5 mb-4">
                        <h3 class="font-display uppercase text-sm mb-3">Bahasa</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($language as $lang)
                                <span class="brutal-flat bg-paper px-3 py-1 text-xs font-bold uppercase tracking-wide">{{ $lang }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($certification))
                    <div class="brutal-sm bg-white p-5">
                        <h3 class="font-display uppercase text-sm mb-3">Sertifikasi</h3>
                        <ul class="space-y-2">
                            @foreach($certification as $cert)
                                <li class="text-sm flex items-start gap-2">
                                    <span class="text-hot font-black">★</span>
                                    <span>{{ $cert }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

    </main>

    <footer class="bg-ink text-paper border-t-4 border-ink mt-10">
        <div class="max-w-6xl mx-auto px-5 py-12">
            <p class="font-display uppercase text-3xl md:text-5xl text-acid leading-none mb-6">
                {{ $name }}
            </p>
            <div class="flex flex-wrap gap-x-8 gap-y-3 text-sm text-paper/70">
                @if(!empty($email))
                    <a href="mailto:{{ $email }}" class="hover:text-acid transition">{{ $email }}</a>
                @endif
                @if(!empty($phone))
                    <span>{{ $phone }}</span>
                @endif
                @if(!empty($website))
                    <a href="{{ $website }}" target="_blank" rel="noopener" class="hover:text-acid transition">{{ $website }}</a>
                @endif
            </div>
            <p class="mt-8 text-[10px] uppercase tracking-[.2em] text-paper/40">
                {{ $job_title }} · Portofolio {{ date('Y') }}
            </p>
        </div>
    </footer>

</body>
</html>
