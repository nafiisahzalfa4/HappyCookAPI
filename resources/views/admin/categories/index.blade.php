@extends('layouts.app')

@section('title', 'Kelola Kategori - HappyCook')

@section('content')
<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:25px;">
        <div>
            <h1>Kelola Kategori 🗂️</h1>
            <p class="muted">Atur kategori resep HappyCook.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert" style="background:#ffe5e5;color:#b42318;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card" style="padding:20px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;border-bottom:2px solid #eee;">
                    <th style="padding:13px;">Kategori</th>
                    <th style="padding:13px;">Slug</th>
                    <th style="padding:13px;">Jumlah Resep</th>
                    <th style="padding:13px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:13px;">
                            <strong>{{ $category->name }}</strong>
                        </td>

                        <td style="padding:13px;">
                            {{ $category->slug }}
                        </td>

                        <td style="padding:13px;">
                            {{ $category->recipes_count }}
                        </td>

                        <td style="padding:13px;">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="btn btn-secondary">
                                Edit
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn"
                                        style="background:#c0392b;"
                                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:25px;text-align:center;">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
