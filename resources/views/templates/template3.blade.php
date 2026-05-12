<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} | Portfolio</title>

    <!-- Scripts & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Bricolage+Grotesque:wght@300;500;800&display=swap" rel="stylesheet">

    <script>
        // Logic Tema: Cek localStorage atau default ke DARK
        if (localStorage.getItem('color-theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }

        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        sans: ['Bricolage Grotesque', 'sans-serif'],
                    },
                    colors: {
                        neon: '#CCFF00',
                        dark_bg: '#050505',
                        light_bg: '#FDFDFD',
                    }
                }
            }
        }
    </script>

    <style>
        /* Base Smooth Transition */
        body {
            @apply bg-light_bg text-slate-900 dark:bg-dark_bg dark:text-white transition-colors duration-700;
        }

        /* Animated Aura Background */
        .aura {
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(204, 255, 0, 0.12) 0%, transparent 70%);
            border-radius: 50%; filter: blur(80px); z-index: -1;
            animation: move 20s infinite alternate;
        }
        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(50%, 50%); }
        }

        .kinetic-text { font-weight: 800; text-transform: uppercase; line-height: 0.8; letter-spacing: -0.05em; }

        .text-stroke {
            -webkit-text-stroke: 1px #000;
            @apply dark:[-webkit-text-stroke:1px_#fff];
        }

        .glass-nav {
            @apply bg-white/10 dark:bg-white/5 backdrop-blur-xl border border-black/5 dark:border-white/5;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="antialiased font-sans no-scrollbar">

    <!-- Background Aura -->
    <div class="aura"></div>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 px-6 py-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <!-- Logo Inisial -->
            <div class="font-display font-extrabold text-2xl tracking-tighter uppercase">
                {{ strtoupper(substr($name, 0, 1)) }}<span class="text-neon">*</span>
            </div>

            <div class="flex items-center gap-4">
                <!-- Menu Links -->
                <div class="hidden md:flex glass-nav rounded-full px-8 py-3 gap-8 text-[10px] font-bold uppercase tracking-[0.2em]">
                    <a href="#about" class="hover:text-neon transition">About</a>
                    <a href="#work" class="hover:text-neon transition">Work</a>
                    <a href="#projects" class="hover:text-neon transition">Projects</a>
                </div>

                <!-- Dark/Light Toggle -->
                <button id="theme-toggle" class="p-3 rounded-full bg-black/5 dark:bg-white/10 border border-black/10 dark:border-white/10 hover:border-neon transition-all">
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-neon" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-slate-900" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </button>
            </div>
        </div>
    </nav>

    <main class="pt-40">

        <!-- Hero & Profile Photo Section -->
        <section id="about" class="px-6 mb-40">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-3 order-2 lg:order-1">
                        <!-- PP Terpasang Wajib -->
                        <div class="relative group inline-block">
                            <div class="absolute -inset-2 bg-neon rounded-2xl opacity-10 group-hover:opacity-100 transition duration-500 blur-xl"></div>
                            <img src="{{ $profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=CCFF00&color=000' }}"
                                 alt="{{ $name }}"
                                 class="relative w-full aspect-[4/5] lg:w-64 rounded-xl object-cover grayscale hover:grayscale-0 transition-all duration-500 shadow-2xl">
                        </div>
                    </div>
                    <div class="lg:col-span-9 order-1 lg:order-2">
                        <h2 class="text-neon font-display font-bold uppercase text-sm tracking-[0.4em] mb-6">
                            {{ $job_title }}
                        </h2>
                        <h1 class="kinetic-text text-[13vw] lg:text-[10vw] mb-8">
                            {{ explode(' ', $name)[0] }}<br>
                            <span class="text-transparent text-stroke italic">{{ explode(' ', $name)[1] ?? '' }}</span>
                        </h1>
                        <p class="text-slate-500 dark:text-slate-400 text-xl max-w-2xl font-light italic leading-relaxed">
                            "{{ $about }}"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Marquee Strip -->
        <section class="border-y border-black/5 dark:border-white/10 py-12 mb-40 bg-black/[0.02] dark:bg-white/[0.02]">
            <div class="flex flex-wrap justify-around gap-10 px-6">
                @if(!empty($skills))
                    @foreach($skills as $skill)
                        <div class="text-center group">
                            <div class="font-display text-3xl font-extrabold group-hover:text-neon transition uppercase">{{ $skill['name'] }}</div>
                            <div class="text-[9px] font-black uppercase text-neon tracking-[0.3em] mt-2">{{ $skill['level'] }}</div>
                        </div>
                    @endforeach
                @endif
            </div>
        </section>

        <!-- Work, Education & Certs -->
        <section id="work" class="max-w-7xl mx-auto px-6 mb-40">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
                <!-- Career History -->
                <div class="lg:col-span-8">
                    <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-30 mb-12 italic">Professional Experience</h3>
                    <div class="space-y-0">
                        @if(!empty($experience))
                            @foreach($experience as $exp)
                                <div class="border-b border-black/5 dark:border-white/10 py-10 group relative transition-all">
                                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center relative z-10">
                                        <div>
                                            <h4 class="text-3xl font-bold uppercase group-hover:text-neon transition">{{ $exp['position'] }}</h4>
                                            <p class="opacity-50 font-medium mt-1">{{ $exp['company'] }} — {{ $exp['location'] ?? '' }}</p>
                                        </div>
                                        <div class="md:text-right mt-4 md:mt-0 font-mono text-xs text-neon font-bold">
                                            {{ $exp['start_date'] }} — {{ $exp['end_date'] ?? 'Now' }}
                                        </div>
                                    </div>
                                    <p class="mt-6 text-sm opacity-40 group-hover:opacity-100 transition max-w-xl">
                                        {{ $exp['description'] }}
                                    </p>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Education, Certs & Languages -->
                <div class="lg:col-span-4 space-y-20">
                    <div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-30 mb-8">Education</h3>
                        @if(!empty($education))
                            @foreach($education as $edu)
                                <div class="mb-6">
                                    <p class="font-bold uppercase text-lg">{{ $edu['degree'] }}</p>
                                    <p class="text-neon text-xs font-black">{{ $edu['institution'] }}</p>
                                    <p class="text-[10px] opacity-40 mt-1 uppercase tracking-widest">{{ $edu['start_year'] }} - {{ $edu['end_year'] ?? 'Present' }}</p>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-30 mb-8">Certifications</h3>
                        <div class="flex flex-wrap gap-2">
                            @if(!empty($certification))
                                @foreach($certification as $cert)
                                    <span class="px-3 py-1.5 bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 rounded text-[9px] font-bold uppercase tracking-tighter">
                                        {{ $cert }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-30 mb-8">Language Proficiency</h3>
                        <div class="flex flex-wrap gap-2">
                            @if(!empty($language))
                                @foreach($language as $lang)
                                    <span class="px-3 py-1 bg-neon text-black text-[9px] font-black uppercase rounded">{{ $lang }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Grid -->
        <section id="projects" class="max-w-7xl mx-auto px-6 mb-40">
            <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-30 mb-16 text-center italic">Selected Visual Projects</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                @if(!empty($projects))
                    @foreach($projects as $project)
                        <div class="group bg-black/[0.03] dark:bg-white/[0.02] border border-black/5 dark:border-white/10 rounded-[2.5rem] overflow-hidden p-3 transition-all duration-500 hover:border-neon">
                            <div class="aspect-video bg-zinc-200 dark:bg-zinc-900 rounded-[2rem] flex items-center justify-center relative overflow-hidden">
                                <span class="text-9xl font-display font-black opacity-10 group-hover:scale-125 transition-transform duration-1000 uppercase">{{ substr($project['name'], 0, 1) }}</span>
                                <!-- Hover Overlay -->
                                <div class="absolute inset-0 bg-neon opacity-0 group-hover:opacity-95 transition-all duration-500 flex items-center justify-center p-12">
                                    <p class="text-black font-bold text-center text-sm leading-tight italic">{{ $project['description'] }}</p>
                                </div>
                            </div>
                            <div class="p-6 flex justify-between items-center">
                                <h5 class="text-xl font-bold uppercase tracking-tight">{{ $project['name'] }}</h5>
                                @if(!empty($project['url']))
                                    <a href="{{ $project['url'] }}" target="_blank" class="w-12 h-12 rounded-full border border-black/10 dark:border-white/20 flex items-center justify-center hover:bg-neon hover:text-black transition-all group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:-rotate-45 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </section>

        <!-- Footer Footer -->
        <footer class="px-6 pb-20 mt-40">
            <div class="max-w-7xl mx-auto border-t border-black/5 dark:border-white/10 pt-20 flex flex-col lg:flex-row justify-between items-end gap-10">
                <div>
                    <h2 class="font-display text-[10vw] font-extrabold tracking-tighter leading-none mb-6">READY TO<br><span class="text-neon italic">COLLAB?</span></h2>
                    <div class="flex gap-4">
                        <span class="text-[10px] font-bold uppercase bg-black dark:bg-white text-white dark:text-black px-4 py-1">{{ $address }}</span>
                    </div>
                </div>
                <div class="lg:text-right space-y-4">
                    <p class="text-xl font-bold font-mono">{{ $phone }}</p>
                    <a href="mailto:{{ $email }}" class="text-3xl text-neon font-bold block hover:scale-105 transition-transform origin-right">{{ $email }}</a>
                    <a href="{{ $website }}" target="_blank" class="text-xs opacity-50 block hover:text-neon transition">{{ $website }}</a>
                    <p class="text-[10px] font-black uppercase opacity-20 tracking-[1em] pt-10">{{ $name }} © 2026</p>
                </div>
            </div>
        </footer>

    </main>

    <!-- Theme Toggle Implementation Script -->
    <script>
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        const themeToggleBtn = document.getElementById('theme-toggle');

        // Initial Icon Set
        if (document.documentElement.classList.contains('dark')) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            // Toggle Icons Visuals
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // Toggle State
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });
    </script>

</body>
</html>
