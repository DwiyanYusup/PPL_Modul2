@extends('layouts.app')

@section('title', 'Tambah Unit Usaha | Modul 2')
@section('page-heading', 'Tambah Unit Usaha')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Tambah Unit Usaha
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Masukkan informasi unit usaha yang akan didaftarkan.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6">

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('unit-usaha.store') }}" method="POST"
              class="space-y-5">
            @csrf

            <div>
                <label for="nama" class="mb-2 block text-sm font-medium">
                    Nama Unit Usaha
                </label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    maxlength="150"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
                @error('nama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profil" class="mb-2 block text-sm font-medium">
                    Profil
                </label>
                <textarea
                    id="profil"
                    name="profil"
                    rows="4"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >{{ old('profil') }}</textarea>
                @error('profil')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kategori_id" class="mb-2 block text-sm font-medium">
                    Kategori
                </label>
                <select
                    id="kategori_id"
                    name="kategori_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
                    <option value="">Pilih kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option
                            value="{{ $kategori->id }}"
                            @selected(old('kategori_id') == $kategori->id)
                        >
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="divisi_id" class="mb-2 block text-sm font-medium">
                    Divisi
                </label>
                <select
                    id="divisi_id"
                    name="divisi_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
                    <option value="">Pilih divisi</option>
                    @foreach ($divisis as $divisi)
                        <option
                            value="{{ $divisi->id }}"
                            @selected(old('divisi_id') == $divisi->id)
                        >
                            {{ $divisi->nama }}
                        </option>
                    @endforeach
                </select>
                @error('divisi_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
                <a
                    href="{{ route('unit-usaha.index') }}"
                    class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-blue-900 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800"
                >
                    Simpan Unit Usaha
                </button>
            </div>
        </form>
    </div>
</div>
@endsection