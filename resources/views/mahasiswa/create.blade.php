
@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<style>
    :root {
        --cream: #faf6f0;
        --paper: #fffdf9;
        --pink: #b97878;
        --pink-soft: #efd5d2;
        --brown: #5d4b45;
        --muted: #9b8e88;
        --line: #eee3dc;
        --green: #dfe8dc;
        --green-text: #71806b;
    }

    .create-page {
        max-width: 980px;
        margin: auto;
        color: var(--brown);
    }

    /* HEADER */
    .create-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        padding: 26px 28px;
        border: 1px solid #f0e2da;
        border-radius: 27px;
        background:
            radial-gradient(circle at 92% 18%, #f1dada 0 9%, transparent 10%),
            radial-gradient(circle at 82% 85%, #e4e9df 0 7%, transparent 8%),
            linear-gradient(135deg, #fffaf5, #f7ece7);
        overflow: hidden;
        position: relative;
    }

    .create-hero::after {
        content: "♡";
        position: absolute;
        right: 25px;
        bottom: -30px;
        font-size: 105px;
        color: rgba(185,120,120,.08);
    }

    .eyebrow {
        margin: 0 0 7px;
        color: var(--pink);
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .create-hero h1 {
        margin: 0;
        font-size: 30px;
        letter-spacing: -.8px;
    }

    .create-hero p {
        margin: 8px 0 0;
        max-width: 580px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .back-btn {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 15px;
        border: 1px solid #eaded7;
        border-radius: 13px;
        background: rgba(255,253,249,.8);
        color: #796861;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .back-btn:hover {
        background: white;
        color: var(--pink);
    }

    .back-btn svg {
        width: 15px;
    }

    /* CARD */
    .form-card {
        border: 1px solid var(--line);
        border-radius: 25px;
        background: var(--paper);
        box-shadow: 0 15px 45px rgba(105,80,65,.07);
        overflow: hidden;
    }

    .form-top {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 25px;
        border-bottom: 1px solid var(--line);
    }

    .form-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink);
    }

    .form-icon svg {
        width: 20px;
    }

    .form-top h2 {
        margin: 0;
        font-size: 16px;
    }

    .form-top p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 10px;
    }

    .required {
        color: var(--pink);
    }

    /* FORM */
    form {
        padding: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px 18px;
    }

    .form-group {
        min-width: 0;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #695952;
        font-size: 11px;
        font-weight: 900;
    }

    .field {
        width: 100%;
        box-sizing: border-box;
        min-height: 43px;
        padding: 0 13px;
        border: 1px solid #eadfd8;
        border-radius: 12px;
        outline: none;
        background: #fcf8f4;
        color: #5d4b45;
        font-family: inherit;
        font-size: 12px;
        transition: .2s;
    }

    textarea.field {
        min-height: 105px;
        padding-top: 12px;
        resize: vertical;
    }

    .field::placeholder {
        color: #b4a8a2;
    }

    .field:focus {
        border-color: #d7aaaa;
        background: white;
        box-shadow: 0 0 0 4px rgba(232,183,183,.12);
    }

    .field.input-error {
        border-color: #d99191;
        background: #fff8f8;
    }

    .help {
        display: block;
        margin-top: 6px;
        color: #aaa09b;
        font-size: 9px;
    }

    .error {
        display: block;
        margin-top: 6px;
        color: #b85f5f;
        font-size: 10px;
        font-weight: 700;
    }

    /* BOTTOM */
    .form-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px dashed #eadfd8;
    }

    .note {
        color: #a0938d;
        font-size: 10px;
    }

    .actions {
        display: flex;
        gap: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 17px;
        border: 0;
        border-radius: 12px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        color: #796861;
        background: #f1e8e2;
    }

    .btn-save {
        color: white;
        background: #b97878;
        box-shadow: 0 8px 18px rgba(185,120,120,.22);
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-save:hover {
        background: #a96969;
        color: white;
    }

    .btn svg {
        width: 16px;
    }

    @media (max-width: 700px) {
        .create-hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .full-width {
            grid-column: auto;
        }

        .form-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .actions {
            width: 100%;
        }

        .actions .btn {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .create-hero,
        form {
            padding: 20px;
        }

        .create-hero h1 {
            font-size: 26px;
        }

        .form-top {
            padding: 19px;
        }
    }
</style>


<div class="create-page">

    {{-- HEADER --}}
    <div class="create-hero">

        <div>
            <p class="eyebrow">Data Mahasiswa · Formulir</p>

            <h1>Tambah Mahasiswa</h1>

            <p>
                Lengkapi informasi mahasiswa dengan benar.
                Data yang disimpan akan langsung masuk ke daftar mahasiswa.
            </p>
        </div>

        <a href="{{ route('mahasiswa.index') }}" class="back-btn">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>

            Kembali

        </a>

    </div>


    {{-- FORM CARD --}}
    <section class="form-card">

        <div class="form-top">

            <div class="form-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M19 8v6"/>
                    <path d="M16 11h6"/>

                </svg>

            </div>

            <div>
                <h2>Informasi Mahasiswa ✿</h2>

                <p>
                    Kolom bertanda <span class="required">*</span>
                    wajib diisi.
                </p>
            </div>

        </div>


        <form action="{{ route('mahasiswa.store') }}" method="POST">

            @csrf

            <div class="form-grid">

                {{-- NIM --}}
                <div class="form-group">

                    <label for="nim" class="form-label">
                        NIM <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nim"
                        name="nim"
                        value="{{ old('nim') }}"
                        class="field @error('nim') input-error @enderror"
                        placeholder="Contoh: 2024010001"
                        maxlength="20"
                        required
                    >

                    <span class="help">
                        Nomor identitas mahasiswa harus unik.
                    </span>

                    @error('nim')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>


                {{-- NAMA --}}
                <div class="form-group">

                    <label for="nama" class="form-label">
                        Nama Lengkap <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        class="field @error('nama') input-error @enderror"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        required
                    >

                    @error('nama')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>


                {{-- EMAIL --}}
                <div class="form-group">

                    <label for="email" class="form-label">
                        Email <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="field @error('email') input-error @enderror"
                        placeholder="nama@email.com"
                        maxlength="255"
                        required
                    >

                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>


                {{-- GENDER --}}
                <div class="form-group">

                    <label for="jenis_kelamin" class="form-label">
                        Jenis Kelamin <span class="required">*</span>
                    </label>

                    <select
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                        class="field @error('jenis_kelamin') input-error @enderror"
                        required
                    >

                        <option value="">
                            Pilih jenis kelamin
                        </option>

                        <option value="Laki-laki"
                            @selected(old('jenis_kelamin') === 'Laki-laki')>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            @selected(old('jenis_kelamin') === 'Perempuan')>
                            Perempuan
                        </option>

                    </select>

                    @error('jenis_kelamin')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>


                {{-- PROGRAM STUDI --}}
                <div class="form-group">

                    <label for="program_studi" class="form-label">
                        Program Studi <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="program_studi"
                        name="program_studi"
                        value="{{ old('program_studi') }}"
                        class="field @error('program_studi') input-error @enderror"
                        placeholder="Contoh: Sistem Informasi"
                        maxlength="255"
                        required
                    >

                    @error('program_studi')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>


                {{-- ANGKATAN --}}
                <div class="form-group">

                    <label for="angkatan" class="form-label">
                        Angkatan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="angkatan"
                        name="angkatan"
                        value="{{ old('angkatan') }}"
                        class="field @error('angkatan') input-error @enderror"
                        placeholder="Contoh: 2024"
                        maxlength="4"
                        inputmode="numeric"
                        required
                    >

                    @error('angkatan')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>


                {{-- ALAMAT --}}
                <div class="form-group full-width">

                    <label for="alamat" class="form-label">
                        Alamat
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        class="field @error('alamat') input-error @enderror"
                        placeholder="Masukkan alamat mahasiswa"
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>

            </div>


            {{-- ACTION --}}
            <div class="form-bottom">

                <span class="note">
                    ✦ Pastikan data sudah benar sebelum disimpan.
                </span>

                <div class="actions">

                    <a href="{{ route('mahasiswa.index') }}"
                       class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-save">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h8"/>

                        </svg>

                        Simpan Data

                    </button>

                </div>

            </div>

        </form>

    </section>

</div>

@endsection
```