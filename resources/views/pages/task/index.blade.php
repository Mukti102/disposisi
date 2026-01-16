@extends('layouts.main')
@section('title', 'List Tugas')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-round">
                <div class="card-header">
                    <div class="card-head-row">
                        <div class="card-title">Daftar Tugas</div>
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dispositions as $disposisi)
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
                                            @php
                                                $userPivot = $disposisi
                                                    ->users()
                                                    ->where('user_id', auth()->user()->id)
                                                    ->first();
                                                $isPending = $userPivot && $userPivot->pivot->done;
                                            @endphp
                                            @if (!$isPending)
                                                <span class="badge badge-warning">
                                                    Disposisi
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('list-task.detail', $disposisi) }}"
                                                    class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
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
@endsection
