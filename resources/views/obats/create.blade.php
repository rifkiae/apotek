@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('obats.index') }}">Obat</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
@endsection

@section('styles')
    {{-- custom styles for this page (if needed) --}}
@endsection

@section('content')
    <div class="page-header">
        <h3 class="mb-0">Tambah Obat Baru</h3>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    @if ($errors->any())
                        <script>
                            let errorMessages = [];
                            @foreach ($errors->all() as $error)
                                errorMessages.push('{{ $error }}');
                            @endforeach
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Gagal!',
                                html: errorMessages.map(msg => '<div style="text-align: left; margin-top: 10px;">• ' + msg + '</div>').join(''),
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: 'OK'
                            });
                        </script>
                    @endif

                    @if (session('success'))
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Obat Berhasil Ditambahkan!',
                                text: '{{ session("success") }}',
                                confirmButtonColor: '#001aff',
                                confirmButtonText: 'Lanjutkan',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                timer: 2000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer)
                                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                                }
                            }).then((result) => {
                                if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                                    window.location.href = '{{ route("obats.index") }}';
                                }
                            });
                        </script>
                    @endif

                    <form action="{{ route('obats.store') }}" method="POST" id="formTambahObat">
                        @csrf

                        <div class="mb-3">
                            <label for="id_obat" class="form-label">Kode Obat</label>
                            <input type="text" class="form-control @error('id_obat') is-invalid @enderror" 
                                   id="id_obat" name="id_obat" required>
                            @error('id_obat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_obat" class="form-label">Nama Obat</label>
                            <input type="text" class="form-control @error('nama_obat') is-invalid @enderror" 
                                   id="nama_obat" name="nama_obat" required>
                            @error('nama_obat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenis" class="form-label">Jenis</label>
                            <input type="text" class="form-control @error('jenis') is-invalid @enderror" 
                                   id="jenis" name="jenis" placeholder="Tablet, Kapsul, Sirup, dll" required>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="satuan" class="form-label">Satuan</label>
                            <input type="text" class="form-control @error('satuan') is-invalid @enderror" 
                                   id="satuan" name="satuan" placeholder="Botol, Strip, Biji, dll" required>
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga_beli" class="form-label">Harga Beli</label>
                                    <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" 
                                           id="harga_beli" name="harga_beli" step="0.01" required>
                                    @error('harga_beli')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga_jual" class="form-label">Harga Jual</label>
                                    <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" 
                                           id="harga_jual" name="harga_jual" step="0.01" required>
                                    @error('harga_jual')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" 
                                   id="stok" name="stok" value="0" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_supplier" class="form-label">Supplier</label>
                            @if ($suppliers->count() === 0)
                                <div class="alert alert-warning" role="alert">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    <strong>Tidak ada supplier!</strong> 
                                    Silakan <a href="{{ route('suppliers.create') }}" class="alert-link">tambah supplier</a> terlebih dahulu.
                                </div>
                            @else
                                <select class="form-select @error('id_supplier') is-invalid @enderror" 
                                        id="id_supplier" name="id_supplier" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id_supplier }}" 
                                                {{ old('id_supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @error('id_supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn" @if ($suppliers->count() === 0) disabled @endif>
                                <i class="bi bi-check-lg"></i> Simpan
                            </button>
                            <a href="{{ route('obats.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-lg"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const form = document.getElementById('formTambahObat');
        
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const hargaBeli = parseFloat(document.getElementById('harga_beli').value) || 0;
                const hargaJual = parseFloat(document.getElementById('harga_jual').value) || 0;
                const supplier = document.getElementById('id_supplier')?.value;

                // Validasi harga jual lebih besar dari harga beli
                if (hargaJual <= hargaBeli && hargaBeli > 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Harga Tidak Valid!',
                        text: 'Harga jual harus lebih besar dari harga beli.',
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Validasi supplier dipilih
                if (!supplier) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Pilih Supplier!',
                        text: 'Silakan pilih supplier terlebih dahulu.',
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Jika validasi lolos, tampilkan konfirmasi
                Swal.fire({
                    icon: 'question',
                    title: 'Konfirmasi Tambah Obat',
                    text: 'Apakah data obat sudah benar?',
                    showCancelButton: true,
                    confirmButtonColor: '#001aff',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    </script>
@endsection
