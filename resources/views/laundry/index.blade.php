<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goklin Laundry - Freshness Made Easy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('style-laundry.css') }}?v={{ time() }}">
</head>
<body>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="text-primary fw-bold small text-uppercase mb-1">GOKLIN LAUNDRY</p>
                    <h1 class="hero-title">Laundry made <span>Easy</span></h1>
                    <p class="hero-subtitle">Effortless laundry, fresh clothes - delivered to your door. Ready to simplify your life?</p>
                    
                    <a href="#daftar-transaksi" class="btn-schedule">Lihat Daftar Transaksi</a>
                </div>
                
                <div class="col-lg-6 hero-image-container">
                    <img src="https://i.pinimg.com/1200x/04/12/a4/0412a4c21362eb9fec6d165dd64b612a.jpg" alt="Laundry Image" class="hero-img">
                    
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/soap-bubbles-5481335-4556447.png?f=webp" class="bubble-decoration bubble-1" width="100" style="top: 10%; right: -10%;">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/soap-bubbles-5481335-4556447.png?f=webp" class="bubble-decoration bubble-2" width="60" style="bottom: 10%; left: -10%;">
                </div>
            </div>
        </div>
    </section>

    <section class="crud-section" id="daftar-transaksi">
        <div class="container">
            
            <div class="text-center mb-5">
                <h2 class="section-title">Kelola Daftar Transaksi</h2>
                <p class="text-muted max-width: 600px; margin: 0 auto;">Pencatatan internal Goklin Laundry. Tambah, edit, dan hapus data pelanggan dengan cepat.</p>
            </div>

            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show mb-4 shadow-sm" style="border-radius: 15px;" role="alert">
                    <strong>Berhasil!</strong> {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card card-crud shadow border-0">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-4">
                        <h4 class="fw-bold m-0 text-dark">Daftar Transaksi Aktif</h4>
                        <button class="btn btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Transaksi Baru</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-laundry align-middle table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center" style="border-top-left-radius: 12px;">No Trx</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Layanan</th>
                                    <th class="text-center">Berat (Kg)</th>
                                    <th class="text-center" style="border-top-right-radius: 12px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_laundry as $row)
                                <tr>
                                    <td class="text-center"><span class="badge-no-trx">{{ $row->no_transaksi }}</span></td>
                                    <td class="fw-bold text-dark">{{ $row->nama_pelanggan }}</td>
                                    <td><span class="text-uppercase small fw-bold text-secondary">{{ $row->jenis_layanan }}</span></td>
                                    <td class="text-center">{{ $row->berat_kg }} Kg</td>
                                    <td class="text-center">
                                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3 me-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $row->id }}">Edit</button>
                                        <a href="/laundry/{{ $row->id }}/delete" class="btn btn-outline-danger btn-sm rounded-pill px-3 btn-hapus">Hapus</a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalEdit{{ $row->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 20px;">
                                            <form action="/laundry/{{ $row->id }}/update" method="POST">
                                                @csrf
                                                <div class="modal-header bg-teal text-white" style="border-radius: 20px 20px 0 0; background-color: #26a5b9;">
                                                    <h5 class="modal-title FW-BOLD">Edit Transaksi</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted smallfw-bold">No Transaksi</label>
                                                        <input type="text" class="form-control" value="{{ $row->no_transaksi }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Nama Pelanggan</label>
                                                        <input type="text" name="nama_pelanggan" class="form-control" value="{{ $row->nama_pelanggan }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Jenis Layanan</label>
                                                        <select name="jenis_layanan" class="form-select">
                                                            <option value="Cuci Kering" {{ $row->jenis_layanan == 'Cuci Kering' ? 'selected' : '' }}>Cuci Kering</option>
                                                            <option value="Cuci Setrika" {{ $row->jenis_layanan == 'Cuci Setrika' ? 'selected' : '' }}>Cuci Setrika</option>
                                                            <option value="Cuci Express" {{ $row->jenis_layanan == 'Cuci Express' ? 'selected' : '' }}>Cuci Express</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Berat (Kg)</label>
                                                        <input type="number" step="0.1" name="berat_kg" class="form-control" value="{{ $row->berat_kg }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 p-3 justify-content-center">
                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Update Data</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <p class="text-center mt-5 text-muted small">&copy; 2026 Goklin Laundry - Inspired by clean design</p>
        </div>
    </div>
</section>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <form action="/laundry/tambah" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white" style="border-radius: 20px 20px 0 0;">
                    <h5 class="modal-title fw-bold">Form Transaksi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">No Transaksi</label>
                        <input type="text" name="no_transaksi" class="form-control" placeholder="Contoh: TRX-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Jenis Layanan</label>
                        <select name="jenis_layanan" class="form-select">
                            <option value="Cuci Kering">Cuci Kering</option>
                            <option value="Cuci Setrika">Cuci Setrika</option>
                            <option value="Cuci Express">Cuci Express</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Berat (Kg)</label>
                        <input type="number" step="0.1" name="berat_kg" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-add rounded-pill px-4 shadow">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('script-laundry.js') }}"></script>

</body>
</html>