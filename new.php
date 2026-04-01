<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tailwind CSS Example</title>
  
  <!-- Link to the Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

  <div class="container mx-auto p-4">
    <header class="text-center mb-6">
      <h1 class="text-4xl font-bold text-blue-500">Tailwind CSS Example</h1>
      <p class="text-lg text-gray-700">Using Tailwind CSS to style this page.</p>
    </header>

    <main>
      <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="p-6 bg-white rounded-lg shadow-lg">
          <h2 class="text-xl font-semibold text-gray-800">Card 1</h2>
          <p class="text-gray-600">This is a simple card with Tailwind's utility classes.</p>
          <button class="mt-4 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Click Me</button>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-lg">
          <h2 class="text-xl font-semibold text-gray-800">Card 2</h2>
          <p class="text-gray-600">Tailwind makes styling easy and quick.</p>
          <button class="mt-4 px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Click Me</button>
        </div>
      </section>
    </main>

    <footer class="text-center mt-6 p-4 bg-gray-800 text-white">
      <p>&copy; 2025 Your Company. All rights reserved.</p>
    </footer>
  </div>

</body>
</html>
