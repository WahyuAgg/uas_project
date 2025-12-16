<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Movie</title>
    <meta name="api-base-url" content="{{ config('app.api_url') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-light p-4">

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>🎬 Create Movie</h2>
            <a href="/movies" class="btn btn-secondary btn-sm">← Back to Movies</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form id="createMovieForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" id="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Director</label>
                                <input type="text" id="director" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Release Year</label>
                                <input type="number" id="release_year" class="form-control" min="1800" max="2099">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duration (minutes)</label>
                                <input type="number" id="duration" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Poster URL</label>
                                <input type="text" id="poster_path" class="form-control"
                                    placeholder="https://image.tmdb.org/...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea id="description" class="form-control" rows="4"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Genres</label>
                                <div id="genre-list" class="border rounded p-2"
                                    style="max-height:150px; overflow:auto;">
                                    <div class="text-muted small text-center">Loading genres...</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3">Save Movie</button>
                </form>
            </div>
        </div>

        <div id="msg" class="text-center mt-3"></div>
    </div>

    <script>
        const API_BASE_URL = "{{ config('app.api_url') ?? url('/api') }}";
        const token = localStorage.getItem('auth_token');

        if (!token) {
            window.location.href = '/login';
        }

        // Cek role user (hanya admin boleh akses)
        axios.get(`${API_BASE_URL}/user`, {
            headers: { Authorization: `Bearer ${token}` }
        })
            .then(res => {
                if (res.data.role !== 'admin') {
                    alert('🚫 Only admins can create movies.');
                    window.location.href = '/movies';
                    return;
                }

                // Jika admin → fetch genre list
                axios.get(`${API_BASE_URL}/genres`, {
                    headers: { Authorization: `Bearer ${token}` }
                })
                    .then(response => {
                        const genres = response.data;
                        const container = document.getElementById('genre-list');
                        container.innerHTML = ''; // clear loading text

                        genres.forEach(g => {
                            const checkbox = `
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="${g.id}" id="genre_${g.id}">
                    <label class="form-check-label" for="genre_${g.id}">
                        ${g.name}
                    </label>
                </div>`;
                            container.insertAdjacentHTML('beforeend', checkbox);
                        });
                    })
                    .catch(error => {
                        console.error('❌ Failed to load genres:', error);
                        document.getElementById('genre-list').innerHTML = '<div class="text-danger small">Failed to load genres.</div>';
                    });
            })
            .catch(err => {
                console.error('❌ Failed to fetch user info:', err);
                localStorage.removeItem('auth_token');
                window.location.href = '/login';
            });

        // Handle form submit
        document.getElementById('createMovieForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const selectedGenres = Array.from(document.querySelectorAll('#genre-list input:checked'))
                .map(cb => parseInt(cb.value));

            const payload = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                release_year: parseInt(document.getElementById('release_year').value) || null,
                poster_path: document.getElementById('poster_path').value,
                director: document.getElementById('director').value,
                duration: parseInt(document.getElementById('duration').value) || null,
                genre_ids: selectedGenres
            };

            const msg = document.getElementById('msg');
            msg.innerHTML = "⏳ Saving movie...";

            try {
                const res = await axios.post(`${API_BASE_URL}/movies`, payload, {
                    headers: {
                        Authorization: `Bearer ${token}`,
                        Accept: 'application/json'
                    }
                });
                msg.innerHTML = `<span class="text-success">✅ Movie created successfully!</span>`;
                setTimeout(() => window.location.href = '/movies', 1000);
            } catch (err) {
                console.error(err);
                msg.innerHTML = `<span class="text-danger">❌ Failed to create movie.</span>`;
            }
        });
    </script>

</body>

</html>
