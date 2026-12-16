@extends('admin.layouts.app')
@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Sistem Akademik</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.student.index') }}">Siswa</a></li>
                            <li class="breadcrumb-item active">Tambah Siswa</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Tambah Siswa</h4>
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!-- end page title end breadcrumb -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Tambah Siswa</h4>
                        <p class="text-muted mb-0">Silakan lengkapi informasi siswa berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.student.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <!-- AKUN LOGIN SISWA -->
                            <h5 class="mb-3 text-primary">Akun Login Siswa</h5>
                            <p class="text-muted">Informasi berikut digunakan siswa untuk masuk ke sistem akademik.</p>
                            <!-- Email -->
                            <div class="mb-3 row">
                                <label for="email" class="col-sm-2 col-form-label text-end">Email</label>
                                <div class="col-sm-8">
                                    <input
                                        class="form-control @error('email') is-invalid @enderror"
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email') }}"
                                        placeholder="Contoh: siswa@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3 row">
                                <label for="password" class="col-sm-2 col-form-label text-end">Password</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('password') is-invalid @enderror"
                                        type="password" name="password" id="password"
                                        placeholder="Minimal 8 karakter">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="mb-3 row">
                                <label for="password_confirmation" class="col-sm-2 col-form-label text-end">Konfirmasi Password</label>
                                <div class="col-sm-8">
                                    <input class="form-control"
                                        type="password" name="password_confirmation"
                                        id="password_confirmation"
                                        placeholder="Ulangi password">
                                </div>
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3 text-primary">Data Identitas Siswa</h5>
                            <!-- NIS -->
                            <div class="mb-3 row">
                                <label for="nis" class="col-sm-2 col-form-label text-end">NIS</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nis') is-invalid @enderror" type="text" name="nis" id="nis" value="{{ old('nis') }}" placeholder="Contoh: 2026001">
                                    @error('nis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- NISN -->
                            <div class="mb-3 row">
                                <label for="nisn" class="col-sm-2 col-form-label text-end">NISN</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nisn') is-invalid @enderror" type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" placeholder="Contoh: 0081234567">
                                    @error('nisn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nama -->
                            <div class="mb-3 row">
                                <label for="nama" class="col-sm-2 col-form-label text-end">Nama Lengkap</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nama') is-invalid @enderror" type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Contoh: Aurell">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Foto Siswa -->
                            <div class="mb-3 row">
                                <label for="foto" class="col-sm-2 col-form-label text-end">Foto Siswa</label>
                                <div class="col-sm-8">
                                    <input
                                        class="form-control @error('foto') is-invalid @enderror"
                                        type="file"
                                        name="foto"
                                        id="foto"
                                        accept=".jpg,.jpeg,.png">
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                                    </small>
                                </div>
                            </div>

                            <!-- Kelas -->
                            <div class="mb-3 row">
                                <label for="kelas_id" class="col-sm-2 col-form-label text-end">Kelas</label>
                                <div class="col-sm-8">
                                    <select name="kelas_id" id="kelas_id"
                                        class="form-select @error('kelas_id') is-invalid @enderror">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kelas_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-3 row">
                                <label for="jenis_kelamin" class="col-sm-2 col-form-label text-end">Jenis Kelamin</label>
                                <div class="col-sm-8">
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="mb-3 row">
                                <label for="tempat_lahir" class="col-sm-2 col-form-label text-end">Tempat Lahir</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('tempat_lahir') is-invalid @enderror" type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Semarang">
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-3 row">
                                <label for="tanggal_lahir" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('tanggal_lahir') is-invalid @enderror" type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3 row">
                                <label for="alamat" class="col-sm-2 col-form-label text-end">Alamat</label>
                                <div class="col-sm-8">
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat" id="alamat" rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- No Telepon -->
                            <div class="mb-3 row">
                                <label for="no_telepon" class="col-sm-2 col-form-label text-end">No. Telepon</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('no_telepon') is-invalid @enderror" type="text" name="no_telepon" id="no_telepon" maxlength="20" value="{{ old('no_telepon') }}" placeholder="Contoh: 081234567890">
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tahun Masuk -->
                            <div class="mb-3 row">
                                <label for="tahun_masuk" class="col-sm-2 col-form-label text-end">Tahun Masuk</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('tahun_masuk') is-invalid @enderror" type="number" name="tahun_masuk" id="tahun_masuk" min="1901" max="2155" value="{{ old('tahun_masuk', date('Y')) }}" placeholder="Contoh: 2026">
                                    @error('tahun_masuk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.student.index') }}" class="btn btn-secondary">KEMBALI</a>
                                    <button type="reset" class="btn btn-warning">RESET</button>
                                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                                </div>
                            </div>                        
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Start Rightbar/offcanvas-->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="Appearance" aria-labelledby="AppearanceLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="m-0 font-14" id="AppearanceLabel">Appearance</h5>
            <button type="button" class="btn-close text-reset p-0 m-0 align-self-center" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">  
            <h6>Account Settings</h6>
            <div class="p-2 text-start mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch1">
                    <label class="form-check-label" for="settings-switch1">Auto updates</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch2" checked>
                    <label class="form-check-label" for="settings-switch2">Location Permission</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="settings-switch3">
                    <label class="form-check-label" for="settings-switch3">Show offline Contacts</label>
                </div><!--end form-switch-->
            </div><!--end /div-->
            <h6>General Settings</h6>
            <div class="p-2 text-start mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch4">
                    <label class="form-check-label" for="settings-switch4">Show me Online</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch5" checked>
                    <label class="form-check-label" for="settings-switch5">Status visible to all</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="settings-switch6">
                    <label class="form-check-label" for="settings-switch6">Notifications Popup</label>
                </div><!--end form-switch-->
            </div><!--end /div-->               
        </div><!--end offcanvas-body-->
    </div>
    <!--end Rightbar/offcanvas-->
    <!--end Rightbar-->
@endsection