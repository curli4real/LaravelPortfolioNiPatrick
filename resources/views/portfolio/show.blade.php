@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">

        @if($project->image)
            <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-64 object-cover">
        @endif

        <div class="p-6">
            <h1 class="text-3xl font-bold mb-4">{{ $project->title }}</h1>
            <p class="text-gray-700 mb-6">{{ $project->description }}</p>

            @if($project->url)
                <a href="{{ $project->url }}" target="_blank" 
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                   🔗 View Project
                </a>
            @endif

            <div class="mt-6 text-sm text-gray-500">
                Published on: {{ $project->published_at ? $project->published_at->format('F d, Y') : 'N/A' }}
            </div>
        </div>
    </div>
</div>
@endsection
