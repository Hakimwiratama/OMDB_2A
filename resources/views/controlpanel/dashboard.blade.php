@include("controlpanel.components.header")

      <!-- Main Content -->
      <div class="main-content" style="min-height: 896px">
        <section class="section">
          <div class="section-header">
            <h1>Movies</h1>
          </div>
          <div class="section-body">
            @if (session('error'))
              <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <div class="row mt-4">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>All Movies</h4>
                  </div>
                  <div class="card-body">
                      <form id="movie-search-form" class="float-right">
                        <div class="input-group">
                          <input type="search" name="q" id="search-input" class="form-control" placeholder="Cari film..." minlength="2" maxlength="100" required>
                          <div class="input-group-append">
                            <button id="search-button" class="btn btn-primary" type="submit">
                              <i class="fas fa-search"></i> Cari
                            </button>
                          </div>
                        </div>
                      </form>
                      <div class="cleartix mb-3">
                      </div>
                </div>
                <p id="search-status" class="px-4" role="status" aria-live="polite"></p>
                <div class="table-responsive">
                    <table class="table table-striped" id="movie-table">
                      <thead>
                        <tr>
                          <th>Poster</th>
                          <th>Title</th>
                          <th>Year</th>
                          <th>Type</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody id="Movie-container">
                        <tr id="empty-row">
                          <td colspan="5" class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3 d-block"></i>
                            <span class="text-muted">"masukan kata kunci untuk mencari movies"</span>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer d-flex justify-content-between align-items-center">
                    <span id="search-page"></span>
                    <div>
                      <button id="previous-page" class="btn btn-outline-primary btn-sm" type="button" disabled>Sebelumnya</button>
                      <button id="next-page" class="btn btn-outline-primary btn-sm" type="button" disabled>Berikutnya</button>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
@include("controlpanel.components.footer")
<script src="{{ asset('assets/js/movie-search.js') }}"></script>