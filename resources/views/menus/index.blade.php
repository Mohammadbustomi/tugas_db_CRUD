@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="fw-bold text-danger" style="font-family:'Baloo 2', cursive;">🍎 Daftar Menu</h3>
  <a href="{{ route('menus.create') }}" class="btn btn-lg" 
     style="background:linear-gradient(90deg, #ff5f6d, #ffc371); border:none; color:#fff; font-weight:600; box-shadow:0 4px 10px rgba(0,0,0,0.15);">
     + Tambah Menu
  </a>
</div>

<div class="table-responsive">
  <table class="table align-middle shadow-sm" style="background: #fff; border-radius: 12px; overflow:hidden;">
    <thead style="background:linear-gradient(90deg, #ff5f6d, #ffc371); color:white;">
      <tr>
        <th style="width:5%;">No</th>
        <th>Nama Menu</th>
        <th style="width:15%;">Foto</th>
        <th>Harga</th>
        <th style="width:20%;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($menus as $menu)
      <tr>
        <td class="fw-semibold text-center">{{ $loop->iteration }}</td>
        <td class="fw-semibold">{{ $menu->nama_menu }}</td>
        <td class="text-center">
          @if($menu->foto)
            <img src="{{ asset('storage/'.$menu->foto) }}" width="80" 
                 class="rounded shadow-sm border" 
                 style="border:2px solid #ffc371;">
          @else
            <small class="text-muted fst-italic">Tidak ada</small>
          @endif
        </td>
        <td class="fw-semibold text-success">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
        <td>
          <a href="{{ route('menus.edit', $menu->id) }}" 
             class="btn btn-warning btn-sm me-1" 
             style="font-weight:600; box-shadow:0 2px 6px rgba(0,0,0,0.15);">
             ✏️ Edit
          </a>
          <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" 
                class="d-inline" 
                onsubmit="return confirm('Yakin hapus menu ini? 🍏')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" 
                    style="font-weight:600; box-shadow:0 2px 6px rgba(0,0,0,0.15);">
              🗑️ Hapus
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="text-center text-muted py-4 fst-italic">Belum ada menu yang ditambahkan 🍎</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection