<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {},
      },
      daisyui: {
        themes: ["light"],
      },
    }
  </script>

  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.css" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-900 font-sans">

  <div class="drawer lg:drawer-open">

    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    @yield('content')

    <div class="drawer-side z-20">
      <label for="my-drawer" class="drawer-overlay"></label>

      @include('Layout.sidebar')

    </div>

  </div>

</body>

</html>
