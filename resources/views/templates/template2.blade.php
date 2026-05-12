<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Unbounded', 'sans-serif'],
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        accent: '#FF4D00', // Electric Orange
                        canvas: '#0E0E0E',
                        card: '#161616',
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #0E0E0E; color: #FFFFFF; }
        .bento-item {
            background: #161616;
            border: 1px solid #222;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }
        .bento-item:hover {
            border-color: #FF4D00;
            box-shadow: 0 0 30px rgba(255, 77, 0, 0.1);
        }
        .text-outline {
            -webkit-text-stroke: 1px rgba(255,255,255,0.2);
            color: transparent;
        }
        .marquee {
            display: flex;
            overflow: hidden;
            user-select: none;
            gap: 2rem;
        }
        .marquee-content {
            flex-shrink: 0;
            display: flex;
            justify-content: space-around;
            min-width: 100%;
            gap: 2rem;
            animation: scroll 20s linear infinite;
        }
        @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-100%); } }
    </style>
</head>
<body class="antialiased font-sans">

    <!-- Marquee Background -->
    <div class="fixed top-0 left-0 w-full opacity-[0.02] pointer-events-none z-0 py-10">
        <div class="marquee font-display text-[15rem] font-black uppercase italic tracking-tighter">
            <div class="marquee-content">
                <span>{{ $job_title }} • {{ $name }} •</span>
            </div>
            <div class="marquee-content">
                <span>{{ $job_title }} • {{ $name }} •</span>
            </div>
        </div>
    </div>

    <nav class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50">
        <div class="bg-black/80 backdrop-blur-xl border border-white/10 p-2 rounded-2xl flex items-center gap-2">
            <a href="#about" class="px-6 py-2 text-xs font-bold uppercase tracking-widest hover:text-accent transition">About</a>
            <a href="#experience" class="px-6 py-2 text-xs font-bold uppercase tracking-widest hover:text-accent transition">Career</a>
            <a href="#projects" class="px-6 py-2 bg-accent text-white rounded-xl text-xs font-black uppercase tracking-widest">Works</a>
        </div>
    </nav>

    <main class="relative z-10 max-w-7xl mx-auto px-6 py-20">

        <!-- BENTO GRID HERO -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4">

            <!-- Profile Card -->
            <div class="md:col-span-8 bento-item rounded-[2.5rem] p-10 flex flex-col justify-between overflow-hidden relative group">
                <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-100 transition-opacity">
                    <div class="w-16 h-16 border-2 border-accent rounded-full flex items-center justify-center animate-spin-slow">
                        <svg class="w-8 h-8 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div>
                    <p class="font-display text-accent font-bold uppercase tracking-widest mb-6">Available for Projects</p>
                    <h1 class="font-display text-5xl md:text-8xl font-black leading-none tracking-tighter uppercase mb-6">
                        {{ $name }}<br><span class="text-outline italic">Portfolio</span>
                    </h1>
                </div>
                <div class="flex items-center gap-6">
                    <img src="{{ $profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) }}" class="w-20 h-20 rounded-2xl grayscale object-cover">
                    <p class="text-xl text-slate-400 max-w-md italic tracking-tight">{{ $job_title }} based in {{ $address }}</p>
                </div>
            </div>

            <!-- Contact Box -->
            <div class="md:col-span-4 bento-item bg-accent rounded-[2.5rem] p-10 flex flex-col justify-between text-white">
                <div class="text-4xl font-display font-black leading-none uppercase italic">Let's Talk</div>
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest opacity-80 mb-2">Email Me</p>
                    <a href="mailto:{{ $email }}" class="text-xl font-bold break-all underline decoration-2 underline-offset-4">{{ $email }}</a>
                </div>
            </div>
        </div>

        <div id="about" class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4 scroll-mt-24">
            <!-- About Box -->
            <div class="md:col-span-5 bento-item rounded-[2.5rem] p-10">
                <h2 class="text-xs font-black uppercase tracking-[0.3em] text-accent mb-6">Profile</h2>
                <p class="text-2xl font-light leading-relaxed text-slate-200 italic">
                    "{{ $about }}"
                </p>
            </div>

            <!-- Skills Box -->
            <div class="md:col-span-7 bento-item rounded-[2.5rem] p-10">
                <h2 class="text-xs font-black uppercase tracking-[0.3em] text-accent mb-10">Stack & Expertise</h2>
                <div class="flex flex-wrap gap-3">
                    @if(!empty($skills))
                        @foreach($skills as $skill)
                            <div class="px-6 py-4 border border-white/5 rounded-2xl hover:bg-white/[0.02] transition">
                                <p class="text-lg font-bold">{{ $skill['name'] }}</p>
                                <p class="text-[9px] font-black uppercase text-accent tracking-widest mt-1">{{ $skill['level'] }}</p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- EXPERIENCE GRID -->
        <div id="experience" class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-32 scroll-mt-24">
            <div class="md:col-span-12 bento-item rounded-[2.5rem] p-10 overflow-hidden">
                <div class="flex justify-between items-center mb-12">
                    <h2 class="font-display text-3xl font-black uppercase italic">Career History</h2>
                    <div class="bg-white text-black px-4 py-1 text-[10px] font-black uppercase">Experience</div>
                </div>
                <div class="space-y-0">
                    @if(!empty($experience))
                        @foreach($experience as $exp)
                            <div class="py-8 border-t border-white/5 flex flex-col md:flex-row justify-between group cursor-default">
                                <div class="flex gap-8 items-start">
                                    <span class="font-display text-xl text-white/20 group-hover:text-accent transition">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <h3 class="text-3xl font-bold group-hover:translate-x-2 transition-transform duration-500">{{ $exp['position'] }}</h3>
                                        <p class="text-accent font-bold mt-1">{{ $exp['company'] }}</p>
                                    </div>
                                </div>
                                <div class="md:text-right mt-4 md:mt-0">
                                    <p class="font-mono text-sm opacity-40">{{ $exp['start_date'] }} — {{ $exp['end_date'] ?? 'PRESENT' }}</p>
                                    <p class="text-xs opacity-60 mt-1 uppercase tracking-widest">{{ $exp['location'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- PROJECTS SECTION (Full Width) -->
        <div id="projects" class="mb-32">
            <h2 class="font-display text-6xl md:text-9xl font-black uppercase mb-16 tracking-tighter">Featured<br><span class="text-accent italic">Projects</span></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @if(!empty($projects))
                    @foreach($projects as $project)
                        <div class="group">
                            <div class="bento-item rounded-[3rem] overflow-hidden mb-6 aspect-[4/3] relative">
                                <div class="absolute inset-0 bg-accent translate-y-full group-hover:translate-y-0 transition-transform duration-700 ease-in-out"></div>
                                <div class="absolute inset-0 p-12 flex flex-col justify-between z-10">
                                    <div class="flex justify-between items-start opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                        <span class="text-black text-6xl font-display font-black italic">{{ strtoupper(substr($project['name'], 0, 2)) }}</span>
                                        @if(!empty($project['url']))
                                            <a href="{{ $project['url'] }}" class="w-16 h-16 bg-black rounded-full flex items-center justify-center -rotate-45 hover:rotate-0 transition-all">
                                                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                    <h3 class="text-4xl font-display font-black uppercase leading-none text-white group-hover:text-black transition-colors">{{ $project['name'] }}</h3>
                                </div>
                            </div>
                            <p class="text-slate-500 max-w-sm px-4">{{ $project['description'] }}</p>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- FOOTER BENTO -->
        <footer class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bento-item rounded-[2rem] p-8 flex flex-col items-center justify-center">
                <p class="text-[10px] font-black text-accent uppercase tracking-widest mb-2">Education</p>
                @if(!empty($education))
                    @foreach($education as $edu)
                        <p class="text-sm font-bold">{{ $edu['degree'] }}</p>
                    @endforeach
                @endif
            </div>
            <div class="bento-item rounded-[2rem] p-8 flex flex-col items-center justify-center">
                <p class="text-[10px] font-black text-accent uppercase tracking-widest mb-2">Socials</p>
                <a href="{{ $website }}" class="text-sm font-bold hover:underline italic">{{ $website }}</a>
            </div>
            <div class="bento-item rounded-[2rem] p-8 flex flex-col items-center justify-center">
                <p class="text-[10px] font-black text-accent uppercase tracking-widest mb-2">Contact</p>
                <p class="text-sm font-bold">{{ $phone }}</p>
            </div>
        </footer>

    </main>

    <div class="py-10 text-center opacity-20 text-[10px] font-black uppercase tracking-[1em]">
        {{ $name }} © 2026 Digital Experience
    </div>

</body>
</html>
