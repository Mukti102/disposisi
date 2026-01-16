@extends('layouts.main')
@section('title', 'Update Surat Atau Undangan')
@section('description', 'Update Surat Atau Undangan Anda Di sini')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update Surat / Undangan</h4>
                </div>

                <div class="card-body">
                    <form enctype="multipart/form-data" action="{{ route('letters.update', $letter->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nomor Surat --}}
                        <x-form-input label="Nomor Surat" name="nomor_surat" :value="$letter->nomor_surat" required />

                        {{-- Tanggal & Jam Masuk --}}
                        <x-form-input type="date" label="Tanggal Masuk" :value="$letter->tanggal_masuk" name="tanggal_masuk"
                            required />
                        <x-form-input type="time" label="Jam Masuk" :value="$letter->jam_masuk" name="jam_masuk" required />

                        {{-- Tanggal Surat --}}
                        <x-form-input type="date" label="Tanggal Surat" :value="$letter->tanggal_surat" name="tanggal_surat"
                            required />

                        {{-- Perihal --}}
                        <x-form-input label="Perihal" name="perihal" :value="$letter->perihal" required />

                        {{-- undangan --}}
                        <x-form-input label="Upload File" type="file" name="document" :value="$letter->document" required />

                        {{-- Is Undangan --}}
                        <div class="form-group mt-3">
                            <label>
                                @php
                                    $isUndangan = $letter->is_undangan == 1 ? '1' : '0';
                                @endphp
                                <input type="checkbox" @checked($letter->is_undangan) id="is_undangan" name="is_undangan"
                                    value="{{ $isUndangan }}">
                                Surat Undangan
                            </label>
                        </div>

                        {{-- FIELD UNDANGAN --}}
                        <div id="undangan-fields" style="display:none">
                            <x-form-input type="date" label="Tanggal Acara" :value="$letter->tanggal_acara" name="tanggal_acara" />
                            <x-form-input type="time" label="Jam Acara" :value="$letter->jam_acara" name="jam_acara" />
                            <x-form-input label="Tempat Acara" :value="$letter->tempat_acara" name="tempat_acara" />
                        </div>

                        {{-- Submit --}}
                        <div class="mt-4">
                            <button class="btn btn-primary">
                                Simpan Surat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('is_undangan');
            const undanganFields = document.getElementById('undangan-fields');

            function toggleUndangan() {
                undanganFields.style.display = checkbox.checked ? 'block' : 'none';
            }

            toggleUndangan(); // ⬅️ PENTING saat page load
            checkbox.addEventListener('change', toggleUndangan);
        });
    </script>

@endsection
