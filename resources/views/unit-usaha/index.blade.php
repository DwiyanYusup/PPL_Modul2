@extends('layouts.app')

@section('title', 'Unit Usaha | Modul 2')
@section('page-heading', 'Pengelolaan Unit Usaha')

@section('content')
<div class="space-y-6">

    <!-- Page Introduction -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Daftar Unit Usaha
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola profil, kategori, dan divisi unit usaha.
            </p>
        </div>

        <a
            href="{{ route('unit-usaha.create') }}"
            class="rounded-lg bg-blue-900 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
            + Tambah Unit Usaha
        </a>
    </div>

    <!-- Summary -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Total Unit Usaha</p>
            <p id="total-unit" class="mt-2 text-3xl font-bold text-slate-900">-</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Status Data</p>
            <p id="data-status" class="mt-2 text-lg font-semibold text-slate-900">
                Memuat data...
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Sumber Data</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">
                Database Modul 2
            </p>
        </div>
    </div>

    <!-- Unit Business Table -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900">
                Data Unit Usaha
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar unit usaha yang terdaftar dalam sistem.
            </p>
        </div>

        <div id="loading-message" class="p-8 text-center text-sm text-slate-500">
            Sedang mengambil data unit usaha...
        </div>

        <div id="error-message"
             class="hidden p-8 text-center text-sm text-red-600">
        </div>

        <div id="empty-message"
             class="hidden p-8 text-center text-sm text-slate-500">
            Belum ada data unit usaha.
        </div>

        <div id="table-container" class="hidden overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Kode</th>
                        <th class="px-5 py-4 font-semibold">Nama Unit Usaha</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Divisi</th>
                    </tr>
                </thead>
                <tbody id="unit-table-body" class="divide-y divide-slate-100">
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const loading = document.getElementById('loading-message');
    const error = document.getElementById('error-message');
    const empty = document.getElementById('empty-message');
    const table = document.getElementById('table-container');
    const tbody = document.getElementById('unit-table-body');
    const total = document.getElementById('total-unit');
    const status = document.getElementById('data-status');

    try {
        const response = await fetch('/unit-usaha/data', {
    		headers: {
        		'Accept': 'application/json'
    		}
	});

        if (!response.ok) {
            throw new Error(`Gagal mengambil data (HTTP ${response.status})`);
        }

        const result = await response.json();
        const units = result.data;

        loading.classList.add('hidden');
        total.textContent = units.length;
        status.textContent = 'Terhubung';

        if (units.length === 0) {
            empty.classList.remove('hidden');
            return;
        }

        units.forEach(unit => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-slate-50';

            const values = [
                unit.kode_unik,
                unit.nama,
                unit.kategori?.nama ?? '-',
                unit.divisi?.nama ?? '-'
            ];

            values.forEach(value => {
                const cell = document.createElement('td');
                cell.className = 'px-5 py-4 text-slate-700';
                cell.textContent = value;
                row.appendChild(cell);
            });

            tbody.appendChild(row);
        });

        table.classList.remove('hidden');

    } catch (err) {
        loading.classList.add('hidden');
        status.textContent = 'Tidak terhubung';
        error.textContent = err.message;
        error.classList.remove('hidden');
    }
});
</script>
@endsection
