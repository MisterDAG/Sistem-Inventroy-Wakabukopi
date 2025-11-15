<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Tabel Pemesanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE 4 | Tabel Pemesanan" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta name="keywords" content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../../dist/css/adminlte.css" />
    
    <style>
      :root {
        --primary-color: #4e73df;
        --success-color: #1cc88a;
        --info-color: #36b9cc;
        --warning-color: #f6c23e;
        --danger-color: #e74a3b;
        --secondary-color: #858796;
        --light-color: #f8f9fc;
      }

      .card {
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: none;
      }

      .card-header {
        background-color: var(--light-color);
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 1.35rem;
        border-radius: 0.35rem 0.35rem 0 0 !important;
      }

      .card-title {
        font-weight: 600;
        color: #4e73df;
        margin-bottom: 0;
      }

      .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #5a5c69;
      }

      .table th {
        background-color: var(--light-color);
        color: var(--secondary-color);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 0.75rem;
        vertical-align: middle;
      }

      .table td {
        padding: 0.75rem;
        vertical-align: middle;
        border-top: 1px solid #e3e6f0;
      }

      .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.05);
      }

      .badge {
        font-weight: 600;
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        border-radius: 0.25rem;
      }

      .bg-success {
        background-color: var(--success-color) !important;
      }

      .bg-danger {
        background-color: var(--danger-color) !important;
      }

      .btn {
        border-radius: 0.35rem;
        font-weight: 600;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        transition: all 0.15s ease;
      }

      .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
      }

      .btn-group .btn {
        margin-right: 0.25rem;
      }

      .form-control,
      .form-select {
        border-radius: 0.35rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        border: 1px solid #d1d3e2;
      }

      .form-control:focus,
      .form-select:focus {
        border-color: #bac8f3;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
      }

      .search-form {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        align-items: center;
      }

      .search-form input,
      .search-form select {
        flex: 1;
        max-width: 250px;
      }

      .img-preview {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 0.25rem;
        cursor: pointer;
        transition: transform 0.2s;
      }

      .img-preview:hover {
        transform: scale(1.5);
      }

      .action-buttons {
        margin-top: 1rem;
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
      }

      .status-dropdown {
        min-width: 120px;
        cursor: pointer;
      }

      @media (max-width: 768px) {
        .search-form {
          flex-direction: column;
          align-items: stretch;
        }

        .search-form input,
        .search-form select {
          max-width: 100%;
        }

        .table-responsive {
          overflow-x: auto;
        }
      }

      @media print {
        body * {
          visibility: hidden;
        }
        .print-content, .print-content * {
          visibility: visible;
        }
        .print-content {
          position: absolute;
          left: 0;
          top: 0;
          width: 100%;
        }
        .no-print {
          display: none !important;
        }
      }
    </style>
  </head>
  
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!-- Header -->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
          </ul>
        </div>
      </nav>
      
      <!-- Sidebar -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="../index.html" class="brand-link">
            <img src="../../../dist/assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
          </a>
        </div>
        
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-header">Tabel Manajemen</li>
              <li class="nav-item">
                <a href="{{ route('pemesanan.index') }}" class="nav-link active">
                  <i class="nav-icon bi bi-cart-check"></i>
                  <p>Tabel Pemesanan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam"></i>
                  <p>
                    Manajemen Barang
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('stok.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Stok</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('masuks.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Barang Masuk</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('keluars.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Barang Keluar</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('jenis.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Kategori Barang</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-menu-button-wide"></i>
                  <p>
                    Manajemen Menu
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('menu.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Menu</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('kategori.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Kategori Menu</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0"><i class="bi bi-cart-check"></i> Tabel Pemesanan</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <button onclick="printContent()" class="btn btn-success">
                    <i class="bi bi-printer"></i> Cetak
                  </button>
                </ol>
              </div>
            </div>
          </div>
        </div>
        
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-table"></i> Data Pemesanan</h3>
                  </div>
                  
                  <div class="card-body">
                    <form method="GET" action="{{ route('pemesanan.index') }}" class="search-form">
                      <input type="text" name="search" placeholder="Cari nama / nomor" value="{{ request('search') }}" class="form-control">
                      
                      <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="terima" {{ request('status') == 'terima' ? 'selected' : '' }}>Terima</option>
                        <option value="tolak" {{ request('status') == 'tolak' ? 'selected' : '' }}>Tolak</option>
                      </select>

                      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                    </form>

                    <div class="table-responsive">
                      <table class="table table-bordered table-hover" id="dataTable">
                        <thead>
                          <tr>
                            <th style="width: 50px">No</th>
                            <th>Nama Pemesan</th>
                            <th>No HP</th>
                            <th>Waktu Datang</th>
                            <th>Harga Total</th>
                            <th>Metode Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Status Menu</th>
                            <th>Bukti Pembayaran</th>
                            <th style="width: 100px">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($pemesanans as $i => $item)
                          <tr class="align-middle">
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $item->nama_pemesan }}</td>
                            <td>{{ $item->no_hp ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->waktu_ambil)->format('H:i') }}</td>
                            <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                           <td>
    {{ $item->metode_pembayaran === 'transfer' ? 'Transfer - ' . $item->nama_bank : 'QRIS' }}
</td>
                            <td>
  @if ($item->status == 'terima')
    <span class="badge bg-success">Diterima</span>
  @elseif ($item->status == 'tolak')
    <span class="badge bg-danger">Ditolak</span>
  @else
    <div class="btn-group">
      <form action="{{ route('pemesanan.updateStatus', $item->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="terima">
        <button type="submit" class="btn btn-success btn-sm">Terima</button>
      </form>
      <!-- Tombol tolak buka modal -->
      <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalTolak{{ $item->id }}">
        Tolak
      </button>
    </div>

    <!-- Modal Tolak -->
    <div class="modal fade" id="modalTolak{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('pemesanan.updateStatus', $item->id) }}" method="POST">
          @csrf
          @method('PATCH')
          <input type="hidden" name="status" value="tolak">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabel{{ $item->id }}">Alasan Penolakan</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label for="alasan_penolakan_{{ $item->id }}" class="form-label">Tulis alasan penolakan:</label>
                <textarea name="alasan_penolakan" id="alasan_penolakan_{{ $item->id }}" class="form-control" required></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-danger">Tolak Pesanan</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  @endif
</td>

                            <td>
                              <form action="{{ route('pemesanan.updateStatusMasak', $item->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <select name="status_masak" onchange="this.form.submit()" 
        class="form-select form-select-sm status-dropdown"
        {{ $item->status !== 'terima' ? 'disabled' : '' }}>
        <option value="pending" {{ $item->status_masak == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="proses" {{ $item->status_masak == 'proses' ? 'selected' : '' }}>Proses</option>
        <option value="selesai" {{ $item->status_masak == 'selesai' ? 'selected' : '' }}>Selesai</option>
    </select>
</form>

                            </td>
                            <td class="text-center">
                              @if($item->gambar)
                                <a href="{{ asset('storage/' . $item->gambar) }}" target="_blank">
                                  <img src="{{ asset('storage/' . $item->gambar) }}" class="img-preview" alt="Bukti Pembayaran">
                                </a>
                              @else
                                <span class="text-muted">-</span>
                              @endif
                            </td>
                            <td class="text-center">
                              <a href="{{ route('pemesanan.show', $item->id) }}" class="btn btn-info btn-sm" title="Detail">
                                <i class="bi bi-eye"></i>
                              </a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                  
                  <nav aria-label="Page navigation">
                    <ul class="pagination">
                        @if ($pemesanans->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $pemesanans->previousPageUrl() }}" rel="prev">Previous</a></li>
                        @endif

                        @foreach ($pemesanans->getUrlRange(1, $pemesanans->lastPage()) as $page => $url)
                            @if ($page == $pemesanans->currentPage())
                                <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        @if ($pemesanans->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $pemesanans->nextPageUrl() }}" rel="next">Next</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        @endif
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      
      <!-- Footer -->
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Versi 1.0</div>
        <strong>Copyright &copy; {{ date('Y') }} Sistem Pemesanan</strong> All rights reserved.
      </footer>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js" integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <script src="../../../dist/js/adminlte.js"></script>
    
    <script>
      // OverlayScrollbars Configuration
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }

        // Inisialisasi tooltip Bootstrap
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      });

      // Fungsi untuk mempersiapkan konten cetakan
      function preparePrintContent() {
        const table = document.querySelector('#dataTable');
        if (!table) {
          alert('Tabel tidak ditemukan!');
          return null;
        }

        const clone = table.cloneNode(true);
        
        // Hapus kolom aksi terakhir
        const actionColumns = clone.querySelectorAll('tr > td:last-child, tr > th:last-child');
        actionColumns.forEach(col => col.remove());

        // Hapus gambar bukti pembayaran
        const proofColumns = clone.querySelectorAll('tr > td:nth-last-child(2)');
        proofColumns.forEach(col => {
          col.innerHTML = col.textContent.trim() === '-' ? '-' : 'Ada Bukti';
        });

        return clone;
      }

      // Fungsi CETAK
      function printContent() {
        const element = preparePrintContent();
        if (!element) return;

        // Buat window baru untuk mencetak
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
          <!DOCTYPE html>
          <html>
            <head>
              <title>Cetak Laporan Pemesanan</title>
              <style>
                body { 
                  font-family: "Times New Roman", serif; 
                  font-size: 12pt; 
                  margin: 20px;
                }
                h2 { 
                  text-align: center; 
                  margin-bottom: 20px;
                }
                .date-info {
                  text-align: right;
                  margin-bottom: 20px;
                }
                table { 
                  width: 100%; 
                  border-collapse: collapse; 
                  margin-top: 10px;
                }
                th, td { 
                  border: 1px solid #333; 
                  padding: 8px; 
                  text-align: left; 
                }
                th { 
                  background-color: #f2f2f2; 
                }
                @page {
                  size: portrait;
                  margin: 10mm;
                }
              </style>
            </head>
            <body>
              <h2>Laporan Pemesanan</h2>
              <p class="date-info">Tanggal: ${new Date().toLocaleDateString()}</p>
        `);
        printWindow.document.write(element.outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Tunggu konten load sebelum cetak
        printWindow.onload = function() {
          setTimeout(() => {
            printWindow.print();
            printWindow.close();
          }, 200);
        };
      }

      // Status Masak Dropdown
      document.querySelectorAll('.status-masak-dropdown').forEach((select) => {
          select.addEventListener('change', async function () {
              const id = this.getAttribute('data-id');
              const status = this.value;

              try {
                  const response = await fetch(`/pemesanan/${id}/status-masak`, {
                      method: 'PATCH',
                      headers: {
                          'Content-Type': 'application/json',
                          'X-CSRF-TOKEN': '{{ csrf_token() }}',
                          'Accept': 'application/json'
                      },
                      body: JSON.stringify({ status_masak: status })
                  });

                  if (!response.ok) {
                      const errorText = await response.text();
                      throw new Error(`Server error: ${response.status} - ${errorText}`);
                  }

                  const data = await response.json();
                  if (data.success) {
                      alert('Status berhasil diubah!');
                  } else {
                      alert(`Error: ${data.message}`);
                  }
              } catch (error) {
                  console.error('Fetch error:', error);
                  alert('Terjadi kesalahan. Cek console atau coba lagi.');
              }
          });
      });
    </script>
  </body>
</html>