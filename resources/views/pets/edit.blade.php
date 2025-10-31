<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Pet</title>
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
    <i data-lucide="edit-3" class="text-blue-400 w-10 h-10 mx-auto mb-4 animate-bounce"></i>
    <h1 class="text-3xl font-baloo text-blue-600 mb-6">Update Pet Info 🐾</h1>

    <form method="POST" action="{{ route('pets.update', $pet->id) }}" class="space-y-4 text-blue-700">
      @csrf
      @method('PUT')
      <input type="text" name="name" value="{{ $pet->name }}" required class="w-full border border-blue-200 rounded-xl p-3 text-blue-700">
      <select name="species" required class="w-full border border-blue-200 rounded-xl p-3 bg-white">
        <option disabled>Select Species</option>
        <option {{ $pet->species == 'Dog' ? 'selected' : '' }}>Dog</option>
        <option {{ $pet->species == 'Cat' ? 'selected' : '' }}>Cat</option>
        <option {{ $pet->species == 'Rabbit' ? 'selected' : '' }}>Rabbit</option>
        <option {{ $pet->species == 'Bird' ? 'selected' : '' }}>Bird</option>
        <option {{ $pet->species == 'Hamster' ? 'selected' : '' }}>Hamster</option>
        <option {{ $pet->species == 'Fish' ? 'selected' : '' }}>Fish</option>
        <option {{ $pet->species == 'Other' ? 'selected' : '' }}>Other</option>
      </select>
      <input type="number" name="age" value="{{ $pet->age }}" required class="w-full border border-blue-200 rounded-xl p-3 text-blue-700">
      <select name="status" required class="w-full border border-blue-200 rounded-xl p-3 bg-white">
        <option value="Available" {{ $pet->status == 'Available' ? 'selected' : '' }}>Available</option>
        <option value="Adopted" {{ $pet->status == 'Adopted' ? 'selected' : '' }}>Adopted</option>
      </select>
      <button type="submit" class="bg-gradient-to-r from-blue-400 to-blue-500 text-white font-semibold py-3 px-5 rounded-xl w-full transition-all shadow-md hover:shadow-lg">Update Pet</button>
    </form>

    <a href="{{ route('pets.index') }}" class="block mt-6 text-blue-500 hover:underline flex items-center justify-center gap-1">
      <i data-lucide="arrow-left"></i> Back to Pet List</a>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>