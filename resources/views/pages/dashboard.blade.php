@extends('layouts.main')
@section('title', 'Dashboard')
@section('description', 'Selamat Datang kembali')

@section('content')
    <div class="row">
        @if (auth()->user()->role == 'admin')
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small"><i
                                        class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Total User</p>
                                    <h4 class="card-title">{{ $data['total_users'] }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small"><i
                                        class="fas fa-exclamation-circle"></i></div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Perlu Komfirmasi</p>
                                    <h4 class="card-title">{{ $data['requests']->count() }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small"><i class="fas fa-wallet"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Total Semua Surat Ajuan</p>
                                <h4 class="card-title">{{ $data['total_surat']->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (auth()->user()->role == 'admin')
            <div class="row">
                {{-- TABEL PENGADAAN (Dilihat Semua Role, tapi isinya disaring di Controller) --}}
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Surat Yang Belum Di Disposisi</div>
                                <div class="card-tools">
                                    <a href="{{ route('letters.index') }}" class="btn btn-label-info btn-round btn-sm">
                                        <span class="btn-label"><i class="fa fa-eye"></i></span> Lihat Semua
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table align-items-center mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Nomor Surat</th>
                                            <th>Perihal</th>
                                            <th>Tipe</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data['requests'] as $req)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $req->user->name }}</strong></td>
                                                <td>{{ $req->nomor_surat }}</td>
                                                <td>{{ $req->perihal }}</td>
                                                <td>
                                                    @if ($req->is_undangan == 1)
                                                        <span class="badge bg-success">
                                                            Undangan
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            Surat
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge badge-warning">
                                                        {{ ucfirst($req->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada data pengajuan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (auth()->user()->role == 'user')
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Tugas Yang Belum Di Tandai Selesai</div>
                                <div class="card-tools">
                                    <a href="{{ route('list-task') }}" class="btn btn-label-info btn-round btn-sm">
                                        <span class="btn-label"><i class="fa fa-eye"></i></span> Lihat Semua
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table align-items-center mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Admin</th>
                                            <th>Nomor Surat</th>
                                            <th>Tanggal Masuk</th>
                                            <th>Perihal</th>
                                            <th>Tipe</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data['dispositions'] as $disposisi)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $disposisi->admin->name }}</strong></td>
                                                <td>{{ $disposisi->letter->nomor_surat }}</td>
                                                <td>{{ $disposisi->letter->tanggal_masuk }}</td>
                                                <td>{{ $disposisi->letter->perihal }}</td>
                                                <td>
                                                    @if ($disposisi->letter->is_undangan == 1)
                                                        <span class="badge bg-success">
                                                            Undangan
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            Surat
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($disposisi->pivot->done)
                                                        <span class="badge badge-warning">
                                                            Disposisi
                                                        </span>
                                                    @else
                                                        <span class="badge badge-success">
                                                            Selesai
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada data pengajuan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
