<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->name ?? 'Resume' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-ink-black font-sans antialiased selection:bg-fresh-sky selection:text-white">

    <div class="fixed top-6 left-0 right-0 z-50 flex justify-center px-4">
        <nav class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-lg shadow-gray-200/50 rounded-full px-6 py-3 flex items-center gap-6 md:gap-8 transition-all duration-300 hover:shadow-xl">
            <a href="#" class="text-xl font-bold tracking-tighter text-ink-black hover:text-cerulean transition">
                <span class="text-fresh-sky">&lt;/&gt;</span>
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                <a href="#about" class="hover:text-cerulean transition">Profile</a>
                <a href="#skills" class="hover:text-cerulean transition">Stack</a>
                <a href="#projects" class="hover:text-cerulean transition">Works</a>
                <a href="#education" class="hover:text-cerulean transition">Education</a>
            </div>
            <div class="h-4 w-px bg-gray-300 hidden md:block"></div>
            <div class="flex items-center gap-3">
                <a href="{{ route('resume.pdf') }}" class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-cerulean hover:text-fresh-sky transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span class="hidden sm:inline">PDF</span>
                </a>
                <a href="{{ route('splash') }}" class="bg-ink-black text-white text-xs font-bold px-4 py-2 rounded-full hover:bg-cerulean transition shadow-md">
                    Exit
                </a>
            </div>
        </nav>
    </div>

    <section id="about" class="pt-40 pb-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="bg-white rounded-[2.5rem] p-8 md:p-16 shadow-sm border border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-to-br from-fresh-sky/10 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-center gap-12 md:gap-20">
                <div class="flex-1 text-center md:text-left">
                    <div class="inline-block px-4 py-1.5 rounded-full bg-blue-50 text-cerulean text-xs font-bold tracking-widest uppercase mb-6 border border-blue-100">
                        Available for hire
                    </div>
                    <h1 class="text-6xl md:text-7xl lg:text-8xl font-bold tracking-tighter text-ink-black mb-6 leading-[0.9]">
                        {{ implode(' ', array_slice(explode(' ', $profile->name), 0, 2)) }} <br>
                        
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-cerulean to-fresh-sky">
                            {{ implode(' ', array_slice(explode(' ', $profile->name), 2)) }}
                        </span>
                    </h1>
                    <p class="text-xl text-gray-500 max-w-2xl mx-auto md:mx-0 leading-relaxed font-light mb-10">
                        {{ $profile->about_me ?? 'Building digital experiences with clean code and modern design.' }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="mailto:{{ $profile->email }}" class="px-8 py-4 bg-ink-black text-white rounded-xl font-semibold shadow-xl shadow-ink-black/20 hover:-translate-y-1 hover:shadow-2xl transition duration-300 flex items-center justify-center gap-2">
                            <span>Let's Talk</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#projects" class="px-8 py-4 bg-white text-ink-black border border-gray-200 rounded-xl font-semibold hover:border-cerulean hover:text-cerulean transition duration-300 flex items-center justify-center">
                            View Work
                        </a>
                    </div>
                </div>

                <div class="relative shrink-0">
                    <div class="absolute -inset-1 bg-gradient-to-br from-fresh-sky to-cerulean rounded-full blur opacity-30"></div>
                    
                    <div class="relative w-64 h-64 md:w-96 md:h-96 rounded-full border-[6px] border-white shadow-xl overflow-hidden">
                        <img 
                            src="{{ asset($profile->profile_picture) }}" 
                            alt="{{ $profile->name }}" 
                            class="w-full h-full object-cover object-[center_35%] transform scale-150 transition duration-500"
                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($profile->name) }}&background=003459&color=fff&size=512'"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="py-10 px-4 max-w-7xl mx-auto">
        <div class="bg-ink-black rounded-[2rem] p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
            <div class="relative z-10 text-center">
                <h2 class="text-white text-3xl font-bold mb-10">Technical Stack</h2>
                <div class="flex flex-wrap justify-center gap-4">
                    @foreach($skills as $skill)
                        <div class="group relative px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 hover:border-fresh-sky/50 transition duration-300 cursor-default">
                            <span class="text-gray-200 font-medium group-hover:text-white transition">{{ $skill->name }}</span>
                            <span class="absolute -top-2 -right-2 w-2 h-2 rounded-full bg-fresh-sky opacity-0 group-hover:opacity-100 transition duration-300 shadow-[0_0_10px_#00A7E1]"></span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="py-20 px-4 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 px-4">
            <div>
                <h2 class="text-4xl font-bold text-ink-black">Selected Works</h2>
                <div class="h-1 w-12 bg-cerulean mt-4 rounded-full"></div>
            </div>
            <p class="text-gray-500 mt-4 md:mt-0 text-right max-w-xs">A showcase of my recent development projects and experiments.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-cerulean/10 hover:-translate-y-2 transition-all duration-500 flex flex-col h-full relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-cerulean to-fresh-sky opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    <div class="mb-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-2xl font-bold text-ink-black group-hover:text-cerulean transition">{{ $project->title }}</h3>
                            <div class="bg-gray-50 p-2 rounded-full group-hover:bg-blue-50 transition">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-cerulean" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </div>
                        </div>
                        <p class="text-gray-500 leading-relaxed text-sm line-clamp-4">{{ $project->description }}</p>
                    </div>
                    <div class="mt-auto pt-6 border-t border-gray-100">
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach(explode(',', $project->tech_stack) as $tech)
                                <span class="text-[10px] font-bold uppercase tracking-wider text-cerulean bg-blue-50/50 px-2 py-1 rounded border border-blue-100">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        @if($project->project_link)
                            <a href="{{ $project->project_link }}" target="_blank" class="inline-flex items-center text-sm font-semibold text-ink-black hover:text-fresh-sky transition group/link">View Project <span class="ml-2 transform group-hover/link:translate-x-1 transition">&rarr;</span></a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="education" class="py-20 px-4 max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-ink-black text-center mb-16">Education Journey</h2>
        <div class="space-y-8 relative">
            <div class="absolute left-[19px] md:left-1/2 top-4 bottom-4 w-0.5 bg-gray-200 -translate-x-1/2"></div>
            @foreach($educations as $index => $education)
                <div class="relative flex flex-col md:flex-row gap-8 items-center {{ $loop->even ? 'md:flex-row-reverse' : '' }}">
                    <div class="absolute left-[11px] md:left-1/2 w-4 h-4 bg-white rounded-full border-[3px] border-fresh-sky shadow-[0_0_0_4px_white] z-10 -translate-x-1/2"></div>
                    <div class="pl-12 md:pl-0 w-full md:w-1/2 {{ $loop->odd ? 'md:text-right md:pr-12' : 'md:text-left md:pl-12' }}">
                        <span class="inline-block px-3 py-1 rounded-full bg-ink-black text-white text-xs font-bold tracking-wide shadow-lg shadow-ink-black/20">{{ \Carbon\Carbon::parse($education->start_date)->format('Y') }}</span>
                    </div>
                    <div class="pl-12 md:pl-0 w-full md:w-1/2 {{ $loop->odd ? 'md:mr-auto' : 'md:ml-auto' }}">
                        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition duration-300 relative group {{ $loop->odd ? 'md:mr-12' : 'md:ml-12' }}">
                            <div class="hidden md:block absolute top-1/2 -translate-y-1/2 w-3 h-3 bg-white border-b border-l border-gray-100 transform rotate-45 {{ $loop->odd ? '-right-[7px] border-r-0 border-t-0' : '-left-[7px] border-b-0 border-l-0 border-r border-t' }}"></div>
                            <h3 class="text-lg font-bold text-ink-black">{{ $education->school }}</h3>
                            <p class="text-cerulean font-medium text-sm mb-2">{{ $education->degree }}</p>
                            <p class="text-gray-500 text-xs leading-relaxed">{{ $education->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="bg-white border-t border-gray-100 py-12 mt-20">
        <div class="max-w-6xl mx-auto px-4 flex flex-col items-center">
            <h2 class="text-2xl font-bold tracking-tighter text-ink-black mb-6">{{ $profile->name }}</h2>
            <div class="flex gap-6 mb-8">
                <a href="mailto:{{ $profile->email }}" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-cerulean hover:text-white transition duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </a>
            </div>
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>