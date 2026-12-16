@extends('admin.layouts.app')
@section('content')
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#">Sistem Akademik</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.teacher.index') }}">Data Guru</a>
                            </li>
                            <li class="breadcrumb-item active">Tambah Guru</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Tambah Guru</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Tambah Guru</h4>
                        <p class="text-muted mb-0">
                            Lengkapi informasi akun dan data guru berikut.
                        </p>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.teacher.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- INFORMASI AKUN -->
                            <h5 class="mb-3 text-primary">Informasi Akun Login</h5>
                            <p class="text-muted">
                                NIP akan digunakan sebagai username untuk login ke sistem akademik.
                            </p>
                            <div class="mb-3 row">
                                <label for="email" class="col-sm-2 col-form-label text-end">
                                    Email
                                </label>
                                <div class="col-sm-8">
                                    <input type="email"
                                        name="email"
                                        id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}"
                                        placeholder="Masukkan email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="password" class="col-sm-2 col-form-label text-end">
                                    Password
                                </label>
                                <div class="col-sm-8">
                                    <input type="password"
                                        name="password"
                                        id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimal 8 karakter">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="password_confirmation"
                                    class="col-sm-2 col-form-label text-end">
                                    Konfirmasi Password
                                </label>
                                <div class="col-sm-8">
                                    <input type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        class="form-control"
                                        placeholder="Ulangi password">
                                </div>
                            </div>
                            <hr class="my-4">

                            <!-- INFORMASI GURU -->
                            <h5 class="mb-3 text-primary">Informasi Data Guru</h5>
                            <div class="mb-3 row">
                                <label for="nip" class="col-sm-2 col-form-label text-end">
                                    NIP
                                </label>
                                <div class="col-sm-8">
                                    <input type="text"
                                        name="nip"
                                        id="nip"
                                        class="form-control @error('nip') is-invalid @enderror"
                                        value="{{ old('nip') }}"
                                        placeholder="Masukkan NIP">
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="nama" class="col-sm-2 col-form-label text-end">
                                    Nama Lengkap
                                </label>
                                <div class="col-sm-8">
                                    <input type="text"
                                        name="nama"
                                        id="nama"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        value="{{ old('nama') }}"
                                        placeholder="Masukkan nama lengkap">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- FOTO GURU -->
                            <div class="mb-3 row">
                                <label for="foto" class="col-sm-2 col-form-label text-end">
                                    Foto Guru
                                </label>
                                <div class="col-sm-8">
                                    <input type="file"
                                        name="foto"
                                        id="foto"
                                        accept=".jpg,.jpeg,.png"
                                        class="form-control @error('foto') is-invalid @enderror">
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                                    </small>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="jenis_kelamin" class="col-sm-2 col-form-label text-end">
                                    Jenis Kelamin
                                </label>
                                <div class="col-sm-8">
                                    <select name="jenis_kelamin"
                                        id="jenis_kelamin"
                                        class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L"
                                            {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="P"
                                            {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="alamat" class="col-sm-2 col-form-label text-end">
                                    Alamat
                                </label>
                                <div class="col-sm-8">
                                    <textarea name="alamat"
                                        id="alamat"
                                        rows="3"
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="no_telepon" class="col-sm-2 col-form-label text-end">
                                    No. Telepon
                                </label>
                                <div class="col-sm-8">
                                    <input type="text"
                                        name="no_telepon"
                                        id="no_telepon"
                                        class="form-control @error('no_telepon') is-invalid @enderror"
                                        value="{{ old('no_telepon') }}"
                                        placeholder="Masukkan nomor telepon">
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="status" class="col-sm-2 col-form-label text-end">
                                    Status
                                </label>
                                <div class="col-sm-8">
                                    <select name="status"
                                        id="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="aktif"
                                            {{ old('status') == 'aktif' ? 'selected' : '' }}>
                                            Aktif
                                        </option>
                                        <option value="tidak aktif"
                                            {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>
                                            Tidak Aktif
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- TOMBOL -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.teacher.index') }}"
                                        class="btn btn-secondary">
                                        KEMBALI
                                    </a>
                                    <button type="reset" class="btn btn-warning">
                                        RESET
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        SIMPAN
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection