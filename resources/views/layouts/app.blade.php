<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Portfolio')</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Gradient Animation */
    .animated-bg {
      background: linear-gradient(-45deg, #2e026d, #5b21b6, #9333ea, #3b0764);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
  </style>
</head>
<body class="antialiased text-gray-100 min-h-screen animated-bg">
  <nav class="bg-purple-950/60 backdrop-blur border-b border-purple-800 shadow-sm">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
      <a href="{{ route('home') }}" class="font-bold text-xl text-purple-200">{{ config('app.name','My Portfolio') }}</a>
      <div class="space-x-6 flex">
        <a href="{{ route('home') }}" 
           class="{{ request()->routeIs('home') ? 'text-yellow-300 font-semibold' : 'text-purple-300 hover:text-purple-100' }}">
           Home
        </a>
        <a href="{{ route('portfolio.about') }}" 
           class="{{ request()->routeIs('portfolio.about') ? 'text-yellow-300 font-semibold' : 'text-purple-300 hover:text-purple-100' }}">
           About
        </a>
        <a href="{{ route('portfolio.projects') }}" 
           class="{{ request()->routeIs('portfolio.projects') ? 'text-yellow-300 font-semibold' : 'text-purple-300 hover:text-purple-100' }}">
           Projects
        </a>
        <a href="{{ route('contact.form') }}" 
           class="{{ request()->routeIs('contact.form') ? 'text-yellow-300 font-semibold' : 'text-purple-300 hover:text-purple-100' }}">
           Contact
        </a>
      </div>
    </div>
  </nav>

  <main class="container mx-auto px-4 py-8">
    @if(session('success'))
      <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @yield('content')
  </main>

  <footer class="border-t border-purple-800 mt-12 py-6 text-center text-sm text-purple-300">
    &copy; {{ date('Y') }} {{ config('app.name') }}
  </footer>
</body>
</html>
