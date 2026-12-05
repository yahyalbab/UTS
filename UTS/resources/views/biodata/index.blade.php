@extends('layouts.app')

@section('title', 'Daftar Biodata')
@section('subtitle', 'Daftar seluruh data biodata mahasiswa yang tersimpan.')

@section('actions')
    <a href="/biodata/create" class="btn">+ Tambah Data</a>
@endsection

@section('content')
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Program Studi</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($biodatas as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if ($b->foto)
                            <img src="{{ asset('storage/' . $b->foto) }}" alt="Foto {{ $b->nama_lengkap }}" class="thumb">
                        @else
                            <span class="thumb-empty">-</span>
                        @endif
                    </td>
                    <td class="nim">{{ $b->nim }}</td>
                    <td>{{ $b->nama_lengkap }}</td>
                    <td>{{ str_replace('_', ' ', $b->program_studi) }}</td>
                    <td>
                        <span class="badge {{ $b->jenis_kelamin == 'L' ? 'badge-l' : 'badge-p' }}">
                            {{ $b->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </td>
                    <td>{{ \Illuminate\Support\Carbon::parse($b->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $b->no_hp }}</td>
                    <td>{{ $b->alamat }}</td>
                    <td>
                        <div class="actions">
                            <a href="/biodata/{{ $b->id }}/edit" class="btn btn-sm">Edit</a>
                            <form method="POST" action="/biodata/{{ $b->id }}"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">
                        Belum ada data biodata. <a href="/biodata/create">Tambah data pertama</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
