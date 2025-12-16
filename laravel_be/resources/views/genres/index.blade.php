<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Genres</title>
    <meta name="api-base-url" content="{{ config('app.api_url') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-light p-4">

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2> Genre Management</h2>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#createGenreModal">➕ Add
                Genre</button>
        </div>

        <div id="loading" class="text-center my-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Loading genres...</p>
        </div>

        <table id="genreTable" class="table table-striped d-none">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Genre Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <div id="msg" class="text-center mt-3"></div>
    </div>

    <!-- 🧩 CREATE MODAL -->
    <div class="modal fade" id="createGenreModal" tabindex="-1" aria-labelledby="createGenreLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Genre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createGenreForm">
                        <div class="mb-3">
                            <label for="genre_name" class="form-label">Genre Name</label>
                            <input type="text" id="genre_name" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Create Genre</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 🧩 EDIT MODAL -->
    <div class="modal fade" id="editGenreModal" tabindex="-1" aria-labelledby="editGenreLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Genre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editGenreForm">
                        <input type="hidden" id="edit_genre_id">
                        <div class="mb-3">
                            <label for="edit_genre_name" class="form-label">Genre Name</label>
                            <input type="text" id="edit_genre_name" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Genre</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_BASE_URL = "{{ config('app.api_url') ?? url('/api') }}";
        const token = localStorage.getItem('auth_token');

        if (!token) {
            window.location.href = '/login';
        }

        const table = document.getElementById('genreTable');
        const tbody = table.querySelector('tbody');
        const msg = document.getElementById('msg');

        // Cek role admin
        axios.get(`${API_BASE_URL}/user`, {
            headers: { Authorization: `Bearer ${token}` }
        })
            .then(res => {
                if (res.data.role !== 'admin') {
                    alert('Only admins can access this page.');
                    window.location.href = '/movies';
                } else {
                    loadGenres();
                }
            })
            .catch(() => {
                localStorage.removeItem('auth_token');
                window.location.href = '/login';
            });

        // Fetch all genres
        function loadGenres() {
            axios.get(`${API_BASE_URL}/genres`, {
                headers: { Authorization: `Bearer ${token}` }
            })
                .then(response => {
                    const genres = response.data;
                    document.getElementById('loading').classList.add('d-none');
                    table.classList.remove('d-none');
                    tbody.innerHTML = '';

                    genres.forEach(g => {
                        const row = `
        <tr>
          <td>${g.id}</td>
          <td>${g.name}</td>
          <td>
            <button class="btn btn-sm btn-warning me-1" onclick="openEdit(${g.id}, '${g.name}')">✏️ Edit</button>
            <button class="btn btn-sm btn-danger" onclick="deleteGenre(${g.id})">🗑️ Delete</button>
          </td>
        </tr>`;
                        tbody.insertAdjacentHTML('beforeend', row);
                    });
                })
                .catch(error => {
                    console.error('Failed to load genres:', error);
                    msg.innerHTML = `<span class="text-danger">Failed to load genres.</span>`;
                });
        }

        // Create Genre
        document.getElementById('createGenreForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('genre_name').value;
            try {
                await axios.post(`${API_BASE_URL}/genres`, { name }, {
                    headers: { Authorization: `Bearer ${token}` }
                });
                bootstrap.Modal.getInstance(document.getElementById('createGenreModal')).hide();
                msg.innerHTML = `<span class="text-success"> Genre added successfully!</span>`;
                loadGenres();
            } catch (err) {
                console.error(err);
                msg.innerHTML = `<span class="text-danger"> Failed to create genre.</span>`;
            }
        });

        // Open Edit Modal
        function openEdit(id, name) {
            document.getElementById('edit_genre_id').value = id;
            document.getElementById('edit_genre_name').value = name;
            const modal = new bootstrap.Modal(document.getElementById('editGenreModal'));
            modal.show();
        }

        // Update Genre
        document.getElementById('editGenreForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('edit_genre_id').value;
            const name = document.getElementById('edit_genre_name').value;

            try {
                await axios.put(`${API_BASE_URL}/genres/${id}`, { name }, {
                    headers: { Authorization: `Bearer ${token}` }
                });
                bootstrap.Modal.getInstance(document.getElementById('editGenreModal')).hide();
                msg.innerHTML = `<span class="text-success"> Genre updated successfully!</span>`;
                loadGenres();
            } catch (err) {
                console.error(err);
                msg.innerHTML = `<span class="text-danger"> Failed to update genre.</span>`;
            }
        });

        // Delete Genre
        function deleteGenre(id) {
            if (confirm('Are you sure you want to delete this genre?')) {
                axios.delete(`${API_BASE_URL}/genres/${id}`, {
                    headers: { Authorization: `Bearer ${token}` }
                })
                    .then(() => {
                        msg.innerHTML = `<span class="text-success">🗑️ Genre deleted!</span>`;
                        loadGenres();
                    })
                    .catch(err => {
                        console.error(err);
                        msg.innerHTML = `<span class="text-danger"> Failed to delete genre.</span>`;
                    });
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
