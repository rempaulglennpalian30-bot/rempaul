<x-layout>
  
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BONIMATOR ailwind Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- Header -->
  <header class="bg-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <h1 class="text-xl font-bold">BONIMATOR </h1>
      <nav class="hidden md:flex gap-6">
        <a href="" class="hover:text-blue-600">Home</a>
        <a href="about" class="hover:text-blue-600">About</a>
        <a href="services" class="hover:text-blue-600">Services</a>
        <a href="contactus" class="hover:text-blue-600">Contact Us</a>
      </nav>
      <button class="md:hidden text-2xl">&#9776;</button>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="bg-blue-600 text-white py-20 px-4 text-center">
    <h2 class="text-4xl md:text-5xl font-bold mb-4">Welcome to Our Site</h2>
    <p class="max-w-xl mx-auto text-lg">We build responsive layouts with Tailwind CSS that adapt to all screen sizes.</p>
    <button class="mt-6 bg-white text-blue-600 px-6 py-2 rounded-lg font-semibold hover:bg-blue-100 transition">Get Started</button>
  </section>

  <!-- Responsive Grid Section -->
  <section class="py-12 px-4 container mx-auto">
    <h3 class="text-2xl font-bold text-center mb-8">Our Features</h3>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <h4 class="text-xl font-semibold mb-2">Fast</h4>
        <p>Speedy development with utility-first classes.</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <h4 class="text-xl font-semibold mb-2">Responsive</h4>
        <p>Adapts to all screen sizes out of the box.</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <h4 class="text-xl font-semibold mb-2">Customizable</h4>
        <p>Flexible enough to create your own look and feel.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-6 text-center">
    <p>&copy; 2025 Your Company. All rights reserved.</p>
  </footer>

</body>
</x-layout>

