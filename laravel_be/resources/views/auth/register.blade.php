<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <meta name="api-base-url" content="{{ config('app.api_url') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh">
        <div class="card shadow-sm p-4" style="width: 400px;">
            <h3 class="text-center mb-3">Daftar Akun</h3>

            <form id="registerForm">
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" id="name" class="form-control" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Masukkan email Anda" required>
                </div>
                <div class="mb-3">
                    <label>Kata Sandi</label>
                    <input type="password" id="password" class="form-control" placeholder="Masukkan kata sandi"
                        required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
            </form>

            <p class="text-center mt-3">
                Sudah punya akun? <a href="/login">Login di sini</a>
            </p>

            <div id="msg" class="text-center mt-2"></div>
        </div>
    </div>

    <script>
        const API_BASE_URL = "{{ config('app.api_url') ?? url('/api') }}";
        const form = document.getElementById('registerForm');
        const msg = document.getElementById('msg');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const payload = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            };

            msg.innerHTML = "Loading...";

            try {
                const res = await axios.post(`${API_BASE_URL}/register`, payload);
                const token = res.data.data.token;

                // Simpan token ke localStorage
                localStorage.setItem('auth_token', token);

                msg.innerHTML = `<span class="text-success">Pendaftaran berhasil! Mengalihkan ke halaman utama...</span>`;

                setTimeout(() => window.location.href = "/movies", 1000);

            } catch (err) {
                console.error("Kesalahan pendaftaran:", err.response?.data);
                const errorMessage = err.response?.data?.message || 'Pendaftaran gagal. Periksa kembali data Anda.';
                msg.innerHTML = `<span class="text-danger">${errorMessage}</span>`;
            }
        });
    </script>
</body>

</html>
