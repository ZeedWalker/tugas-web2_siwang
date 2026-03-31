<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">{{ $productName ?? 'Siwang' }}</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#tentang">Tentang Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#keunggulan">Keunggulan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-warning text-dark fw-bold px-3 ms-lg-3" href="#pesan">Pesan Sekarang</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
