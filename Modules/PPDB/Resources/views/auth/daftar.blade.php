<form action="{{ route('register.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Lengkap" required>
    <input type="text" name="whatsapp" placeholder="WhatsApp" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Daftar</button>
</form>
