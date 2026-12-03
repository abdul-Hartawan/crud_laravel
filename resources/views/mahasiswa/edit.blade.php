@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Data Mahasiswa</p>
            <h1 class="page-title">Edit Mahasiswa</h1>
            <p class="page-description">
                Perbarui informasi mahasiswa yang dipilih.
            </p>
        </div>

        <a href="{{ route('mahasiswa.index') }}"
           class="button button-secondary">
            Kembali ke Daftar
        </a>
    </div>

    <section class="card form-card">
        <div class="form-header">
            <h2>Perbarui Informasi Mahasiswa</h2>
            <p>
                Silakan periksa kembali data sebelum menyimpan perubahan.
            </p>
        </div>

        <form action="{{ route('mahasiswa.update', $mahasiswa) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="nim" class="form-label">
                        NIM <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nim"
                        name="nim"
                        value="{{ old('nim', $mahasiswa->nim) }}"
                        class="form-control @error('nim') input-error @enderror"
                        placeholder="Contoh: 2024010001"
                        maxlength="20"
                        required
                    >

                    <span class="form-help">
                        NIM harus unik dan tidak boleh sama dengan mahasiswa
                        lain.
                    </span>

                    @error('nim')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama" class="form-label">
                        Nama Lengkap <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $mahasiswa->nama) }}"
                        class="form-control @error('nama') input-error @enderror"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        required
                    >

                    @error('nama')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">
                        Email <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $mahasiswa->email) }}"
                        class="form-control @error('email') input-error @enderror"
                        placeholder="nama@email.com"
                        maxlength="255"
                        required
                    >

                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_kelamin" class="form-label">
                        Jenis Kelamin <span class="required">*</span>
                    </label>

                    <select
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                        class="form-control @error('jenis_kelamin') input-error @enderror"
                        required
                    >
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki"
                            @selected(
                                old(
                                    'jenis_kelamin',
                                    $mahasiswa->jenis_kelamin
                                ) === 'Laki-laki'
                            )>
                            Laki-laki
                        </option>
                        <option value="Perempuan"
                            @selected(
                                old(
                                    'jenis_kelamin',
                                    $mahasiswa->jenis_kelamin
                                ) === 'Perempuan'
                            )>
                            Perempuan
                        </option>
                    </select>

                    @error('jenis_kelamin')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="program_studi" class="form-label">
                        Program Studi <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="program_studi"
                        name="program_studi"
                        value="{{ old(
                            'program_studi',
                            $mahasiswa->program_studi
                        ) }}"
                        class="form-control @error('program_studi') input-error @enderror"
                        placeholder="Contoh: Sistem Informasi"
                        maxlength="255"
                        required
                    >

                    @error('program_studi')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="angkatan" class="form-label">
                        Angkatan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="angkatan"
                        name="angkatan"
                        value="{{ old(
                            'angkatan',
                            $mahasiswa->angkatan
                        ) }}"
                        class="form-control @error('angkatan') input-error @enderror"
                        placeholder="Contoh: 2024"
                        maxlength="4"
                        inputmode="numeric"
                        required
                    >

                    @error('angkatan')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="alamat" class="form-label">
                        Alamat
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        class="form-control @error('alamat') input-error @enderror"
                        placeholder="Masukkan alamat mahasiswa"
                    >{{ old('alamat', $mahasiswa->alamat) }}</textarea>

                    @error('alamat')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('mahasiswa.index') }}"
                   class="button button-secondary">
                    Batal
                </a>

                <button type="submit" class="button button-primary">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"></path>
                        <path d="M17 21v-8H7v8"></path>
                        <path d="M7 3v5h8"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
@endsection