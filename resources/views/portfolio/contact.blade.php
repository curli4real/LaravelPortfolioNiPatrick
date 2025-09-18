@extends('layouts.app')

@section('title', 'Contact - Portfolio')

@section('content')
  <section class="max-w-lg mx-auto text-center py-10">
    <h1 class="text-3xl font-extrabold mb-4 text-white drop-shadow">Contact Me</h1>
    <p class="text-gray-300 mb-6">Got a project or just want to say hi? Fill out the form below 👇</p>



    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4 text-left">
      @csrf

      <label class="block">
        <span class="text-gray-200 text-sm font-medium">Name</span>
        <input type="text" name="name" value="{{ old('name') }}"
               class="w-full mt-1 p-2 border rounded text-gray-900 text-sm focus:ring-2 focus:ring-purple-500" required>
      </label>

      <label class="block">
        <span class="text-gray-200 text-sm font-medium">Email</span>
        <input type="email" name="email" value="{{ old('email') }}"
               class="w-full mt-1 p-2 border rounded text-gray-900 text-sm focus:ring-2 focus:ring-purple-500" required>
      </label>

      <label class="block">
        <span class="text-gray-200 text-sm font-medium">Subject</span>
        <input type="text" name="subject" value="{{ old('subject') }}"
               class="w-full mt-1 p-2 border rounded text-gray-900 text-sm focus:ring-2 focus:ring-purple-500">
      </label>

      <label class="block">
        <span class="text-gray-200 text-sm font-medium">Message</span>
        <textarea name="message" rows="3" 
                  class="w-full mt-1 p-2 border rounded text-gray-900 text-sm resize-none focus:ring-2 focus:ring-purple-500" 
                  oninput="this.style.height = '';this.style.height = this.scrollHeight + 'px'" required>{{ old('message') }}</textarea>
      </label>

      <button type="submit" 
              class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-md transition">
        Send Message
      </button>
    </form>
  </section>
@endsection
