@extends('layouts.main')
@section('title', 'Disposisi Surat')
@section('description', 'Manajemen penerusan surat kepada staff')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('disposisi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="letter_id" value="{{ $letter->id }}">
            <div class="row">
                {{-- KOLOM KIRI: Informasi Surat --}}
                <div class="col-lg-4 col-md-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom-0 pt-4">
                            <h5 class="font-weight-bold text-primary"><i class="fas fa-info-circle mr-2"></i>Informasi Surat
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block text-uppercase font-weight-bold">Nomor Surat</small>
                                <p class="mb-0 text-dark font-weight-bold">{{ $letter->nomor_surat }}</p>
                            </div>
                            <hr class="my-2">
                            <div class="mb-3">
                                <small class="text-muted d-block text-uppercase font-weight-bold">Type Surat</small>
                                <p class="mb-0 text-dark badge bg-primary text-white">
                                    {{ $letter->is_undangan ? 'Undagan' : 'Surat' }}</p>
                            </div>
                            {{-- <div class="mb-3">
                                <small class="text-muted d-block text-uppercase font-weight-bold">Perihal</small>
                                <p class="mb-0 text-dark">{{ $letter->perihal }}</p>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block text-uppercase font-weight-bold">Tanggal Surat</small>
                                <p class="mb-0 text-dark">{{ \Carbon\Carbon::parse($letter->tanggal_surat)->format('d M Y') }}</p>
                            </div> --}}
                            <div class="row mb-4">
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase font-weight-bold">Prihal</small>
                                    <p class="small mb-0">
                                        {{ $letter->perihal }}</p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase font-weight-bold">Jam Masuk</small>
                                    <p class="small mb-0">
                                        {{ \Carbon\Carbon::parse($letter->tanggal_surat)->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase font-weight-bold">Tgl. Masuk</small>
                                    <p class="small mb-0">
                                        {{ \Carbon\Carbon::parse($letter->tanggal_masuk)->format('d M Y') }}</p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase font-weight-bold">Jam Masuk</small>
                                    <p class="small mb-0">{{ $letter->jam_masuk }}</p>
                                </div>
                            </div>

                            {{-- Section Undangan Khusus --}}
                            @if ($letter->is_undangan)
                                <div class="mt-4 p-3  shadow-sm rounded border  border-info" style="background: #b9dcf34f">
                                    <h6 class="text-info font-weight-bold small text-uppercase mb-2"><i
                                            class="fas fa-calendar-alt mr-1"></i> Detail Acara</h6>
                                    <p class="small mb-1"><strong>Waktu:</strong>
                                        {{ \Carbon\Carbon::parse($letter->tanggal_acara)->format('d M Y') }} |
                                        {{ $letter->jam_acara }}</p>
                                    <p class="small mb-0"><strong>Tempat:</strong> {{ $letter->tempat_acara }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: Form Disposisi --}}
                <div class="col-lg-8 col-md-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white pt-4 border-bottom-0">
                            <h5 class="card-title text-white mb-0"><i class="fas fa-paper-plane me-2"></i>Form Disposisi
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Pilih Penerima --}}
                                <div class="col-md-6 mb-4">
                                    <label class="font-weight-bold text-dark">Tujukan Kepada:</label>
                                    <div class="input-group mb-2">
                                        <input type="text" id="userSearch" class="form-control form-control-sm"
                                            placeholder="Cari nama staff...">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center my-3">
                                        <label class="mb-0  font-weight-bold text-dark">
                                            <input type="checkbox" id="checkAllUsers" class="mr-2">
                                            Pilih Semua
                                        </label>
                                        <small class="text-muted">
                                            Total: {{ $users->count() }} user
                                        </small>
                                    </div>
                                    <div class="list-group shadow-sm"
                                        style="max-height: 280px; overflow-y: auto; border: 1px solid #e9ecef;">
                                        @foreach ($users as $u)
                                            <label
                                                class="list-group-item list-group-item-action d-flex align-items-center py-2 px-3 border-0 border-bottom mb-0"
                                                style="cursor: pointer;">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="receiver_ids[]"
                                                        value="{{ $u->id }}"
                                                        class="custom-control-input user-checkbox"
                                                        id="user-{{ $u->id }}">
                                                    <span class="custom-control-label"></span>
                                                </div>
                                                <div>
                                                    <span
                                                        class="d-block font-weight-bold text-dark user-name">{{ $u->name }}</span>
                                                    {{-- <small class="badge bg-success border">{{ $u->role }}</small> --}}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('receiver_ids')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Instruksi --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-dark" for="catatan">Instruksi / Catatan
                                            Atasan:</label>
                                        <textarea name="catatan" id="catatan" class="form-control border-primary" rows="10"
                                            placeholder="Tuliskan instruksi pengerjaan atau pesan tambahan di sini..."></textarea>
                                        @error('catatan')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="card-footer bg-white py-3 border-top-0 d-flex justify-content-between align-items-center">
                            <p class="small text-muted mb-0"><i class="fas fa-info-circle"></i> Penerima akan menerima
                                notifikasi disposisi.</p>
                            <div>
                                <a href="{{ route('letters.show', $letter->id) }}"
                                    class="btn btn-light font-weight-bold mr-2">Batal</a>
                                <button type="submit" class="btn btn-primary px-4 font-weight-bold shadow-sm">Kirim
                                    Sekarang</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userSearch = document.getElementById('userSearch');
            const checkAll = document.getElementById('checkAllUsers');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            console.log(userCheckboxes);

            // CHECK / UNCHECK ALL
            checkAll.addEventListener('change', function() {
                userCheckboxes.forEach(cb => {
                    // hanya checkbox yang sedang terlihat (hasil search)
                    if (cb.closest('.list-group-item').style.display !== 'none') {
                        cb.checked = this.checked;
                    }
                });
            });

            // JIKA ADA YANG DICENTANG / DILEPAS MANUAL
            userCheckboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const visibleCheckboxes = [...userCheckboxes].filter(c =>
                        c.closest('.list-group-item').style.display !== 'none'
                    );

                    checkAll.checked = visibleCheckboxes.every(c => c.checked);
                });
            });

            userSearch.addEventListener('keyup', function() {
                const filter = this.value.toLowerCase();
                const items = document.querySelectorAll('.list-group-item');

                items.forEach(function(item) {
                    // Mengambil teks dari element .user-name
                    const userName = item.querySelector('.user-name').textContent.toLowerCase();

                    // Jika cocok, tampilkan dengan flex (sesuai class bootstrap)
                    // Jika tidak, sembunyikan sepenuhnya
                    if (userName.includes(filter)) {
                        item.setAttribute('style', 'display: flex !important');
                    } else {
                        item.setAttribute('style', 'display: none !important');
                    }
                });
            });
        });
    </script>

@endsection
@push('styles')
    <style>
         /* Custom Scrollbar */
        .list-group::-webkit-scrollbar {
            width: 5px;
        }

        .list-group::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .list-group::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
        }

        .custom-control-input:checked~.custom-control-label::before {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
@endpush
