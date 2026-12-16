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
                            <li class="breadcrumb-item"><a href="{{ route('admin.teacher.index') }}">Data Guru</a></li>
                            <li class="breadcrumb-item active">Edit Guru</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Guru</h4>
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
                        <h4 class="card-title">Form Edit Guru</h4>
                        <p class="text-muted mb-0">Silakan perbarui informasi guru berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.teacher.update', $guru->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3 row">
                                <label for="user_id" class="col-sm-2 col-form-label text-end">Akun Pengguna</label>
                                <div class="col-sm-8">
                                    <select name="user_id" id="user_id"
                                        class="form-select @error('user_id') is-invalid @enderror">
                                        <option value="">-- Pilih Akun Guru --</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('user_id', $guru->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="nip" class="col-sm-2 col-form-label text-end">NIP</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nip') is-invalid @enderror"
                                        type="text" name="nip" id="nip"
                                        value="{{ old('nip', $guru->nip) }}" placeholder="Masukkan NIP">
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="nama" class="col-sm-2 col-form-label text-end">Nama Lengkap</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nama') is-invalid @enderror"
                                        type="text" name="nama" id="nama"
                                        value="{{ old('nama', $guru->nama) }}" placeholder="Masukkan nama lengkap">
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
                                    <!-- Foto saat ini -->
                                    @if ($guru->foto)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/foto-guru/' . $guru->foto) }}"
                                                alt="Foto {{ $guru->nama }}"
                                                class="rounded border"
                                                style="width: 120px; height: 120px; object-fit: cover;">
                                            <p class="text-muted mt-1 mb-0">Foto saat ini</p>
                                        </div>
                                    @else
                                        <p class="text-muted">Belum ada foto.</p>
                                    @endif

                                    <!-- Upload foto baru -->
                                    <input type="file"
                                        name="foto"
                                        id="foto"
                                        accept=".jpg,.jpeg,.png"
                                        class="form-control @error('foto') is-invalid @enderror">
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Kosongkan jika tidak ingin mengganti foto.
                                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                                    </small>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="jenis_kelamin" class="col-sm-2 col-form-label text-end">Jenis Kelamin</label>
                                <div class="col-sm-8">
                                    <select name="jenis_kelamin" id="jenis_kelamin"
                                        class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="no_telepon" class="col-sm-2 col-form-label text-end">No. Telepon</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('no_telepon') is-invalid @enderror"
                                        type="text" name="no_telepon" id="no_telepon"
                                        value="{{ old('no_telepon', $guru->no_telepon) }}" placeholder="Masukkan nomor telepon">
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3 row">
                                <label for="alamat" class="col-sm-2 col-form-label text-end">
                                    Alamat
                                </label>
                                <div class="col-sm-8">
                                    <textarea
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        name="alamat"
                                        id="alamat"
                                        rows="3"
                                        placeholder="Masukkan alamat lengkap">{{ old('alamat', $guru->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="status" class="col-sm-2 col-form-label text-end">Status</label>
                                <div class="col-sm-8">
                                    <select name="status" id="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="aktif" {{ old('status', $guru->status) == 'aktif' ? 'selected' : '' }}>
                                            Aktif
                                        </option>
                                        <option value="tidak aktif" {{ old('status', $guru->status) == 'tidak aktif' ? 'selected' : '' }}>
                                            Tidak Aktif
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.teacher.index') }}"class="btn btn-secondary">KEMBALI</a>
                                    <button type="reset" class="btn btn-warning">RESET</button>
                                    <button type="submit" class="btn btn-primary">PERBARUI</button>
                                </div>
                            </div>                        
                        </form>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div><!--end col-->
        </div><!--end row-->
    </div><!-- container -->

    <!--Start Rightbar-->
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