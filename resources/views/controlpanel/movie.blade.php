@include('controlpanel.components.header')
<div class="main-content" style="min-height: 896px">
  <section class="section">
    <div class="section-header d-flex justify-content-between align-items-center">
      <h1>Detail Film</h1>
      <a href="{{ route('movies.index') }}" class="btn btn-light" onclick="if (document.referrer && new URL(document.referrer).origin === window.location.origin) { history.back(); return false; }">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="section-body">
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 col-lg-3 text-center mb-4">
              @if (!empty($movie['Poster']) && $movie['Poster'] !== 'N/A')
                <img src="{{ $movie['Poster'] }}" alt="Poster {{ $movie['Title'] }}" class="img-fluid rounded" loading="lazy">
              @else
                <div class="text-muted py-5"><i class="fas fa-film fa-4x"></i><p>Tidak ada poster</p></div>
              @endif
            </div>
            <div class="col-md-8 col-lg-9">
              <h2>{{ $movie['Title'] ?? 'Judul tidak tersedia' }} <small class="text-muted">({{ $movie['Year'] ?? '-' }})</small></h2>
              <p class="text-muted">
                {{ $movie['Rated'] ?? 'Belum ada rating' }} &middot;
                {{ $movie['Released'] ?? '-' }} &middot;
                {{ $movie['Runtime'] ?? '-' }} &middot;
                {{ $movie['Genre'] ?? '-' }}
              </p>
              <h5>Sinopsis</h5>
              <p>{{ $movie['Plot'] ?? 'Sinopsis belum tersedia.' }}</p>

              <div class="row">
                <div class="col-sm-6">
                  <p><strong>Sutradara:</strong> {{ $movie['Director'] ?? '-' }}</p>
                  <p><strong>Penulis:</strong> {{ $movie['Writer'] ?? '-' }}</p>
                  <p><strong>Pemeran:</strong> {{ $movie['Actors'] ?? '-' }}</p>
                  <p><strong>Bahasa:</strong> {{ $movie['Language'] ?? '-' }}</p>
                </div>
                <div class="col-sm-6">
                  <p><strong>Negara:</strong> {{ $movie['Country'] ?? '-' }}</p>
                  <p><strong>Penghargaan:</strong> {{ $movie['Awards'] ?? '-' }}</p>
                  <p><strong>Box office:</strong> {{ $movie['BoxOffice'] ?? '-' }}</p>
                  <p><strong>IMDb:</strong> {{ $movie['imdbRating'] ?? 'N/A' }}/10</p>
                </div>
              </div>

              @if (!empty($movie['Ratings']))
                <h5>Rating lainnya</h5>
                <ul>
                  @foreach ($movie['Ratings'] as $rating)
                    <li>{{ $rating['Source'] ?? 'Sumber' }}: {{ $rating['Value'] ?? '-' }}</li>
                  @endforeach
                </ul>
              @endif

              @if ($isFavorite)
                <form method="POST" action="{{ route('movies.favorites.destroy', $movie['imdbID']) }}" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" type="submit"><i class="fas fa-heart-broken"></i> Hapus dari favorit</button>
                </form>
              @else
                <form method="POST" action="{{ route('movies.favorites.store', $movie['imdbID']) }}" class="d-inline">
                  @csrf
                  <button class="btn btn-primary" type="submit"><i class="fas fa-heart"></i> Tambah ke favorit</button>
                </form>
              @endif
              <a href="{{ route('movies.favorites') }}" class="btn btn-outline-primary">My Favorites</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@include('controlpanel.components.footer')
