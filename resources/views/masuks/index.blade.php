<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Manajemen Barang Masuk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE 4 | Manajemen Barang Masuk" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="Manajemen barang masuk sistem inventory" />
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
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
        color: var(--primary-color);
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

      .bg-warning {
        background-color: var(--warning-color) !important;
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
        display: flex;
        gap: 0.5rem;
      }

      .expiry-badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
      }

      .expiry-safe {
        background-color: #d1e7dd;
        color: #0f5132;
      }

      .expiry-warning {
        background-color: #fff3cd;
        color: #664d03;
      }

      .expiry-danger {
        background-color: #f8d7da;
        color: #842029;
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

        .action-buttons {
          flex-direction: column;
        }
      }

      /* Print-specific styles */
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
          padding: 20px;
        }
        .no-print {
          display: none !important;
        }
        .card-header {
          background-color: #f8f9fa !important;
          border-bottom: 1px solid #dee2e6 !important;
        }
        .table th {
          background-color: #f8f9fa !important;
        }
        .expiry-badge {
          border: 1px solid #dee2e6 !important;
        }
        .img-preview {
          max-height: 50px !important;
        }
        .breadcrumb, .card-footer, .pagination {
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
          
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            
            <li class="nav-item dropdown">
              <a class="nav-link" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-chat-text"></i>
                <span class="navbar-badge badge text-bg-danger">3</span>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!-- Messages dropdown content -->
              </div>
            </li>
            
            <li class="nav-item dropdown">
              <a class="nav-link" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-bell-fill"></i>
                <span class="navbar-badge badge text-bg-warning">15</span>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!-- Notifications dropdown content -->
              </div>
            </li>
            
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="../../../dist/assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow" alt="User Image" />
                <span class="d-none d-md-inline">Alexander Pierce</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!-- User menu dropdown content -->
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      
      <!-- Sidebar -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="../index.html" class="brand-link">
            <img src="../../../dist/assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">AdminLTE 4</span>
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
                <a href="{{ route('pemesanan.index') }}" class="nav-link">
                  <i class="nav-icon bi bi-cart"></i>
                  <p>Tabel Pemesanan</p>
                </a>
              </li>
              
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-box-seam"></i>
                  <p>
                    Manajemen Barang
                    <i class="nav-arrow bi bi-chevron-down"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview" style="display: block;">
                  <li class="nav-item">
                    <a href="{{ route('stok.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tabel Stok</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('masuks.index') }}" class="nav-link active">
                      <i class="nav-icon bi bi-circle-fill"></i>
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
                <h3 class="mb-0"><i class="bi bi-box-seam"></i> Manajemen Barang Masuk</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg"></i> Tambah Barang Masuk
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
                <div class="card mb-4 print-content">
                  <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-table"></i> Data Barang Masuk</h3>
                    <div class="card-tools">
                      <span class="badge bg-primary">Total: {{ $barangMasuks->total() }} Data</span>
                    </div>
                  </div>
                  
                  <div class="card-body">
                    <div class="no-print mb-3">
                      <button onclick="printContent()" class="btn btn-success">
                        <i class="bi bi-printer"></i> Cetak
                      </button>
                    </div>
                    <form method="GET" action="{{ route('masuks.index') }}" class="search-form no-print">
                      <input type="text" name="search" class="form-control" placeholder="Cari nama barang..." value="{{ request('search') }}">
                      <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                      </button>
                    </form>

                    <div class="table-responsive">
                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th style="width: 50px">No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Kadaluwarsa</th>
                            <th>Supplier</th>
                            <th>Keterangan</th>
                            <th>Gambar</th>
                            <th class="no-print" style="width: 120px">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($barangMasuks as $i => $masuk)
                          <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>
                              <strong>{{ $masuk->barang->nama_barang }}</strong>
                            </td>
                            <td>{{ $masuk->jumlah }}</td>
                            <td>{{ date('d/m/Y', strtotime($masuk->tgl_masuk)) }}</td>
                            <td>
                              @php
                                $expiryDate = \Carbon\Carbon::parse($masuk->tgl_kadaluwarsa);
                                $now = \Carbon\Carbon::now();
                                $diffInDays = $now->diffInDays($expiryDate, false);
                                
                                if($diffInDays > 30) {
                                  $badgeClass = 'expiry-safe';
                                } elseif($diffInDays > 0) {
                                  $badgeClass = 'expiry-warning';
                                } else {
                                  $badgeClass = 'expiry-danger';
                                }
                              @endphp
                              <span class="badge expiry-badge {{ $badgeClass }}">
                                {{ date('d/m/Y', strtotime($masuk->tgl_kadaluwarsa)) }}
                              </span>
                            </td>
                            <td>{{ $masuk->supplier }}</td>
                            <td>{{ Str::limit($masuk->keterangan, 30) }}</td>
                            <td class="text-center">
                              @if($masuk->gambar)
                                <a href="{{ asset('storage/' . $masuk->gambar) }}" target="_blank">
                                  <img src="{{ asset('storage/' . $masuk->gambar) }}" class="img-preview" alt="{{ $masuk->barang->nama_barang }}">
                                </a>
                              @else
                                <span class="text-muted">-</span>
                              @endif
                            </td>
                            <td class="action-buttons no-print">
                              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit-{{ $masuk->id }}">
                                <i class="bi bi-pencil"></i>
                              </button>
                              <form action="{{ route('masuks.destroy', $masuk->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                  <i class="bi bi-trash"></i>
                                </button>
                              </form>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    
                    @if($barangMasuks->hasPages())
                    <div class="mt-3 no-print">
                      <nav aria-label="Page navigation">
                        <ul class="pagination">
                          @if ($barangMasuks->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                          @else
                            <li class="page-item"><a class="page-link" href="{{ $barangMasuks->previousPageUrl() }}" rel="prev">Previous</a></li>
                          @endif

                          @foreach ($barangMasuks->getUrlRange(1, $barangMasuks->lastPage()) as $page => $url)
                            @if ($page == $barangMasuks->currentPage())
                              <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                            @else
                              <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                          @endforeach

                          @if ($barangMasuks->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $barangMasuks->nextPageUrl() }}" rel="next">Next</a></li>
                          @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                          @endif
                        </ul>
                      </nav>
                    </div>
                    @endif
                  </div>
                  
                  <div class="card-footer no-print">
                    <div class="float-right">
                      <small class="text-muted">Data terakhir diperbarui: {{ now()->format('d/m/Y H:i') }}</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      
      <!-- Footer -->
      <footer class="app-footer no-print">
        <div class="float-end d-none d-sm-inline">Versi 1.0</div>
        <strong>Copyright &copy; {{ date('Y') }} Sistem Inventory</strong> All rights reserved.
      </footer>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form action="{{ route('masuks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title" id="modalTambahLabel">Tambah Barang Masuk</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">Barang <span class="text-danger">*</span></label>
                    <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                      <option value="" disabled selected>-- Pilih Barang --</option>
                      @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                          {{ $barang->nama_barang }}
                        </option>
                      @endforeach
                    </select>
                    @error('barang_id')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" 
                      value="{{ old('jumlah') }}" placeholder="Masukkan Jumlah Barang" required>
                    @error('jumlah')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror" 
                      value="{{ old('supplier') }}" placeholder="Masukkan Nama Supplier" required>
                    @error('supplier')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_masuk" class="form-control @error('tgl_masuk') is-invalid @enderror"
                      value="{{ old('tgl_masuk', date('Y-m-d')) }}" required>
                    @error('tgl_masuk')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Tanggal Kadaluwarsa <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_kadaluwarsa" class="form-control @error('tgl_kadaluwarsa') is-invalid @enderror"
                      value="{{ old('tgl_kadaluwarsa') }}" required>
                    @error('tgl_kadaluwarsa')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                      rows="3" placeholder="Masukkan Keterangan Barang">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                      name="gambar" id="gambar" onchange="previewImage(event, 'previewImage')">
                    <div class="mt-2">
                      <img id="previewImage" src="#" alt="Preview Gambar" class="img-preview img-thumbnail" style="display: none;">
                    </div>
                    @error('gambar')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB.</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Edit Modals -->
    @foreach ($barangMasuks as $masuk)
    <div class="modal fade" id="modalEdit-{{ $masuk->id }}" tabindex="-1" aria-labelledby="modalEditLabel-{{ $masuk->id }}" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form action="{{ route('masuks.update', $masuk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header bg-warning text-white">
              <h5 class="modal-title" id="modalEditLabel-{{ $masuk->id }}">Edit Barang Masuk</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">Barang <span class="text-danger">*</span></label>
                    <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                      @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}" {{ $barang->id == $masuk->barang_id ? 'selected' : '' }}>
                          {{ $barang->nama_barang }}
                        </option>
                      @endforeach
                    </select>
                    @error('barang_id')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" 
                      value="{{ old('jumlah', $masuk->jumlah) }}" required>
                    @error('jumlah')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror" 
                      value="{{ old('supplier', $masuk->supplier) }}" required>
                    @error('supplier')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_masuk" class="form-control @error('tgl_masuk') is-invalid @enderror"
                      value="{{ old('tgl_masuk', $masuk->tgl_masuk) }}" required>
                    @error('tgl_masuk')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Tanggal Kadaluwarsa <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_kadaluwarsa" class="form-control @error('tgl_kadaluwarsa') is-invalid @enderror"
                      value="{{ old('tgl_kadaluwarsa', $masuk->tgl_kadaluwarsa) }}" required>
                    @error('tgl_kadaluwarsa')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                      rows="3">{{ old('keterangan', $masuk->keterangan) }}</textarea>
                    @error('keterangan')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    @if($masuk->gambar)
                      <div class="mb-2">
                        <img src="{{ asset('storage/' . $masuk->gambar) }}" alt="Current Image" class="img-thumbnail" width="100">
                      </div>
                    @endif
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                      name="gambar" id="gambar-edit-{{ $masuk->id }}" onchange="previewImage(event, 'previewImage-edit-{{ $masuk->id }}')">
                    <div class="mt-2">
                      <img id="previewImage-edit-{{ $masuk->id }}" src="#" alt="Preview Gambar" class="img-preview img-thumbnail" style="display: none;">
                    </div>
                    @error('gambar')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-warning text-white">Update Data</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @endforeach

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

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      });

      // Image preview function
      function previewImage(event, previewId) {
        const reader = new FileReader();
        const preview = document.getElementById(previewId);
        
        reader.onload = function() {
          preview.src = reader.result;
          preview.style.display = 'block';
        }
        
        if(event.target.files[0]) {
          reader.readAsDataURL(event.target.files[0]);
        }
      }

      // Print function
      function printContent() {
        // Clone the printable content
        const printContent = document.querySelector('.print-content').cloneNode(true);
        
        // Remove no-print elements from the clone
        const noPrintElements = printContent.querySelectorAll('.no-print');
        noPrintElements.forEach(el => el.remove());
        
        // Open print window
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Laporan Barang Masuk</title>
                <style>
                    body { font-family: Arial, sans-serif; font-size: 12pt; margin: 0; padding: 20px; }
                    h1, h2, h3, h4 { color: #333; }
                    .card { border: 1px solid #ddd; border-radius: 4px; margin-bottom: 20px; }
                    .card-header { background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd; }
                    .card-body { padding: 15px; }
                    .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                    .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    .table th { background-color: #f2f2f2; }
                    .img-preview { max-height: 50px; border: 1px solid #ddd; }
                    .expiry-badge { padding: 3px 8px; border-radius: 3px; font-size: 0.8em; border: 1px solid #ddd !important; }
                    .expiry-safe { background-color: #d1e7dd; color: #0f5132; }
                    .expiry-warning { background-color: #fff3cd; color: #664d03; }
                    .expiry-danger { background-color: #f8d7da; color: #842029; }
                    @page { size: auto; margin: 10mm; }
                    .text-center { text-align: center; }
                    .text-muted { color: #6c757d; }
                </style>
            </head>
            <body>
                <h2>Laporan Barang Masuk</h2>
                <p>Tanggal Cetak: ${new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</p>
                <hr>
        `);
        printWindow.document.write(printContent.innerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Wait for content to load then print
        printWindow.onload = function() {
          setTimeout(() => {
            printWindow.print();
            printWindow.close();
          }, 500);
        };
      }

      // Set today as default for date inputs
      document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tgl_masuk').value = today;
      });
    </script>
  </body>
</html>