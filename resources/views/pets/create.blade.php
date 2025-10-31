<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Pet</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600&display=swap" rel="stylesheet">
  <script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { baloo: ['"Baloo 2"', 'cursive'] },
      },
    },
  };
</script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col items-center justify-center p-8">
  <div class="bg-white shadow-xl rounded-3xl p-10 w-full max-w-md border border-blue-100 text-center">
    <i data-lucide="paw-print" class="text-blue-400 w-10 h-10 mx-auto mb-4 animate-bounce"></i>
    <h1 class="text-3xl font-baloo text-blue-600 mb-6">Add a New Pet 🐾</h1>

    <form method="POST" action="{{ route('pets.store') }}" class="space-y-4 text-blue-700">
      @csrf
      <input type="text" name="name" placeholder="Pet Name" required class="w-full border border-blue-200 rounded-xl p-3 text-blue-700">
      <select name="species" required class="w-full border border-blue-200 rounded-xl p-3 bg-white">
        <option value="" disabled selected>Select Species</option>
        <option>Dog</option><option>Cat</option><option>Rabbit</option><option>Bird</option>
        <option>Hamster</option><option>Fish</option><option>Other</option>
      </select>
      <input type="number" name="age" placeholder="Age" required class="w-full border border-blue-200 rounded-xl p-3 text-blue-700">
      <select name="status" required class="w-full border border-blue-200 rounded-xl p-3 bg-white">
        <option value="Available">Available</option>
        <option value="Adopted">Adopted</option>
      </select>
      <button type="submit" class="bg-gradient-to-r from-blue-400 to-blue-500 text-white font-semibold py-3 px-5 rounded-xl w-full transition-all shadow-md hover:shadow-lg">Add Pet</button>
    </form>

    <a href="{{ route('pets.index') }}" class="block mt-6 text-blue-500 hover:underline flex items-center justify-center gap-1">
      <i data-lucide="arrow-left"></i> Back to Pet List</a>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>