<style>
.register-card{background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 4px 20px rgb(0 0 0 / .1);margin-bottom:40px}.register-illustration{background:#f8f9fa;padding:40px}.register-illustration img{max-height:380px}.register-form{padding:30px 25px}.register-form h3{font-weight:700;margin-bottom:10px;color:#007bff}.register-form p{margin-bottom:25px;color:#6c757d}.btn-primary{padding:10px 0;font-weight:600;border-radius:5px}
</style>

<div class="container" style="padding:40px 15px;">
  <div class="row">
    <div class="col-md-10 col-md-offset-1">
      <div class="row register-card">

        <!-- Left Illustration (desktop only) -->
        <div class="col-md-6 hidden-sm hidden-xs text-center register-illustration">
          <img src="<?php echo e(asset('Assets/Backend/images/illustration/login-v2.svg')); ?>" 
               alt="Register" 
               class="img-responsive center-block">
        </div>

        <!-- Right Form -->
        <div class="col-md-6 register-form">
         <div class="text-center mb-4">
  <img src="<?php echo e(asset('Assets/Frontend/img/logopasca.png')); ?>" 
       alt="Logo Pascasarjana Unla Karawang" 
       class="img-fluid mb-3" 
       style="max-height:80px;">
  <h3 class="fw-bold text-primary">Pascasarjana Unla Karawang 👋</h3>
  <p class="text-muted">Form Pendaftaran Mahasiswa Baru</p>
</div>


          <form action="<?php echo e(route('register.store')); ?>" method="POST" role="form">
            <?php echo csrf_field(); ?>

            <!-- Jurusan -->
            <div class="form-group">
              <label>Jurusan <span class="text-danger">*</span></label>
              <select name="jurusan" class="form-control" required>
                <option value="">-- Pilih Jurusan --</option>
        <option value="Magister Teknik Informatika (S2)">Magister Teknik Informatika (S2)</option>
        <option value="Magister Manajemen (S2)">Magister Manajemen (S2)</option>
        <option value="Magister Ilmu Pemerintahan (S2)">Magister Ilmu Pemerintahan (S2)</option>
        <option value="Magister Ilmu Hukum (S2)">Magister Ilmu Hukum (S2)</option>
              </select>
            </div>

            <!-- Nama -->
            <div class="form-group">
              <label>Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="Nama sesuai KTP" required>
            </div>

            <!-- Jenis Kelamin -->
            <div class="form-group">
              <label>Jenis Kelamin <span class="text-danger">*</span></label><br>
              <label class="radio-inline">
                <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
              </label>
              <label class="radio-inline">
                <input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan
              </label>
            </div>

            <!-- Alamat -->
            <div class="form-group">
              <label>Alamat <span class="text-danger">*</span></label>
              <textarea name="alamat" rows="2" class="form-control" required></textarea>
            </div>

            <!-- Tempat & Tanggal Lahir -->
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label>Tempat Lahir <span class="text-danger">*</span></label>
                  <input type="text" name="tempat_lahir" class="form-control" required>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label>Tanggal Lahir <span class="text-danger">*</span></label>
                  <input type="date" name="tgl_lahir" class="form-control" required>
                </div>
              </div>
            </div>

            <!-- WhatsApp -->
            <div class="form-group">
              <label>Nomor WhatsApp <span class="text-danger">*</span></label>
              <input type="text" name="whatsapp" class="form-control" placeholder="08xxxxxxxxxx" required>
            </div>

            <!-- Email -->
            <div class="form-group">
              <label>Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
            </div>

            <!-- Lulusan -->
            <div class="form-group">
              <label>Lulusan <span class="text-danger">*</span></label>
              <select name="lulusan" class="form-control" required>
                <option value="">-- Pilih Lulusan --</option>
        <option value="S1">S1</option>
              </select>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>
<div class="container" style="padding:50px 15px;">
  <div class="row">
    <div class="col-md-10 col-md-offset-1">

      <!-- Card -->
      <div class="panel" style="background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <div class="row no-gutter">

          <!-- Left Info -->
          <div class="col-md-6" style="padding:30px 25px;">
            <h3 class="text-primary" style="font-weight:700; margin-bottom:15px;">📌 Informasi Pendaftaran</h3>
            <ul class="list-unstyled" style="line-height:1.8; font-size:15px; color:#333;">
              <li><strong>📅 Waktu Pendaftaran:</strong> Setiap hari kerja (Senin – Jumat)</li>
              <li><strong>⏰ Jam:</strong> 08.00 – 16.00 WIB</li>
              <li><strong>🏛 Tempat:</strong> Pascasarjana UNLA Karawang</li>
              <li><strong>☎ Kontak:</strong> 08551200046 (WhatsApp)</li>
              <li><strong>✉ Email:</strong> pascasarjanaunlakarawang@gmail.com</li>
            </ul>
            <p style="margin-top:15px; font-size:14px; color:#555;">
              Informasi lebih lanjut dapat menghubungi no WA Admin
            </p>
          </div>

          <!-- Right Map -->
          <div class="col-md-6" style="min-height:300px; background:#f9fafb;">
            <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:10px; box-shadow:0 2px 12px rgba(0,0,0,.15); margin:20px;">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1218.3673867574191!2d107.615777!3d-6.931065!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e883d90c0f6b%3A0xb36c11cb8eeb8886!2sLanglangbuana%20University!5e1!3m2!1sen!2sus!4v1761022760302!5m2!1sen!2sus"
                frameborder="0" 
                style="border:0; position:absolute; top:0; left:0; width:100%; height:100%;" 
                allowfullscreen>
              </iframe>
            </div>
          </div>

        </div>
      </div>
      <!-- /Card -->

    </div>
  </div>
</div><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/Modules/PPDB/Resources/views/frontend/content/why.blade.php ENDPATH**/ ?>