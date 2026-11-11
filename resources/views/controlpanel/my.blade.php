@include("controlpanel.components.header")
      <!-- Main Content -->
      <div class="main-content" style="min-height: 896px">
        <section class="section">
          <div class="section-header">
            <h1>My Favorites</h1>
          </div>
          <div class="section-body">
            <div class="row mt-4">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Favorite Movies</h4>
                  </div>
                  <div class="card-body">
                    @if (session('success'))
                      <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (count($favorites))
                      <div class="table-responsive">
                        <table class="table table-striped">
                          <thead>
                            <tr>
                              <th>Poster</th>
                              <th>Judul</th>
                              <th>Tahun</th>
                              <th>Aksi</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach ($favorites as $imdbID => $movie)
                              <tr>
                                <td>
                                  @if (!empty($movie['Poster']) && $movie['Poster'] !== 'N/A')
                                    <img src="{{ $movie['Poster'] }}" alt="Poster {{ $movie['Title'] }}" width="60" loading="lazy">
                                  @else
                                    Tidak ada poster
                                  @endif
                                </td>
                                <td><a href="{{ route('movies.show', $imdbID) }}">{{ $movie['Title'] }}</a></td>
                                <td>{{ $movie['Year'] ?? '-' }}</td>
                                <td>
                                  <form method="POST" action="{{ route('movies.favorites.destroy', $imdbID) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-heart-broken"></i> Hapus</button>
                                  </form>
                                </td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    @else
                      <div class="text-center py-5">
                        <i class="fas fa-heart-broken fa-3x text-muted mb-3 d-block"></i>
                        <h5 class="text-muted">Belum ada film favorit</h5>
                        <p class="text-muted">Cari film dan tambahkan ke favoritmu.</p>
                        <a href="{{ route('movies.index') }}" class="btn btn-primary mt-2">
                          <i class="fas fa-search"></i> Cari film
                        </a>
                      </div>
                    @endif
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
@include("controlpanel.components.footer")