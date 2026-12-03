
@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<style>
    :root {
        --cream: #faf6f0;
        --paper: #fffdf9;
        --pink: #e8b7b7;
        --pink-dark: #b97878;
        --brown: #6f5a52;
        --soft: #f3e5dc;
        --sage: #dfe7dc;
        --text: #4f4541;
        --muted: #9b8e88;
        --line: #eee3dc;
    }

    .mahasiswa-page {
        padding: 8px 0 35px;
        color: var(--text);
    }

    /* HEADER */
    .hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        padding: 28px 30px;
        margin-bottom: 20px;
        border-radius: 28px;
        background:
            radial-gradient(circle at 90% 20%, #f0d5d5 0 10%, transparent 11%),
            radial-gradient(circle at 78% 80%, #e8dfd2 0 8%, transparent 9%),
            linear-gradient(135deg, #fffaf5, #f8ece7);
        border: 1px solid #f0e2da;
        position: relative;
        overflow: hidden;
    }

    .hero::after {
        content: "♡";
        position: absolute;
        right: 30px;
        bottom: -18px;
        font-size: 100px;
        color: rgba(185,120,120,.08);
        transform: rotate(-15deg);
    }

    .hero small {
        display: block;
        color: var(--pink-dark);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .hero h1 {
        margin: 0;
        font-size: 32px;
        letter-spacing: -1px;
        color: #5d4b45;
    }

    .hero p {
        margin: 8px 0 0;
        max-width: 560px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .add-btn {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 17px;
        border-radius: 14px;
        background: #b97878;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 9px 20px rgba(185,120,120,.25);
        transition: .2s;
    }

    .add-btn:hover {
        transform: translateY(-2px);
        background: #a96969;
        color: white;
    }

    .add-btn svg {
        width: 17px;
    }

    /* STATS */
    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 18px;
    }

    .stat {
        position: relative;
        padding: 19px;
        border-radius: 21px;
        border: 1px solid var(--line);
        background: var(--paper);
        overflow: hidden;
    }

    .stat:nth-child(2) {
        background: #fbf5ef;
    }

    .stat:nth-child(3) {
        background: #f4f6f0;
    }

    .stat::after {
        content: "✦";
        position: absolute;
        right: 17px;
        top: 13px;
        font-size: 24px;
        color: rgba(185,120,120,.25);
    }

    .stat-label {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
    }

    .stat-value {
        margin: 6px 0 0;
        color: #5d4b45;
        font-size: 27px;
        font-weight: 900;
    }

    /* MAIN CARD */
    .data-card {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(105,80,65,.07);
    }

    /* TOOLBAR */
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--line);
    }

    .toolbar h2 {
        margin: 0;
        color: #5d4b45;
        font-size: 17px;
    }

    .toolbar p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .search {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .search-box {
        position: relative;
    }

    .search-box svg {
        position: absolute;
        width: 16px;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #b8aaa3;
    }

    .search input {
        width: 300px;
        height: 40px;
        padding: 0 13px 0 38px;
        border: 1px solid #eadfd8;
        border-radius: 12px;
        background: #faf7f3;
        outline: none;
        color: var(--text);
        font-size: 12px;
    }

    .search input:focus {
        border-color: #d7aaaa;
        box-shadow: 0 0 0 4px rgba(232,183,183,.12);
    }

    .search button,
    .reset {
        height: 40px;
        padding: 0 15px;
        border: 0;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
    }

    .search button {
        background: #b97878;
        color: white;
    }

    .reset {
        display: flex;
        align-items: center;
        background: #f1e8e2;
        color: #796861;
    }

    /* TABLE */
    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    th {
        padding: 13px 20px;
        background: #fcf8f4;
        color: #aa9991;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: left;
    }

    td {
        padding: 15px 20px;
        border-top: 1px solid #f2e9e4;
        color: #6d605a;
        font-size: 12px;
    }

    tbody tr {
        transition: .2s;
    }

    tbody tr:hover {
        background: #fff8f5;
    }

    /* PROFILE */
    .profile {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .avatar {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #efd5d2;
        color: #9d6868;
        font-size: 11px;
        font-weight: 900;
    }

    .name {
        margin: 0;
        color: #554843;
        font-weight: 800;
    }

    .email {
        margin: 3px 0 0;
        color: #aaa09b;
        font-size: 10px;
    }

    /* BADGES */
    .badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
    }

    .nim {
        background: #f2e8df;
        color: #876f63;
    }

    .gender {
        background: #eee5ef;
        color: #806c82;
    }

    .prodi {
        background: #e7eee2;
        color: #71806b;
    }

    .year {
        color: #776760;
        font-weight: 800;
    }

    /* ACTION */
    .actions {
        display: flex;
        gap: 6px;
    }

    .action {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 10px;
        cursor: pointer;
        transition: .2s;
    }

    .action svg {
        width: 15px;
    }

    .edit {
        background: #f4e8df;
        color: #9a7562;
    }

    .delete {
        background: #f5e1e1;
        color: #ae6969;
    }

    .action:hover {
        transform: translateY(-2px);
    }

    /* PAGINATION */
    .pagination-wrap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 17px 20px;
        border-top: 1px solid var(--line);
    }

    .info {
        color: #a0938d;
        font-size: 10px;
    }

    .info strong {
        color: #776760;
    }

    .pagination {
        display: flex;
        gap: 5px;
    }

    .page {
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #eadfd8;
        border-radius: 9px;
        color: #8b7b73;
        background: #fff;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
    }

    .page.active {
        color: white;
        background: #b97878;
        border-color: #b97878;
    }

    .page.disabled {
        opacity: .4;
    }

    /* EMPTY */
    .empty {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        background: #f3e5dc;
        color: #b97878;
        font-size: 27px;
    }

    .empty h3 {
        margin: 15px 0 5px;
        color: #5d4b45;
        font-size: 17px;
    }

    .empty p {
        margin: 0 auto;
        max-width: 400px;
        color: #a0938d;
        font-size: 11px;
        line-height: 1.7;
    }

    /* RESPONSIVE */
    @media (max-width: 800px) {
        .hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .search {
            width: 100%;
        }

        .search-box {
            flex: 1;
        }

        .search input {
            width: 100%;
        }
    }

    @media (max-width: 520px) {
        .hero {
            padding: 23px;
        }

        .hero h1 {
            font-size: 27px;
        }

        .search {
            flex-direction: column;
            width: 100%;
        }

        .search-box,
        .search button,
        .reset {
            width: 100%;
        }

        .search input {
            width: 100%;
        }

        .pagination-wrap {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }
    }
</style>


<div class="mahasiswa-page">

    {{-- HERO --}}
    <div class="hero">
        <div>
            <small>♡ Administrasi Akademik</small>

            <h1>Data Mahasiswa</h1>

            <p>
                Kelola data mahasiswa dengan lebih mudah,
                rapi, dan menyenangkan dalam satu tempat.
            </p>
        </div>

        <a href="{{ route('mahasiswa.create') }}" class="add-btn">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Mahasiswa
        </a>
    </div>


    {{-- STATS --}}
    <div class="stats">

        <div class="stat">
            <p class="stat-label">Total Mahasiswa</p>
            <p class="stat-value">{{ $mahasiswas->total() }}</p>
        </div>

        <div class="stat">
            <p class="stat-label">Data Halaman Ini</p>
            <p class="stat-value">{{ $mahasiswas->count() }}</p>
        </div>

        <div class="stat">
            <p class="stat-label">Halaman</p>
            <p class="stat-value">{{ $mahasiswas->currentPage() }}</p>
        </div>

    </div>


    {{-- DATA --}}
    <section class="data-card">

        <div class="toolbar">

            <div>
                <h2>Daftar Mahasiswa ✿</h2>
                <p>Informasi mahasiswa yang terdaftar dalam sistem.</p>
            </div>

            <form action="{{ route('mahasiswa.index') }}"
                  method="GET"
                  class="search">

                <div class="search-box">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari mahasiswa..."
                    >

                </div>

                <button type="submit">
                    Cari
                </button>

                @if ($search !== '')
                    <a href="{{ route('mahasiswa.index') }}" class="reset">
                        Reset
                    </a>
                @endif

            </form>

        </div>


        @if ($mahasiswas->count() > 0)

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Gender</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach ($mahasiswas as $mahasiswa)

                        @php
                            $inisial = collect(
                                preg_split('/\s+/', trim($mahasiswa->nama))
                            )
                            ->filter()
                            ->take(2)
                            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                            ->implode('');
                        @endphp

                        <tr>

                            <td>
                                <div class="profile">

                                    <div class="avatar">
                                        {{ $inisial }}
                                    </div>

                                    <div>
                                        <p class="name">
                                            {{ $mahasiswa->nama }}
                                        </p>

                                        <p class="email">
                                            {{ $mahasiswa->email }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="badge nim">
                                    {{ $mahasiswa->nim }}
                                </span>
                            </td>

                            <td>
                                <span class="badge gender">
                                    {{ $mahasiswa->jenis_kelamin }}
                                </span>
                            </td>

                            <td>
                                <span class="badge prodi">
                                    {{ $mahasiswa->program_studi }}
                                </span>
                            </td>

                            <td>
                                <span class="year">
                                    {{ $mahasiswa->angkatan }}
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <a href="{{ route(
                                        'mahasiswa.edit',
                                        $mahasiswa
                                    ) }}"
                                       class="action edit"
                                       title="Edit">

                                        <svg viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>

                                        </svg>

                                    </a>


                                    <form action="{{ route(
                                        'mahasiswa.destroy',
                                        $mahasiswa
                                    ) }}"
                                          method="POST"
                                          onsubmit="return confirm(
                                            'Yakin ingin menghapus data mahasiswa ini?'
                                          )">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action delete"
                                                title="Hapus">

                                            <svg viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="2"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">

                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="M19 6l-1 14H6L5 6"/>
                                                <path d="M10 11v5"/>
                                                <path d="M14 11v5"/>

                                            </svg>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="pagination-wrap">

                <div class="info">
                    Menampilkan
                    <strong>{{ $mahasiswas->firstItem() }}</strong>
                    -
                    <strong>{{ $mahasiswas->lastItem() }}</strong>
                    dari
                    <strong>{{ $mahasiswas->total() }}</strong>
                    data
                </div>

                <div class="pagination">

                    @if ($mahasiswas->onFirstPage())
                        <span class="page disabled">‹</span>
                    @else
                        <a href="{{ $mahasiswas->previousPageUrl() }}"
                           class="page">
                            ‹
                        </a>
                    @endif


                    @foreach ($mahasiswas->getUrlRange(
                        max(1, $mahasiswas->currentPage() - 2),
                        min(
                            $mahasiswas->lastPage(),
                            $mahasiswas->currentPage() + 2
                        )
                    ) as $page => $url)

                        @if ($page == $mahasiswas->currentPage())

                            <span class="page active">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $url }}" class="page">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    @if ($mahasiswas->hasMorePages())

                        <a href="{{ $mahasiswas->nextPageUrl() }}"
                           class="page">
                            ›
                        </a>

                    @else

                        <span class="page disabled">
                            ›
                        </span>

                    @endif

                </div>

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="empty">

                <div class="empty-icon">
                    ♡
                </div>

                @if ($search !== '')

                    <h3>Oops, data tidak ditemukan ✦</h3>

                    <p>
                        Tidak ada mahasiswa yang cocok dengan pencarian
                        "<strong>{{ $search }}</strong>".
                    </p>

                @else

                    <h3>Belum ada mahasiswa ♡</h3>

                    <p>
                        Belum ada data mahasiswa yang tersimpan.
                        Yuk, tambahkan mahasiswa pertama!
                    </p>

                @endif

            </div>

        @endif

    </section>

</div>

@endsection
```