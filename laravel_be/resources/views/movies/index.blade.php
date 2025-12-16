<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Movie Library</title>
    <meta name="api-base-url" content="{{ config('app.api_url') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .movie-card {
            transition: transform 0.2s ease;
        }

        .movie-card:hover {
            transform: scale(1.03);
        }

        .movie-title {
            font-weight: 600;
        }

        .genre-badge {
            margin-right: 5px;
        }

        .rating {
            color: #ffc107;
        }
    </style>
</head>

<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="mb-0">🎬 Movie Library</h1>
            <div id="admin-controls"></div> <!-- tombol admin akan muncul di sini -->
        </div>

        <div id="loading" class="text-center my-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Loading movies...</p>
        </div>

        <div id="movie-list" class="row g-4"></div>
    </div>

    <script>
        const API_BASE_URL = "{{ config('app.api_url') ?? url('/api') }}";
        const token = localStorage.getItem('auth_token');

        console.log("Stored token:", token);

        if (!token) {
            window.location.href = '/login';
        }

        let currentUserRole = null;

        // Ambil data user login untuk cek role
        axios.get(`${API_BASE_URL}/user`, {
            headers: { Authorization: `Bearer ${token}` }
        })
            .then(res => {
                currentUserRole = res.data.role;
                if (currentUserRole === 'admin') {
                    document.getElementById('admin-controls').innerHTML = `
                <div class="d-flex gap-3">
                    <a href="/movies/create" class="btn btn-success btn-sm px-3"> Add Movie</a>
                    <a href="/genres" class="btn btn-secondary btn-sm px-3">Genre Manager</a>
                </div>
                `;
                }
                loadMovies();
            })
            .catch(err => {
                console.error("Failed to fetch user info:", err);
                localStorage.removeItem('auth_token');
                window.location.href = '/login';
            });

        // Fungsi untuk load semua movie
        function loadMovies() {
            axios.get(`${API_BASE_URL}/movies`, {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: 'application/json'
                }
            })
                .then(response => {
                    const movies = response.data.data || response.data;
                    const list = document.getElementById('movie-list');
                    document.getElementById('loading').classList.add('d-none');

                    if (!movies.length) {
                        list.innerHTML = `
                        <div class="col-12 text-center">
                            <div class="alert alert-warning">No movies found.</div>
                        </div>`;
                        return;
                    }

                    movies.forEach(movie => {
                        const genres = movie.genres?.map(g =>
                            `<span class="badge bg-primary genre-badge">${g.name}</span>`
                        ).join(' ') || '-';

                        const stars = '★'.repeat(movie.average_rating) + '☆'.repeat(5 - movie.average_rating);

                        const card = `
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 movie-card shadow-sm" style="cursor:pointer" onclick="window.location.href='/movies/detail/${movie.id}'">
                                <img src="${movie.poster_path}" class="card-img-top" alt="${movie.title}">
                                <div class="card-body">
                                    <h5 class="movie-title">${movie.title}</h5>
                                    <p class="text-muted mb-1">
                                        <strong>${movie.release_year}</strong> • ${movie.director ?? '-'}
                                    </p>
                                    <div>${genres}</div>
                                    <p class="mt-2 small">${movie.description ?? ''}</p>
                                    <div class="rating mt-2">${stars}</div>
                                </div>
                            </div>
                        </div>`;
                        list.insertAdjacentHTML('beforeend', card);
                    });
                })
                .catch(error => {
                    console.error(error);
                    document.getElementById('loading').innerHTML =
                        `<p class="text-danger"> Failed to load movies. (${error.response?.status || 0})</p>`;

                    if (error.response?.status === 401) {
                        localStorage.removeItem('auth_token');
                        window.location.href = '/login';
                    }
                });
        }
    </script>
</body>

</html>
