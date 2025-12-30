<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Resume | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-ink-black font-sans antialiased selection:bg-fresh-sky selection:text-white pb-32">

    <form id="main-form" action="{{ route('resume.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="fixed bottom-8 right-8 z-50 animate-bounce">
            <button type="submit" class="bg-green-600 text-white px-8 py-4 rounded-full shadow-2xl font-bold hover:bg-green-700 transition flex items-center gap-3 border-4 border-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Save Changes</span>
            </button>
        </div>

        <div class="fixed top-6 left-0 right-0 z-40 flex justify-center px-4 pointer-events-none">
            <nav class="bg-ink-black/90 backdrop-blur-xl border border-white/10 shadow-lg rounded-full px-6 py-3 flex items-center gap-4">
                <span class="text-fresh-sky font-bold">&lt;/&gt;</span>
                <span class="text-white text-sm font-medium">Editor Mode Active</span>
                <div class="h-4 w-px bg-gray-600"></div>
                <a href="{{ route('splash') }}" class="pointer-events-auto text-xs text-red-400 hover:text-red-300 font-bold uppercase">Logout</a>
            </nav>
        </div>

        <section id="about" class="pt-40 pb-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="bg-white rounded-[2.5rem] p-8 md:p-16 shadow-sm border border-white relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-to-br from-fresh-sky/10 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center gap-12 md:gap-20">
                    <div class="flex-1 w-full text-center md:text-left">
                        <label class="text-[10px] font-bold text-cerulean uppercase tracking-widest mb-2 block">Edit Full Name</label>
                        <input type="text" name="name" value="{{ $profile->name }}" class="w-full text-5xl md:text-7xl font-bold tracking-tighter text-ink-black mb-6 leading-tight bg-transparent border-b-2 border-dashed border-gray-200 focus:border-cerulean focus:outline-none placeholder-gray-300 transition-colors">
                        <label class="text-[10px] font-bold text-cerulean uppercase tracking-widest mb-2 block">Edit Bio</label>
                        <textarea name="about_me" rows="3" class="w-full text-xl text-gray-500 leading-relaxed font-light mb-8 bg-transparent border border-dashed border-gray-200 rounded-xl p-4 focus:border-cerulean focus:ring-0">{{ $profile->about_me }}</textarea>
                        <label class="text-[10px] font-bold text-cerulean uppercase tracking-widest mb-2 block">Edit Email</label>
                        <input type="email" name="email" value="{{ $profile->email }}" class="w-full text-lg font-medium text-ink-black bg-transparent border-b border-dashed border-gray-200 focus:border-cerulean focus:outline-none">
                    </div>

                    <div class="relative shrink-0 group/img cursor-pointer">
                        <div class="absolute -inset-1 bg-gradient-to-br from-fresh-sky to-cerulean rounded-full blur opacity-30"></div>

                        <div class="relative w-64 h-64 md:w-96 md:h-96 rounded-full border-[6px] border-white shadow-xl overflow-hidden">
                             <img 
                                src="{{ asset($profile->profile_picture) }}" 
                                class="w-full h-full object-cover object-[center_35%] transform scale-150 opacity-90 group-hover/img:opacity-75 transition duration-500"
                                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($profile->name) }}&background=003459&color=fff&size=512'"
                            >
                            <div class="absolute inset-0 z-20 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition duration-300">
                                <label class="bg-ink-black/80 text-white p-4 rounded-full cursor-pointer hover:bg-cerulean transition shadow-xl backdrop-blur-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <input type="file" name="profile_picture" class="hidden">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="py-10 px-4 max-w-7xl mx-auto">
            <div class="bg-ink-black rounded-[2rem] p-12 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
                <div class="relative z-10 text-center">
                    <h2 class="text-white text-3xl font-bold mb-4">Edit Technical Stack</h2>
                    <p class="text-gray-400 text-sm mb-8">Click text to edit. Click 'X' to delete.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        @foreach($skills as $skill)
                            <div class="relative group px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-full hover:border-fresh-sky/50 transition duration-300 flex items-center gap-2">
                                <input type="hidden" name="skills[{{ $skill->id }}][id]" value="{{ $skill->id }}">
                                <input type="text" name="skills[{{ $skill->id }}][name]" value="{{ $skill->name }}" class="bg-transparent text-center font-medium text-white border-none focus:ring-0 focus:border-none w-auto min-w-[80px] p-0 text-base cursor-text placeholder-gray-500">
                                <button type="button" onclick="deleteItem('skill-delete-{{ $skill->id }}')" class="text-gray-500 hover:text-red-500 transition">&times;</button>
                            </div>
                        @endforeach
                        <button type="button" onclick="document.getElementById('add-skill-form').submit()" class="px-6 py-3 bg-cerulean/20 border border-cerulean/50 rounded-full text-fresh-sky hover:bg-cerulean hover:text-white transition flex items-center gap-2"><span>+ Add Skill</span></button>
                    </div>
                </div>
            </div>
        </section>

        <section id="projects" class="py-20 px-4 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 px-4">
                <div><h2 class="text-4xl font-bold text-ink-black">Edit Selected Works</h2><div class="h-1 w-12 bg-cerulean mt-4 rounded-full"></div></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <div class="bg-white rounded-3xl p-8 border border-dashed border-gray-300 shadow-sm hover:border-cerulean transition-all duration-300 flex flex-col h-full relative group">
                        <button type="button" onclick="deleteItem('project-delete-{{ $project->id }}')" class="absolute top-4 right-4 text-gray-300 hover:text-red-500 transition p-2 z-20"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                        <input type="hidden" name="projects[{{ $project->id }}][id]" value="{{ $project->id }}">
                        <div class="mb-6">
                            <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">Project Title</label>
                            <input type="text" name="projects[{{ $project->id }}][title]" value="{{ $project->title }}" class="w-full text-2xl font-bold text-ink-black mb-3 border-b border-gray-200 focus:border-cerulean focus:outline-none bg-transparent">
                            <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">Description</label>
                            <textarea name="projects[{{ $project->id }}][description]" rows="4" class="w-full text-gray-500 text-sm leading-relaxed bg-gray-50 p-3 rounded-xl border-0 focus:ring-1 focus:ring-cerulean">{{ $project->description }}</textarea>
                        </div>
                        <div class="mt-auto pt-6 border-t border-gray-100">
                            <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">Tech Stack</label>
                            <input type="text" name="projects[{{ $project->id }}][tech_stack]" value="{{ $project->tech_stack }}" class="w-full text-xs font-bold text-deep-space bg-blue-50/50 px-3 py-2 rounded border border-blue-100 focus:border-cerulean focus:outline-none mb-4">
                            <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">Link</label>
                            <input type="text" name="projects[{{ $project->id }}][project_link]" value="{{ $project->project_link }}" placeholder="https://..." class="w-full text-sm font-semibold text-ink-black border-b border-gray-200 focus:border-cerulean focus:outline-none bg-transparent">
                        </div>
                    </div>
                @endforeach
                <div class="min-h-[300px] rounded-3xl border-2 border-dashed border-gray-300 flex items-center justify-center hover:border-cerulean hover:bg-blue-50/30 transition cursor-pointer group" onclick="document.getElementById('add-project-form').submit()">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-cerulean group-hover:text-white transition text-cerulean"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg></div>
                        <span class="font-bold text-gray-400 group-hover:text-cerulean">Add New Project</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="education" class="py-20 px-4 max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-ink-black text-center mb-16">Edit Education</h2>
            <div class="space-y-8 relative">
                <div class="absolute left-[19px] md:left-1/2 top-4 bottom-4 w-0.5 bg-gray-200 -translate-x-1/2"></div>
                @foreach($educations as $index => $education)
                    <div class="relative flex flex-col md:flex-row gap-8 items-center {{ $loop->even ? 'md:flex-row-reverse' : '' }}">
                        <div class="absolute left-[11px] md:left-1/2 w-4 h-4 bg-white rounded-full border-[3px] border-fresh-sky shadow-[0_0_0_4px_white] z-10 -translate-x-1/2"></div>
                        <div class="pl-12 md:pl-0 w-full md:w-1/2 {{ $loop->odd ? 'md:text-right md:pr-12' : 'md:text-left md:pl-12' }}">
                            <div class="inline-flex flex-col gap-1">
                                <label class="text-[10px] text-gray-400 font-bold uppercase">Start</label>
                                <input type="date" name="educations[{{ $education->id }}][start_date]" value="{{ $education->start_date }}" class="text-xs border border-gray-300 rounded p-1">
                                <label class="text-[10px] text-gray-400 font-bold uppercase">End</label>
                                <input type="date" name="educations[{{ $education->id }}][end_date]" value="{{ $education->end_date }}" class="text-xs border border-gray-300 rounded p-1">
                            </div>
                        </div>
                        <div class="pl-12 md:pl-0 w-full md:w-1/2 {{ $loop->odd ? 'md:mr-auto' : 'md:ml-auto' }}">
                            <div class="bg-white p-6 rounded-2xl border border-dashed border-gray-300 relative group {{ $loop->odd ? 'md:mr-12' : 'md:ml-12' }}">
                                <button type="button" onclick="deleteItem('education-delete-{{ $education->id }}')" class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition p-2 z-20"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                <input type="hidden" name="educations[{{ $education->id }}][id]" value="{{ $education->id }}">
                                <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">School</label>
                                <input type="text" name="educations[{{ $education->id }}][school]" value="{{ $education->school }}" class="w-full text-lg font-bold text-ink-black border-b border-gray-200 focus:border-cerulean focus:outline-none bg-transparent mb-2">
                                <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">Degree</label>
                                <input type="text" name="educations[{{ $education->id }}][degree]" value="{{ $education->degree }}" class="w-full text-cerulean font-medium text-sm border-b border-gray-200 focus:border-cerulean focus:outline-none bg-transparent mb-2">
                                <label class="text-[10px] font-bold text-cerulean uppercase mb-1 block">Description</label>
                                <textarea name="educations[{{ $education->id }}][description]" rows="2" class="w-full text-gray-500 text-xs leading-relaxed bg-gray-50 p-2 rounded border-0 focus:ring-1 focus:ring-cerulean">{{ $education->description }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="relative flex flex-col items-center justify-center pt-8">
                    <div class="absolute left-1/2 top-0 h-8 w-0.5 bg-gray-200 -translate-x-1/2"></div>
                    <button type="button" onclick="document.getElementById('add-education-form').submit()" class="relative z-10 px-6 py-3 bg-white border-2 border-dashed border-gray-300 rounded-full text-gray-400 font-bold hover:border-fresh-sky hover:text-fresh-sky hover:bg-blue-50 transition shadow-sm flex items-center gap-2"><span class="text-xl leading-none">+</span><span>Add Education</span></button>
                </div>
            </div>
        </section>

    </form>

    <form id="add-skill-form" action="{{ route('skill.add') }}" method="POST" class="hidden">@csrf</form>
    <form id="add-project-form" action="{{ route('project.add') }}" method="POST" class="hidden">@csrf</form>
    <form id="add-education-form" action="{{ route('education.add') }}" method="POST" class="hidden">@csrf</form> 
    @foreach($skills as $skill) <form id="skill-delete-{{ $skill->id }}" action="{{ route('skill.delete', $skill->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form> @endforeach
    @foreach($projects as $project) <form id="project-delete-{{ $project->id }}" action="{{ route('project.delete', $project->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form> @endforeach
    @foreach($educations as $education) <form id="education-delete-{{ $education->id }}" action="{{ route('education.delete', $education->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form> @endforeach

    <script>
        function deleteItem(formId) {
            if(confirm('Are you sure you want to delete this item?')) {
                document.getElementById(formId).submit();
            }
        }
    </script>
</body>
</html>