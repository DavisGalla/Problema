<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SportHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex flex-col">

  <header class="bg-gray-900 border-b border-gray-800">
    <div class="max-w-4xl mx-auto px-6 h-14 flex items-center justify-between">
      <span class="font-bold text-lg text-white">SportHub</span>
      <div class="flex gap-3">
        @auth
          <a href="{{ route('dashboard') }}" class="bg-white text-gray-900 text-sm font-medium px-4 py-2 rounded hover:bg-gray-200">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-white px-4 py-2">Log in</a>
          <a href="{{ route('register') }}" class="bg-white text-gray-900 text-sm font-medium px-4 py-2 rounded hover:bg-gray-200">Register</a>
        @endauth
      </div>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-6 py-16 flex-1">
    <h1 class="text-4xl font-bold mb-3 text-white">Sports Tournaments</h1>
    <p class="text-gray-400 mb-8">Browse upcoming competitions and sign up to compete.</p>

      <div class="flex gap-3 mb-12">
        <a href="{{ route('register') }}" class="bg-white text-gray-900 text-sm font-medium px-5 py-2.5 rounded hover:bg-gray-200">Create an account</a>
        <a href="{{ route('login') }}" class="border border-gray-700 text-gray-300 text-sm font-medium px-5 py-2.5 rounded hover:bg-gray-800">Log in</a>
      </div>
  </main>

</body>
</html>