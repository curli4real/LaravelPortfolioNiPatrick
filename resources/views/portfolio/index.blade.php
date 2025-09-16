@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')

  <!-- Hero Section -->
  <section class="flex flex-col-reverse md:flex-row items-center gap-6 mb-12">
    <!-- Left content -->
    <div class="flex-1 text-center md:text-left">
      <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow">
        Yo, I’m {{ $profile['name'] }} 👋
      </h1>
      <h2 class="mt-2 text-xl md:text-2xl text-purple-300 font-semibold">
        {{ $profile['title'] }}
      </h2>
      <p class="mt-4 text-gray-300 leading-relaxed max-w-xl mx-auto md:mx-0">
        {{ $profile['bio'] }}
      </p>

      <div class="mt-6 flex justify-center md:justify-start gap-4">
        <a href="{{ route('portfolio.projects') }}" 
           class="px-5 py-2 bg-purple-600 text-white rounded-lg shadow-lg hover:bg-purple-700 transition">
          🚀 View Projects
        </a>
        <a href="{{ route('contact.form') }}" 
           class="px-5 py-2 border border-purple-400 text-purple-300 rounded-lg hover:bg-purple-700 hover:text-white transition">
          ✉️ Contact Me
        </a>
      </div>
    </div>

    <!-- Right: Profile Image -->
    <div class="flex-shrink-0">
      <img src="{{ $profile['profile_image'] }}" 
           alt="{{ $profile['name'] }}" 
           class="w-40 h-40 md:w-56 md:h-56 rounded-full ring-4 ring-purple-500 shadow-xl object-cover">
    </div>
  </section>

  <!-- Skills Section -->
  <section class="mb-12">
    <h2 class="text-2xl font-bold mb-4 text-purple-200">⚡ Skills</h2>
    <div class="flex flex-wrap gap-3">
      @foreach($profile['skills'] as $skill)
        <span class="px-4 py-2 bg-purple-800/50 text-purple-200 rounded-full text-sm font-medium shadow hover:bg-purple-700/70 transition">
          {{ $skill }}
        </span>
      @endforeach
    </div>
  </section>

  <!-- Featured Projects -->
  <section>
    <h2 class="text-2xl font-bold mb-4 text-purple-200">🔥 Featured Projects</h2>

    @if($projects->count())
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($projects as $project)
          <div class="bg-purple-900/60 rounded-xl border border-purple-700 shadow-md hover:shadow-xl transition overflow-hidden">
            @if($project->image)
              <img src="{{ $project->image }}" alt="{{ $project->title }}" 
                   class="w-full h-40 object-cover">
            @endif
            <div class="p-4">
              <h3 class="text-lg font-semibold text-white">{{ $project->title }}</h3>
              <p class="text-gray-300 text-sm mt-1 line-clamp-3">{{ $project->description }}</p>
              @if($project->url)
                <a href="{{ $project->url }}" target="_blank" 
                   class="text-purple-300 mt-3 inline-block text-sm font-medium hover:text-purple-100 transition">
                  View Project →
                </a>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-gray-400">No projects available yet.</p>
    @endif
  </section>

@endsection
