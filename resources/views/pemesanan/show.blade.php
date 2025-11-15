<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Order Details</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE 4 | Order Details" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="Order details page with comprehensive information" />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../../../dist/css/adminlte.css" />
    <style>
        .order-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        .info-card {
            border-left: 4px solid #007bff;
        }
        .payment-img {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .status-preparing {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-ready {
            background-color: #d4edda;
            color: #155724;
        }
        .status-delivered {
            background-color: #cce5ff;
            color: #004085;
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
            .payment-img {
                max-height: 150px !important;
            }
            .card-footer, .breadcrumb {
                display: none !important;
            }
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <div class="content-wrapper">
        <section class="content-header no-print">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Order Details</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pemesanan.index') }}">Orders</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary card-outline print-content">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-receipt"></i>
                                    Order #{{ $pemesanan->id }}
                                </h3>
                                <div class="card-tools">
                                    <span class="badge bg-{{ $pemesanan->status_masak == 'selesai' ? 'success' : 'warning' }} status-badge">
                                        {{ ucfirst($pemesanan->status_masak) }}
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card info-card mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Customer Information</h5>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <p><strong><i class="bi bi-person"></i> Name:</strong><br>
                                                        {{ $pemesanan->nama_pemesan }}</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p><strong><i class="bi bi-phone"></i> Phone:</strong><br>
                                                        {{ $pemesanan->no_hp }}</p>
                                                    </div>
                                                </div>
                                                <p><strong><i class="bi bi-clock"></i> Pickup Time:</strong><br>
                                                {{ \Carbon\Carbon::parse($pemesanan->waktu_ambil)->format('H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card info-card mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Order Summary</h5>
                                                <p><strong><i class="bi bi-credit-card"></i> Payment Method:</strong><br>
                                                {{ ucfirst($pemesanan->metode_pembayaran) }}</p>
                                                <p><strong><i class="bi bi-cash-stack"></i> Total Amount:</strong><br>
                                                Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <h4><i class="bi bi-image"></i> Payment Proof</h4>
                                        @if($pemesanan->gambar)
                                        <img src="{{ asset('storage/' . $pemesanan->gambar) }}" 
                                             alt="Payment Proof" 
                                             class="img-fluid payment-img"
                                             style="max-height: 300px">
                                        @else
                                        <p>No payment proof available</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <h4><i class="bi bi-list-ul"></i> Order Items</h4>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Menu</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($pemesanan->details as $detail)
                                                    <tr>
                                                        <td>{{ $detail->menu->name }}</td>
                                                        <td>{{ $detail->jumlah }}</td>
                                                        <td>Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                                                        <td>
                                                            <span class="badge status-badge 
                                                                @if($detail->status_masak == 'selesai') status-ready
                                                                @elseif($detail->status_masak == 'proses') status-preparing
                                                                @else status-delivered @endif">
                                                                {{ ucfirst($detail->status_masak) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="2">Total</th>
                                                        <th colspan="2">Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer no-print">
                                <a href="{{ route('pemesanan.index') }}" class="btn btn-default">
                                    <i class="bi bi-arrow-left"></i> Back to Orders
                                </a>
                                <div class="float-right">
                                    <button onclick="window.print()" class="btn btn-primary">
                                        <i class="bi bi-printer"></i> Print
                                    </button>
                                    <button class="btn btn-success ml-2">
                                        <i class="bi bi-check-circle"></i> Mark as Completed
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../../../dist/js/adminlte.min.js"></script>

<script>
    // Function to prepare and print content
    function printOrderDetails() {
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
                <title>Order #{{ $pemesanan->id }} Details</title>
                <style>
                    body { font-family: Arial, sans-serif; font-size: 12pt; margin: 0; padding: 20px; }
                    h1, h2, h3, h4 { color: #333; }
                    .card { border: 1px solid #ddd; border-radius: 4px; margin-bottom: 20px; }
                    .card-header { background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd; }
                    .card-body { padding: 15px; }
                    .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                    .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    .table th { background-color: #f2f2f2; }
                    .payment-img { max-height: 150px; border: 1px solid #ddd; }
                    .status-badge { padding: 3px 8px; border-radius: 3px; font-size: 0.8em; }
                    .status-ready { background-color: #d4edda; color: #155724; }
                    .status-preparing { background-color: #fff3cd; color: #856404; }
                    .status-delivered { background-color: #cce5ff; color: #004085; }
                    @page { size: auto; margin: 10mm; }
                </style>
            </head>
            <body>
                <h2>Order #{{ $pemesanan->id }} - {{ \Carbon\Carbon::parse($pemesanan->created_at)->format('d M Y H:i') }}</h2>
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

    // Attach print function to the print button
    document.querySelector('.btn-primary').addEventListener('click', printOrderDetails);
</script>
</body>
</html>