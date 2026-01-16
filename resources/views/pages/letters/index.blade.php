@extends('layouts.main')
@section('title', 'Surat Dan Undangan')
@section('description', 'Buat Surat Atau Undagan Anda Di sini')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-round">
                <div class="card-header mb-2">
                    <div class="card-head-row">
                        <div class="card-title">Daftar Surat Atau Undangan Ajuan</div>
                        <div class="card-tools">
                            <a href="{{ route('letters.create') }}" class="btn btn-label-info btn-round btn-sm">
                                <span class="btn-label"><i class="fa fa-plus"></i></span> Buat Surat
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Nomor</th>
                                    <th>Perihal</th>
                                    <th>Tipe</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($letters as $req)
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
                                                <span class="badge bg-info">
                                                    Surat
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($req->status == 'menunggu')
                                                <span class="badge badge-warning">
                                                    {{ ucfirst($req->status) }}
                                                </span>
                                            @elseif($req->status == 'disposisi')
                                                <span class="badge badge-primary">
                                                    {{ ucfirst($req->status) }}
                                                </span>
                                            @elseif($req->status == 'proses')
                                                <span class="badge badge-info">
                                                    {{ ucfirst($req->status) }}
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    {{ ucfirst($req->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">

                                                <a href="{{ route('letters.show', $req->id) }}" class="btn btn-sm btn-info">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('letters.edit', $req->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                    data-url="{{ route('letters.destroy', $req->id) }}"
                                                    data-name="{{ $req->name }}">

                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada data pengajuan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
