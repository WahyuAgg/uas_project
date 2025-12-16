<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Movie Detail</title>
    <meta name="api-base-url" content="{{ config('app.api_url') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .movie-poster {
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        .review-card {
            border-left: 5px solid #007bff;
            background: #fff;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .rating {
            color: #ffc107;
            font-size: 1.1rem;
        }

        .btn-sm {
            margin-right: 5px;
        }
    </style>
</head>

<body class="p-4">

    <div class="container">
        <button class="btn btn-secondary mb-3" onclick="window.history.back()">← Back</button>

        <div id="loading" class="text-center my-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Loading movie details...</p>
        </div>

        <div id="movie-detail" class="d-none">
            <div class="row mb-4">
                <div class="col-md-4 text-center">
                    <img id="poster" src="" class="img-fluid movie-poster" alt="Movie Poster">
                </div>
                <div class="col-md-8">
                    <h2 id="title"></h2>
                    <p id="yearDirector" class="text-muted"></p>
                    <p id="description"></p>
                    <div id="genres" class="mb-2"></div>
                    <div id="rating" class="rating mb-3"></div>

                    <!-- Movie Actions (Dynamic via JS) -->
                    <div id="movie-actions" class="mt-3"></div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>💬 Reviews</h4>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addReviewModal">
                    ➕ Add Review
                </button>
            </div>

            <div id="reviewList"></div>
            <div id="noReviews" class="alert alert-secondary d-none">No reviews yet.</div>
        </div>
    </div>

    <!-- 🧩 Add Review Modal -->
    <div class="modal fade" id="addReviewModal" tabindex="-1" aria-labelledby="addReviewLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addReviewLabel">Add Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addReviewForm">
                        <div class="mb-3">
                            <label>Review Title</label>
                            <input type="text" id="review_title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea id="review_description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Rating</label>
                            <select id="rating_value" class="form-select" required>
                                <option value="">Select rating</option>
                                <option value="1">⭐ 1</option>
                                <option value="2">⭐⭐ 2</option>
                                <option value="3">⭐⭐⭐ 3</option>
                                <option value="4">⭐⭐⭐⭐ 4</option>
                                <option value="5">⭐⭐⭐⭐⭐ 5</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 🧩 Edit Review Modal -->
    <div class="modal fade" id="editReviewModal" tabindex="-1" aria-labelledby="editReviewLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editReviewLabel">Edit Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editReviewForm">
                        <input type="hidden" id="edit_review_id">
                        <div class="mb-3">
                            <label>Review Title</label>
                            <input type="text" id="edit_review_title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea id="edit_review_description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Rating</label>
                            <select id="edit_rating_value" class="form-select" required>
                                <option value="">Select rating</option>
                                <option value="1">⭐ 1</option>
                                <option value="2">⭐⭐ 2</option>
                                <option value="3">⭐⭐⭐ 3</option>
                                <option value="4">⭐⭐⭐⭐ 4</option>
                                <option value="5">⭐⭐⭐⭐⭐ 5</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Review</button>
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

        const pathParts = window.location.pathname.split('/');
        const movieId = pathParts[pathParts.length - 1];
        let currentUserId = null;
        let currentUserRole = null;

        // --- Ambil data user login ---
        axios.get(`${API_BASE_URL}/user`, {
            headers: { Authorization: `Bearer ${token}` }
        })
            .then(res => {
                currentUserId = res.data.id;
                currentUserRole = res.data.role;
                loadMovieDetails();
            })
            .catch(() => {
                localStorage.removeItem('auth_token');
                window.location.href = '/login';
            });

        // --- Fetch movie details ---
        function loadMovieDetails() {
            axios.get(`${API_BASE_URL}/movies/${movieId}`, {
                headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' }
            })
                .then(response => {
                    const movie = response.data;
                    document.getElementById('loading').classList.add('d-none');
                    document.getElementById('movie-detail').classList.remove('d-none');

                    document.getElementById('poster').src = movie.poster_path;
                    document.getElementById('title').innerText = movie.title;
                    document.getElementById('yearDirector').innerText = `${movie.release_year} • ${movie.director}`;
                    document.getElementById('description').innerText = movie.description;
                    document.getElementById('genres').innerHTML = movie.genres.map(g => `<span class="badge bg-primary me-1">${g.name}</span>`).join('');
                    document.getElementById('rating').innerText = '★'.repeat(movie.average_rating) + '☆'.repeat(5 - movie.average_rating);

                    // tampilkan tombol edit/delete movie hanya untuk admin
                    const movieActionDiv = document.getElementById('movie-actions');
                    if (currentUserRole === 'admin') {
                        movieActionDiv.innerHTML = `
                    <button id="editMovieBtn" class="btn btn-warning btn-sm">✏️ Edit Movie</button>
                    <button id="deleteMovieBtn" class="btn btn-danger btn-sm">Delete Movie</button>
                `;
                        document.getElementById('editMovieBtn').onclick = () => editMovie(movie.id);
                        document.getElementById('deleteMovieBtn').onclick = () => deleteMovie(movie.id);
                    } else {
                        movieActionDiv.innerHTML = `<p class="text-muted small">Only admins can manage movies.</p>`;
                    }

                    const container = document.getElementById('reviewList');
                    if (movie.reviews && movie.reviews.length > 0) {
                        movie.reviews.forEach(r => {
                            const isOwner = r.user_id === currentUserId;
                            const reviewHtml = `
                        <div class="review-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6>${r.user.name} <small class="text-muted">(${r.rating}/5)</small></h6>
                                    <strong>${r.review_title}</strong>
                                    <p>${r.review_description}</p>
                                </div>
                                <div>
                                    ${isOwner || currentUserRole === 'admin' ? `
                                        <button class="btn btn-sm btn-warning" onclick="openEditReview(${r.id}, '${escapeQuotes(r.review_title)}', '${escapeQuotes(r.review_description)}', ${r.rating})">✏️ Edit</button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteReview(${r.id})">🗑️ Delete</button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>`;
                            container.insertAdjacentHTML('beforeend', reviewHtml);
                        });
                    } else {
                        document.getElementById('noReviews').classList.remove('d-none');
                    }
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('loading').innerHTML = `<p class="text-danger">Failed to load movie details.</p>`;
                });
        }

        // --- debug pake escape text untuk mencegah error di onclick ---
        function escapeQuotes(str) {
            return str ? str.replace(/'/g, "\\'").replace(/"/g, '&quot;') : '';
        }

        // ===== ADD REVIEW =====
        document.getElementById('addReviewForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                movie_id: movieId,
                review_title: document.getElementById('review_title').value,
                review_description: document.getElementById('review_description').value,
                rating: document.getElementById('rating_value').value
            };

            try {
                await axios.post(`${API_BASE_URL}/reviews`, payload, {
                    headers: { Authorization: `Bearer ${token}` }
                });
                alert('Review added successfully!');
                location.reload();
            } catch (err) {
                console.error(err);
                alert('Failed to add review.');
            }
        });

        // ===== EDIT REVIEW MODAL =====
        function openEditReview(id, title, description, rating) {
            document.getElementById('edit_review_id').value = id;
            document.getElementById('edit_review_title').value = title;
            document.getElementById('edit_review_description').value = description;
            document.getElementById('edit_rating_value').value = rating;

            const modal = new bootstrap.Modal(document.getElementById('editReviewModal'));
            modal.show();
        }

        document.getElementById('editReviewForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('edit_review_id').value;
            const payload = {
                review_title: document.getElementById('edit_review_title').value,
                review_description: document.getElementById('edit_review_description').value,
                rating: document.getElementById('edit_rating_value').value
            };

            try {
                await axios.put(`${API_BASE_URL}/reviews/${id}`, payload, {
                    headers: { Authorization: `Bearer ${token}` }
                });
                alert('Review updated successfully!');
                location.reload();
            } catch (err) {
                console.error(err);
                alert('Failed to update review.');
            }
        });

        // ===== DELETE REVIEW =====
        function deleteReview(id) {
            if (confirm('Are you sure you want to delete this review?')) {
                axios.delete(`${API_BASE_URL}/reviews/${id}`, {
                    headers: { Authorization: `Bearer ${token}` }
                }).then(() => {
                    alert('Review deleted!');
                    location.reload();
                }).catch(err => {
                    console.error(err);
                    alert('Failed to delete review.');
                });
            }
        }

        // ===== Movie edit/delete =====
        function editMovie(id) {
            window.location.href = `/movies/edit/${id}`;
        }

        function deleteMovie(id) {
            if (confirm('Are you sure you want to delete this movie?')) {
                axios.delete(`${API_BASE_URL}/movies/${id}`, {
                    headers: { Authorization: `Bearer ${token}` }
                }).then(() => {
                    alert('Movie deleted!');
                    window.location.href = '/movies';
                }).catch(err => {
                    console.error(err);
                    alert('Failed to delete movie.');
                });
            }
        }
    </script>
</body>

</html>
