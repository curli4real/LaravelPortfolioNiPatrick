@extends('layouts.app')

@section('title', 'About - Portfolio')

@section('content')
  <div class="max-w-3xl mx-auto text-center">
    <img src="{{ $profile['profile_image'] }}" alt="{{ $profile['name'] }}" 
         class="w-32 h-32 rounded-full mx-auto mb-4 shadow-lg border-4 border-purple-600">

    <h1 class="text-3xl font-bold mb-2">{{ $profile['name'] }}</h1>
    <p class="text-purple-300 mb-4">{{ $profile['title'] }}</p>
    <p class="mb-6">{{ $profile['bio'] }}</p>

    <div class="grid grid-cols-2 gap-4 text-left bg-purple-900/40 p-6 rounded-lg">
      <p><strong>Email:</strong> {{ $profile['email'] }}</p>
      <p><strong>Phone:</strong> {{ $profile['phone'] }}</p>
      <p><strong>Location:</strong> {{ $profile['location'] }}</p>
      <p><strong>Skills:</strong> {{ implode(', ', $profile['skills']) }}</p>
    </div>
  </div>
@endsection
