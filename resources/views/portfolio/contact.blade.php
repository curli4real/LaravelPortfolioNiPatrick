@extends('layouts.app')
@section('title','Contact')
@section('content')
<h1 class="text-2xl font-bold mb-4">Contact Me</h1>
<form method="POST" action="{{ route('contact.submit') }}" class="max-w-xl bg-white p-6 rounded shadow">
  @csrf
  <label class="block">Name
    <input name="name" value="{{ old('name') }}" class="w-full mt-1 p-2 border rounded" required>
  </label>
  <label class="block mt-3">Email
    <input name="email" type="email" value="{{ old('email') }}" class="w-full mt-1 p-2 border rounded" required>
  </label>
  <label class="block mt-3">Subject
    <input name="subject" value="{{ old('subject') }}" class="w-full mt-1 p-2 border rounded">
  </label>
  <label class="block mt-3">Message
    <textarea name="message" rows="6" class="w-full mt-1 p-2 border rounded" required>{{ old('message') }}</textarea>
  </label>
  <div class="mt-4 text-right">
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Send message</button>
  </div>
</form>
@endsection
