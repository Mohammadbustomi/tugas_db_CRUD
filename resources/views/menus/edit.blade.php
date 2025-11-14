@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 700px;">
    <div class="card shadow-lg border-0" style="border-radius: 15px; overflow:hidden;">
        <div class="card-header text-white" 
             style="background:linear-gradient(90deg, #ff5f6d, #ffc371); font-family:'Baloo 2', cursive; font-size:1.3rem;">
            ✏️ Edit Menu
        </div>

        <div class="card-body p-4" style="background:rgba(255,255,255,0.95);">
            <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Nama Menu -->
                <div class="mb-3">
                    <label for="nama_menu" class="form-label fw-semibold text-danger">Nama Menu</label>
                    <input type="text" 
                           name="nama_menu" 
                           id="nama_menu" 
                           class="form-control border-2" 
                           style="border-color:#ff5f6d;" 
                           value="{{ old('nama_menu', $menu->nama_menu) }}" 
                           placeholder="Masukkan nama menu...">
                    @error('nama_menu')
                        <small class="text-danger fst-italic">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label for="harga" class="form-label fw-semibold text-danger">Harga</label>
                    <input type="number" 
                           name="harga" 
                           id="harga" 
                           class="form-control border-2" 
                           style="border-color:#ff5f6d;" 
                           value="{{ old('harga', $menu->harga) }}" 
                           placeholder="Masukkan harga...">
                    @error('harga')
                        <small class="text-danger fst-italic">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Foto -->
                <div class="mb-3">
                    <label for="foto" class="form-label fw-semibold text-danger">Foto</label><br>
                    @if($menu->foto)
                        <img src="{{ asset('storage/'.$menu->foto) }}" width="100" class="mb-3 rounded shadow-sm border" style="border:2px solid #ffc371;">
                    @endif
                    <input type="file" name="foto" id="foto" class="form-control border-2" style="border-color:#ff5f6d;">
                    @error('foto')
                        <small class="text-danger fst-italic">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('menus.index') }}" 
                       class="btn btn-secondary px-4" 
                       style="font-weight:600; border-radius:10px;">
                        ⬅️ Kembali
                    </a>

                    <button type="submit" 
                            class="btn px-4 text-white" 
                            style="background:linear-gradient(90deg, #ff5f6d, #ffc371); font-weight:600; border:none; border-radius:10px; box-shadow:0 3px 8px rgba(0,0,0,0.2);">
                        💾 Update Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection