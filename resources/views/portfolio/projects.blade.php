@extends('layouts.app')
@section('title','Projects')
@section('content')
<h1 class="text-2xl font-bold mb-4">Projects</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  @foreach($projects as $project)
  <div class="bg-white p-4 rounded shadow">
    <img src="{{ $project->cover_path ?? '/images/sample-portfolio.jpg' }}" class="w-full h-40 object-cover rounded">
    <h3 class="mt-3 font-semibold"><a href="{{ route('portfolio.project.show',$project->slug) }}">{{ $project->title }}</a></h3>
    <p class="text-sm text-gray-600">{{ $project->excerpt }}</p>
    <div class="mt-3 text-xs text-gray-500">{{ $project->category }}</div>
  </div>
  @endforeach
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
