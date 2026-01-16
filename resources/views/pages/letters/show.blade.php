@extends('layouts.main')
@section('title', 'Detail Surat')

@section('content')
    <div class="container-fluid">
        {{-- Header Page --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="font-weight-bold text-dark mb-1">Detail Dokumen</h4>
                <p class="text-muted small mb-0">Manajemen informasi surat dan riwayat disposisi</p>
            </div>
            <div>
                <a href="{{ route('letters.index') }}" class="btn btn-outline-secondary border-0 font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <a href="{{ route('letters.edit', $letter->id) }}" class="btn btn-warning px-4 shadow-sm font-weight-bold">
                    <i class="fas fa-edit mr-1"></i> Edit Data
                </a>
            </div>
        </div>

        <div class="row">
            {{-- KOLOM KIRI: Informasi Utama --}}
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <span
                                    class="badge {{ $letter->is_undangan ? 'badge-info' : 'badge-primary' }} px-3 py-2 mb-2">
                                    {{ $letter->is_undangan ? 'SURAT UNDANGAN' : 'SURAT BIASA' }}
                                </span>
                                <h3 class="font-weight-bold text-dark">{{ $letter->perihal }}</h3>
                                <p class="text-muted"><i class="fas fa-hashtag mr-1"></i> {{ $letter->nomor_surat }}</p>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-sm-6 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold mb-1">Tanggal Surat</label>
                                <p class="text-dark font-weight-bold">
                                    {{ \Carbon\Carbon::parse($letter->tanggal_surat)->format('d F Y') }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold mb-1">Diterima Pada</label>
                                <p class="text-dark font-weight-bold">
                                    {{ \Carbon\Carbon::parse($letter->tanggal_masuk)->format('d F Y') }}
                                    <span class="badge badge-light border ml-1">{{ $letter->jam_masuk }}</span>
                                </p>
                            </div>
                        </div>

                        {{-- Card Khusus Undangan --}}
                        @if ($letter->is_undangan)
                            <div class="bg-light rounded p-4 border-left border-info mt-3">
                                <h6 class="font-weight-bold text-info mb-3"><i class="fas fa-calendar-check mr-2"></i>AGENDA
                                    ACARA</h6>
                                <div class="row text-dark">
                                    <div class="col-md-4">
                                        <small class="d-block text-muted">Tanggal</small>
                                        <strong>{{ \Carbon\Carbon::parse($letter->tanggal_acara)->format('d M Y') }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="d-block text-muted">Waktu</small>
                                        <strong>{{ $letter->jam_acara }}</strong>
                                    </div>
                                    <div class="col-md-5">
                                        <small class="d-block text-muted">Tempat</small>
                                        <strong>{{ $letter->tempat_acara }}</strong>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- File Preview / Download Section --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex align-items-center justify-content-between py-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape bg-soft-success text-success rounded mr-3 p-3">
                                <i class="fas fa-file-pdf fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 font-weight-bold">Dokumen Lampiran</h6>
                                <small class="text-muted">Klik tombol untuk melihat isi file</small>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $letter->document) }}" target="_blank"
                            class="btn btn-success px-4 shadow-sm">
                            <i class="fas fa-eye mr-2"></i> Lihat Dokumen
                        </a>
                    </div>
                </div>
            </div>

            @if (auth()->user()->role == 'admin')
            
                        {{-- KOLOM KANAN: Disposisi & Track --}}
                        <div class="col-lg-5">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                                    <div class="d-flex">
                                        <h5 class="font-weight-bold text-dark mb-0">Status Disposisi</h5>
                                    </div>
                                </div>
                                <div class="card-body px-4 pb-4">
                                    @if ($letter->disposisi)
                                        <div class="mb-4">
                                            <label class="text-muted small text-uppercase font-weight-bold">Instruksi Atasan</label>
                                            <div class="p-3 bg-soft-primary rounded italic">
                                                "{{ $letter->disposisi->catatan ?? 'Tidak ada catatan spesifik.' }}"
                                            </div>
                                            <small class="text-muted mt-2 d-block">Dibuat oleh:
                                                <strong>{{ $letter->disposisi->admin->name ?? '-' }}</strong></small>
                                        </div>
            
                                        <label class="text-muted small text-uppercase font-weight-bold mb-3">Diteruskan Kepada</label>
                                        <div class="timeline-container">
                                            @if ($letter->disposisi->users->count())
                                                @foreach ($letter->disposisi->users as $user)
                                                    <div
                                                        class="d-flex align-items-center justify-content-between mb-3 p-2 rounded border-bottom-light">
                                                        <div class="d-flex gap-2 align-items-center">
                                                            <div
                                                                class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center mr-3 font-weight-bold text-primary">
                                                                {{ substr($user->name, 0, 1) }}
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0 text-sm font-weight-bold">{{ $user->name }}</h6>
                                                                <small
                                                                    class="badge badge-xs text-white bg-primary ">{{ $user->role }}</small>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            @if ($user->pivot->done)
                                                                <span class="badge badge-pill badge-success"><i
                                                                        class="fas fa-check-circle mr-1"></i> Selesai</span>
                                                            @else
                                                                <span class="badge badge-pill badge-warning text-white"><i
                                                                        class="fas fa-clock mr-1"></i> Proses</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="text-center py-4">
                                                    <i class="fas fa-user-slash text-muted fa-2x mb-2"></i>
                                                    <p class="text-muted small">Belum ada penerima.</p>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-center py-5 border rounded bg-light" style="border-style: dashed !important;">
                                            <i class="fas fa-paper-plane text-muted mb-3 fa-2x"></i>
                                            <h6 class="text-muted">Surat belum didisposisikan</h6>
                                            <a href="{{ route('disposisi.view', $letter->id) }}"
                                                class="btn btn-sm btn-primary mt-2">Buat Disposisi</a>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-footer text-end my-2">
                                    <a href="{{ route('disposisi.view', $letter->id) }}" class="btn btn-md rounded badge bg-danger">
                                        Set Ulang
                                    </a>
                                </div>
            
                            </div>
                        </div>
                
            @endif
        </div>
    </div>


@endsection
    <style>
        /* Custom Styling for Professional Look */
        .bg-soft-primary {
            background-color: #eef2ff;
            color: #4338ca;
            border: 1px solid #e0e7ff;
        }

        .bg-soft-success {
            background-color: #ecfdf5;
            color: #059669;
        }

        .avatar-sm {
            width: 35px;
            height: 35px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
        }

        .border-bottom-light {
            border-bottom: 1px solid #f1f5f9;
        }

        .italic {
            font-style: italic;
        }

        .text-sm {
            font-size: 0.9rem;
        }

        /* Effect Card */
        .card {
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        /* Custom Badge Pill */
        .badge-pill {
            padding-right: 0.8em;
            padding-left: 0.8em;
        }
    </style>
