
<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Data Stok Masuk
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 1200px; margin: auto;">

            <!-- Judul -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h1 style="font-size: 24px; font-weight: bold; color: #52655c;">
                        Daftar Stok Masuk
                    </h1>
                    <p style="color: #777; margin-top: 5px;">
                        Kelola persediaan dan tanggal kedaluwarsa bahan baku.
                    </p>
                </div>

                <a href="/batches/create"
                   style="background-color: #657a71; color: white; padding: 11px 18px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    + Tambah Stok Masuk
                </a>
            </div>

            <!-- Tabel Daftar Batch -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow-x: auto;">

                <h2 style="font-size: 18px; font-weight: bold; color: #52655c; margin-bottom: 15px;">
                    Daftar Batch Stok
                </h2>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #e8eee9; color: #52655c;">
                            <th style="padding: 12px;">No</th>
                            <th style="padding: 12px;">Nama Bahan</th>
                            <th style="padding: 12px;">Kode Batch</th>
                            <th style="padding: 12px;">Jumlah Awal</th>
                            <th style="padding: 12px;">Sisa Stok</th>
                            <th style="padding: 12px;">Tanggal Masuk</th>
                            <th style="padding: 12px;">Kedaluwarsa</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($batches as $batch)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">{{ $loop->iteration }}</td>
                            <td style="padding: 12px; font-weight: 600; color: #52655c;">
                                {{ $batch->ingredient->name }}
                            </td>
                            <td style="padding: 12px;">{{ $batch->batch_code }}</td>
                            <td style="padding: 12px;">{{ $batch->quantity_initial }}</td>
                            <td style="padding: 12px; font-weight: 600; color: #657a71;">
                                {{ $batch->quantity_remaining }}
                            </td>
                            <td style="padding: 12px;">{{ $batch->entry_date }}</td>
                            <td style="padding: 12px;">{{ $batch->expiry_date }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="padding: 20px; text-align: center; color: #777;">
                                Belum ada data stok masuk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Riwayat Transaksi -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-top: 25px; overflow-x: auto;">

                <h2 style="font-size: 18px; font-weight: bold; color: #52655c; margin-bottom: 15px;">
                    Riwayat Transaksi Stok Masuk
                </h2>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #e8eee9; color: #52655c;">
                            <th style="padding: 12px;">No</th>
                            <th style="padding: 12px;">Nama Bahan</th>
                            <th style="padding: 12px;">Jumlah Masuk</th>
                            <th style="padding: 12px;">Tanggal</th>
                            <th style="padding: 12px;">Dicatat Oleh</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($movements as $movement)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">{{ $loop->iteration }}</td>
                            <td style="padding: 12px;">
                                {{ $movement->ingredient->name }}
                            </td>
                            <td style="padding: 12px; font-weight: 600; color: #657a71;">
                                +{{ $movement->quantity }}
                            </td>
                            <td style="padding: 12px;">
                                {{ $movement->movement_date }}
                            </td>
                            <td style="padding: 12px;">
                                {{ $movement->user->name }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 20px; text-align: center; color: #777;">
                                Belum ada riwayat transaksi stok masuk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>