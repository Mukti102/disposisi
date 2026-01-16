@extends('layouts.main')
@section('title', 'Buat Surat Atau Undangan')
@section('description', 'Buat Surat Atau Undangan Anda Di sini')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Buat Surat / Undangan</h4>
            </div>

            <div class="card-body">
                <form enctype="multipart/form-data" action="{{ route('letters.store') }}" method="POST">
                    @csrf

                    {{-- Nomor Surat --}}
                    <x-form-input label="Nomor Surat" name="nomor_surat" required />

                    {{-- Tanggal & Jam Masuk --}}
                    <x-form-input type="date" label="Tanggal Masuk" name="tanggal_masuk" required />
                    <x-form-input type="time" label="Jam Masuk" name="jam_masuk" required />

                    {{-- Tanggal Surat --}}
                    <x-form-input type="date" label="Tanggal Surat" name="tanggal_surat" required />

                    {{-- Perihal --}}
                    <x-form-input label="Perihal" name="perihal" required />

                    {{-- undangan --}}
                    <x-form-input type="file" label="Upload File" name="document" required />

                    {{-- Is Undangan --}}
                    <div class="form-group mt-3">
                        <label>
                            <input type="checkbox" id="is_undangan" name="is_undangan" value="1">
                            Surat Undangan
                        </label>
                    </div>

                    {{-- FIELD UNDANGAN --}}
                    <div id="undangan-fields" style="display:none">
                        <x-form-input type="date" label="Tanggal Acara" name="tanggal_acara" />
                        <x-form-input type="time" label="Jam Acara" name="jam_acara" />
                        <x-form-input label="Tempat Acara" name="tempat_acara" />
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

{{-- SCRIPT --}}
<script>
    document.getElementById('is_undangan').addEventListener('change', function () {
        const undanganFields = document.getElementById('undangan-fields');
        if (this.checked) {
            undanganFields.style.display = 'block';
        } else {
            undanganFields.style.display = 'none';
        }
    });
</script>
@endsection
