<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pet Adoption Records</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: { fontFamily: { baloo: ['"Baloo 2"', 'cursive'], }, },
      },
    };
  </script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen p-8">
  <div class="max-w-5xl mx-auto bg-white p-8 rounded-3xl shadow-xl border border-blue-100">
    <div class="flex flex-col items-center mb-8">
      <i data-lucide="paw-print" class="text-blue-400 w-12 h-12 mb-3 animate-bounce"></i>
      <h1 class="text-4xl font-baloo text-blue-600 text-center">Pet Adoption Records</h1>
      <p class="text-blue-400 mt-2 font-baloo">Find your future furry companion 🐾</p>
    </div>

    <!-- Search -->
    <form method="GET" action="{{ route('pets.index') }}" class="flex justify-center mb-8">
      <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or species..." class="border border-blue-200 rounded-l-xl p-3 w-2/3 focus:outline-none focus:ring-2 focus:ring-blue-300">
      <button type="submit" class="bg-gradient-to-r from-blue-400 to-blue-500 text-white px-4 rounded-r-xl hover:from-blue-500 hover:to-blue-600 transition flex items-center gap-1">
        <i data-lucide="search"></i> Search
      </button>
    </form>

    <div class="flex justify-between mb-6">
      <a href="{{ route('pets.create') }}" class="bg-gradient-to-r from-blue-400 to-blue-500 text-white px-5 py-2 rounded-xl hover:from-blue-500 hover:to-blue-600 transition shadow-md hover:shadow-lg flex items-center gap-1">
        <i data-lucide="plus"></i> Add Pet
      </a>
    </div>

    <div class="overflow-x-auto rounded-2xl shadow-sm">
      <table class="w-full border-collapse">
        <thead class="bg-blue-200 text-blue-800 uppercase text-sm">
          <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Species</th>
            <th class="p-3 text-left">Age</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pets as $pet)
            <tr class="border-b hover:bg-blue-50 transition duration-200">
              <td class="p-3">{{ $pet->name }}</td>
              <td class="p-3">{{ $pet->species }}</td>
              <td class="p-3">{{ $pet->age }}</td>
              <td class="p-3 {{ $pet->status === 'Available' ? 'text-green-600 font-semibold' : 'text-gray-500' }}">{{ $pet->status }}</td>
              <td class="p-3 text-center space-x-2">
                <a href="{{ route('pets.edit', $pet->id) }}" class="text-blue-500 hover:text-blue-700 font-semibold inline-flex items-center gap-1">
                  <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                </a>
                <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" class="inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Delete this pet?')" class="text-red-500 hover:text-red-700 font-semibold inline-flex items-center gap-1">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center p-6 text-blue-600">No pets found 🐾</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>