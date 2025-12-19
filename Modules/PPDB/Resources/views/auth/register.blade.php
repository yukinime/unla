<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pendaftaran Mahasiswa Baru - Unla Karawang</title>

  <!-- Fonts & Bootstrap -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(135deg, #f5f7fa, #e4ebf5);
      min-height: 100vh;
      display: flex;
      align-items: center;
    }
    .register-card {
      border-radius: 1rem;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      overflow: hidden;
      background: #fff;
    }
    .register-left {
      background: #f0f6ff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
    .register-left img {
      max-width: 90%;
      height: auto;
    }
    .form-label {
      font-weight: 600;
    }
    .btn-primary {
      border-radius: 0.5rem;
      padding: 0.8rem;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="row g-0 register-card">

        <!-- Left Side Illustration -->
        <div class="col-lg-6 register-left d-none d-lg-flex">
          <img src="{{asset('Assets/Backend/images/illustration/login-v2.svg')}}" alt="Register">
        </div>

        <!-- Form Section -->
    <div class="col-lg-6 p-4 p-md-5 bg-white rounded shadow-sm">
  <!-- Logo & Heading -->
  <div class="text-center mb-4">
    <img src="{{asset('Assets/Frontend/img/logopasca.png')}}" alt="Logo Pascasarjana Unla Karawang" class="img-fluid mb-2" style="max-height:80px;">
    <h3 class="fw-bold text-primary">Pascasarjana Unla Karawang</h3>
    <p class="text-muted">Form Pendaftaran Mahasiswa Baru</p>
    <hr class="my-3">
  </div>

  <form action="{{ route('register.store') }}" method="POST" class="needs-validation" novalidate>
    @csrf

    <!-- Jurusan -->
    <div class="mb-3">
      <label class="form-label">Jurusan <span class="text-danger">*</span></label>
      <select name="jurusan" class="form-select" required>
        <option value="">-- Pilih Jurusan --</option>
        <option value="Magister Teknik Informatika (S2)">Magister Teknik Informatika (S2)</option>
        <option value="Magister Manajemen (S2)">Magister Manajemen (S2)</option>
        <option value="Magister Ilmu Pemerintahan (S2)">Magister Ilmu Pemerintahan (S2)</option>
        <option value="Magister Ilmu Hukum (S2)">Magister Ilmu Hukum (S2)</option>
      </select>
    </div>

    <!-- Nama -->
    <div class="mb-3">
      <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" placeholder="Nama sesuai KTP" required>
    </div>

    <!-- Jenis Kelamin -->
    <div class="mb-3">
      <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label><br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk1" value="Laki-laki" required>
        <label class="form-check-label" for="jk1">Laki-laki</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk2" value="Perempuan" required>
        <label class="form-check-label" for="jk2">Perempuan</label>
      </div>
    </div>

    <!-- Alamat -->
    <div class="mb-3">
      <label class="form-label">Alamat <span class="text-danger">*</span></label>
      <textarea name="alamat" rows="2" class="form-control" required></textarea>
    </div>

    <!-- Tempat & Tanggal Lahir -->
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
        <input type="text" name="tempat_lahir" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
        <input type="date" name="tgl_lahir" class="form-control" required>
      </div>
    </div>

    <!-- WhatsApp -->
    <div class="mb-3">
      <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
      <input type="text" name="whatsapp" class="form-control" placeholder="08xxxxxxxxxx" required>
    </div>

    <!-- Email -->
    <div class="mb-3">
      <label class="form-label">Email <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
    </div>

    <!-- Lulusan -->
    <div class="mb-4">
      <label class="form-label">Lulusan <span class="text-danger">*</span></label>
      <select name="lulusan" class="form-select" required>
        <option value="">-- Pilih Lulusan --</option>
        <option value="S1">S1</option>
      </select>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-primary w-100 py-2">
      <i class="bi bi-send me-1"></i> Daftar Sekarang
    </button>
  </form>
</div>


      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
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
