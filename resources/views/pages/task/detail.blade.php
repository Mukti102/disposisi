@extends('layouts.main')

@section('title', 'Detail Surat & Disposisi')

@section('content')
    <div class="container-fluid">
        <div class="row">
            {{-- SISI KIRI: Status & Quick Info --}}
            <div class="col-lg-4 col-md-5 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0 font-weight-bold"><i class="fas fa-info-circle me-2"></i>Status Disposisi</h5>
                    </div>
                    <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                        @php
                            $userPivot = $disposisi
                                ->users()
                                ->where('user_id', auth()->user()->id)
                                ->first();
                            $isPending = $userPivot && $userPivot->pivot->done;
                        @endphp
                        <div class="mb-4">
                            @if ($isPending !== 0)
                                <div class="icon-circle bg-warning text-white mb-3 shadow-sm mx-auto">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <h5 class="text-warning font-weight-bold">Perlu Tindakan</h5>
                                <p class="text-muted small">Segera tindak lanjuti surat ini dan tandai sebagai selesai.</p>
                            @else
                                <div class="icon-circle bg-success text-white mb-3 shadow-sm mx-auto">
                                    <i class="fas fa-check-double fa-2x"></i>
                                </div>
                                <h5 class="text-success font-weight-bold">Sudah Diselesaikan</h5>
                                <p class="text-muted small">Tugas untuk surat ini telah Anda selesaikan.</p>
                            @endif
                        </div>

                        <div class="w-100">
                            @if ($isPending !== 0)
                                <form action="{{ route('markdone', $disposisi->id) }}" method="POST" id="formMarkDone">
                                    @csrf
                                    @method('PUT')
                                    <button type="button"
                                        class="btn btn-success btn-block btn-lg shadow-sm font-weight-bold"
                                        onclick="confirmDone()">
                                        <i class="fas fa-check mr-2"></i> Tandai Selesai
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('letters.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SISI KANAN: Detail Data --}}
            <div class="col-lg-8 col-md-7 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h3 class="card-title">
                            Intruksi / Catatan
                        </h3>
                    </div>
                    <div class="card-body">
                        <p class="p-3 bg-soft-primary rounded italic">
                            "{{ $disposisi->catatan }}"
                        </p>
                    </div>
                </div>
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        {{-- Header Informasi --}}
                        <div class="p-4 border-bottom bg-light">
                            <div class="d-flex gap-2 align-items-center justify-content-between">
                                <span
                                    class="badge {{ $disposisi->letter->is_undangan ? 'badge-info' : 'badge-primary' }} p-2">
                                    {{ $disposisi->letter->is_undangan ? 'SURAT UNDANGAN' : 'SURAT BIASA' }}
                                </span>
                                <small class="text-muted font-italic">No: {{ $disposisi->letter->nomor_surat }}</small>
                            </div>
                        </div>

                        <div class="p-4">
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="text-muted small font-weight-bold text-uppercase">Dari</label>
                                    <p class="text-dark font-weight-500 mb-0"><i class="far fa-user me-2 text-primary"></i>
                                        {{ $disposisi->admin->name }}
                                    </p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="text-muted small font-weight-bold text-uppercase">Perihal</label>
                                    <p class="text-dark font-weight-500 mb-0"><i
                                            class="fas fa-file-powerpoint me-2 text-primary"></i>
                                        {{ $disposisi->letter->perihal }}
                                    </p>
                                </div>
                                <div class="p-4">
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <label class="text-muted small font-weight-bold text-uppercase">Tanggal </label>
                                            <p class="text-dark font-weight-500 mb-0"><i
                                                    class="far fa-calendar-alt me-2 text-primary"></i>
                                                {{ \Carbon\Carbon::parse($disposisi->letter->tanggal_masuk)->translatedFormat('d F Y') }}
                                            </p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label class="text-muted small font-weight-bold text-uppercase">Jam</label>
                                            <p class="text-dark font-weight-500 mb-0"><i
                                                    class="far fa-clock me-2 text-primary"></i>
                                                ({{ $disposisi->letter->jam_masuk }})</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <label class="text-muted small font-weight-bold text-uppercase">Nomor </label>
                                            <p class="text-dark font-weight-500 mb-0"><i
                                                    class="fas fa-genderless me-2 text-primary"></i>
                                                {{ $disposisi->letter->nomor_surat }}
                                            </p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label class="text-muted small font-weight-bold text-uppercase">Tanggal</label>
                                            <p class="text-dark font-weight-500 mb-0"><i
                                                    class="far fa-calendar-alt me-2 text-primary"></i>
                                                {{ \Carbon\Carbon::parse($disposisi->letter->tanggal_surat)->translatedFormat('d F Y') }}
                                        </div>
                                    </div>

                                    {{-- Section Undangan Khusus --}}
                                    @if ($disposisi->letter->is_undangan)
                                        <div class="mt-4 p-4 rounded bg-soft-info border shadow-md border-info">
                                            <h6 class="font-weight-bold text-info mb-3"><i
                                                    class="fas fa-calendar-star me-2"></i>Informasi Acara</h6>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted d-block">Tanggal</small>
                                                    <span
                                                        class="font-weight-bold">{{ \Carbon\Carbon::parse($disposisi->letter->tanggal_acara)->translatedFormat('d F Y') }}</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted d-block">Waktu</small>
                                                    <span
                                                        class="font-weight-bold">{{ $disposisi->letter->jam_acara }}</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted d-block">Tempat</small>
                                                    <span
                                                        class="font-weight-bold">{{ $disposisi->letter->tempat_acara }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-4 pt-4 border-top text-center">
                                        @if ($disposisi->letter->document)
                                            <a href="{{ asset('storage/' . $disposisi->letter->document) }}"
                                                target="_blank" class="btn btn-primary px-5 shadow-sm">
                                                <i class="fas fa-file-pdf me-2 text-white-50"></i> Lihat Dokumen Lampiran
                                            </a>
                                        @else
                                            <span class="text-muted italic"><i class="fas fa-exclamation-triangle me-2"></i>
                                                Dokumen
                                                digital tidak tersedia</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .bg-soft-primary {
                    background-color: #eef2ff;
                    color: #4338ca;
                    border: 1px solid #e0e7ff;
                }

                .italic {
            font-style: italic;
        }


                .icon-circle {
                    height: 80px;
                    width: 80px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .bg-soft-info {
                    background-color: #e3f2fd;
                }

                .font-weight-500 {
                    font-weight: 500;
                }

                .tracking-wider {
                    letter-spacing: 0.05em;
                }
            </style>

            {{-- SweetAlert2 Confirm --}}
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                function confirmDone() {
                    Swal.fire({
                        title: 'Konfirmasi Selesai?',
                        text: "Apakah Anda yakin tugas untuk surat ini sudah selesai dikerjakan?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Sudah Selesai!',
                        cancelButtonText: 'Batal',
                        borderRadius: '15px'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('formMarkDone').submit();
                        }
                    })
                }
            </script>
        @endsection
