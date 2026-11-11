"use strict";

(() => {
  const form = document.getElementById("movie-search-form");

  if (!form) {
    return;
  }

  const input = document.getElementById("search-input");
  const button = document.getElementById("search-button");
  const status = document.getElementById("search-status");
  const pageLabel = document.getElementById("search-page");
  const previousButton = document.getElementById("previous-page");
  const nextButton = document.getElementById("next-page");
  const results = document.getElementById("Movie-container");
  const savedSearch = sessionStorage.getItem("movie-search");
  let currentQuery = "";
  let currentPage = 1;
  let lastPage = 1;

  function showMessage(message) {
    results.replaceChildren();
    const row = document.createElement("tr");
    const cell = document.createElement("td");
    cell.colSpan = 5;
    cell.className = "text-center py-5";
    cell.textContent = message;
    row.appendChild(cell);
    results.appendChild(row);
  }

  function createCell(text) {
    const cell = document.createElement("td");
    cell.textContent = text;
    return cell;
  }

  function renderMovies(movies) {
    results.replaceChildren();

    if (movies.length === 0) {
      showMessage("Film tidak ditemukan.");
      return;
    }

    movies.forEach((movie) => {
      const row = document.createElement("tr");
      const posterCell = document.createElement("td");
      const posterUrl = movie.Poster;

      if (posterUrl && posterUrl !== "N/A" && posterUrl.startsWith("https://")) {
        const poster = document.createElement("img");
        poster.src = posterUrl;
        poster.alt = `Poster ${movie.Title}`;
        poster.loading = "lazy";
        poster.width = 60;
        posterCell.appendChild(poster);
      } else {
        posterCell.textContent = "Tidak ada poster";
      }

      row.appendChild(posterCell);
      row.appendChild(createCell(movie.Title || "-"));
      row.appendChild(createCell(movie.Year || "-"));
      row.appendChild(createCell(movie.Type || "-"));

      const actionCell = document.createElement("td");
      const link = document.createElement("a");
      link.href = `/movies/${encodeURIComponent(movie.imdbID)}`;
      link.className = "btn btn-sm btn-primary";
      link.innerHTML = '<i class="fas fa-info-circle"></i> Lihat detail';
      actionCell.appendChild(link);
      row.appendChild(actionCell);
      results.appendChild(row);
    });
  }

  async function searchMovies(query, page) {
    status.textContent = "Sedang mencari...";
    button.disabled = true;
    previousButton.disabled = true;
    nextButton.disabled = true;

    try {
      const params = new URLSearchParams({ q: query, page: String(page) });
      const response = await fetch(`/movies/search?${params.toString()}`, {
        headers: { Accept: "application/json" },
      });
      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || "Pencarian gagal. Coba lagi.");
      }

      renderMovies(data.movies || []);
      currentPage = page;
      sessionStorage.setItem("movie-search", JSON.stringify({ query, page }));
      lastPage = Math.max(1, Math.ceil(data.totalResults / 10));
      status.textContent = data.movies.length
        ? `${data.totalResults} hasil ditemukan.`
        : data.message || "Film tidak ditemukan.";
      pageLabel.textContent = data.movies.length
        ? `Halaman ${currentPage} dari ${lastPage}`
        : "";
      previousButton.disabled = currentPage <= 1;
      nextButton.disabled = currentPage >= lastPage;
    } catch (error) {
      showMessage(error.message || "Pencarian gagal. Coba lagi.");
      status.textContent = "";
      pageLabel.textContent = "";
    } finally {
      button.disabled = false;
    }
  }

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    currentQuery = input.value.trim();

    if (currentQuery.length < 2) {
      showMessage("Masukkan kata kunci minimal 2 karakter.");
      status.textContent = "";
      return;
    }

    searchMovies(currentQuery, 1);
  });

  previousButton.addEventListener("click", () => {
    if (currentPage > 1) {
      searchMovies(currentQuery, currentPage - 1);
    }
  });

  nextButton.addEventListener("click", () => {
    if (currentPage < lastPage) {
      searchMovies(currentQuery, currentPage + 1);
    }
  });

  if (savedSearch) {
    try {
      const { query, page } = JSON.parse(savedSearch);

      if (typeof query === "string" && query.length >= 2 && Number.isInteger(page) && page >= 1) {
        input.value = query;
        searchMovies(query, page);
      }
    } catch {
      sessionStorage.removeItem("movie-search");
    }
  }
})();
