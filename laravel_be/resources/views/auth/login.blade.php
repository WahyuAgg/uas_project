<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="api-base-url" content="{{ config('app.api_url') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh">
        <div class="card shadow-sm p-4" style="width: 400px;">
            <h3 class="text-center mb-3">Masuk</h3>

            <form id="loginForm">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Masukkan email" required>
                </div>
                <div class="mb-3">
                    <label>Kata Sandi</label>
                    <input type="password" id="password" class="form-control" placeholder="Masukkan kata sandi"
                        required>
                </div>
                <button type="submit" class="btn btn-success w-100">Masuk</button>
            </form>

            <p class="text-center mt-3">
                Belum punya akun? <a href="/register">Register di sini</a>
            </p>

            <div id="msg" class="text-center mt-2"></div>
        </div>
    </div>

    <script>
        const API_BASE_URL = "{{ config('app.api_url') ?? url('/api') }}";
        const form = document.getElementById('loginForm');
        const msg = document.getElementById('msg');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const payload = {
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            };

            msg.innerHTML = "⏳ Sedang memproses, harap tunggu...";

            try {
                const res = await axios.post(`${API_BASE_URL}/login`, payload);
                console.log("Respon login:", res.data);

                // Ambil token dari respon
                const token = res.data.data.token;

                // Simpan ke localStorage
                localStorage.setItem('auth_token', token);

                msg.innerHTML = `<span class="text-success">Login berhasil! Mengalihkan ke halaman utama...</span>`;

                setTimeout(() => window.location.href = "/movies", 1000);
            } catch (err) {
                console.error("Kesalahan login:", err.response?.data);
                const errorMessage = err.response?.data?.message || 'Login gagal. Periksa kembali email dan kata sandi Anda.';
                msg.innerHTML = `<span class="text-danger">${errorMessage}</span>`;
            }
        });
    </script>
</body>

</html>
