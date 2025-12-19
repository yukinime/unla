<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title') | Universitas Langlangbuana Karawang</title>
    <meta name="description" content="@yield('meta_description', 'Formulir pendaftaran online Pascasarjana Unla Karawang')">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="https://cdn.jsdelivr.net/gh/jalaliveindonesia/SDA@main/asset/logounla.png">

    {{-- Styles --}}
    @include('layouts.Frontend.style')
</head>

<body>
    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Header -->
        <header>
            @include('ppdb::layouts.header')
        </header>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>

        {{-- Optional Sections --}}
        {{-- 
        @yield('slider')
        <div class="about2-area">
            @yield('studi')
        </div>
        @yield('count')
        @yield('video')
        --}}
        
        <!-- Why Section -->
        @yield('why')

        <!-- Footer -->
        <footer>
            @include('ppdb::layouts.footer')
        </footer>
    </div>

    {{-- Scripts --}}
    @include('layouts.Frontend.scripts')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  @if(session('success'))
    Swal.fire({
      icon: 'success',
      title: 'Pendaftaran Berhasil!',
      text: "{{ session('success') }}",
      showConfirmButton: false,
      timer: 3000
    });
  @endif

  @if(session('error'))
    Swal.fire({
      icon: 'error',
      title: 'Oops!',
      text: "{{ session('error') }}",
      confirmButtonText: 'Coba Lagi'
    });
  @endif
</script>
</body>

</html>
