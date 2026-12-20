<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Data Stok Keluar
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 1200px; margin: auto;">

            <!-- Judul dan Tombol -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h1 style="font-size: 24px; font-weight: bold; color: #52655c;">
                        Riwayat Stok Keluar
                    </h1>

                    <p style="color: #777; margin-top: 5px;">
                        Pantau pengeluaran stok bahan baku menggunakan metode FIFO.
                    </p>
                </div>

                <a href="/stock-out/create"
                   style="background-color: #657a71; color: white; padding: 11px 18px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    + Tambah Stok Keluar
                </a>
            </div>

            <!-- Tabel Riwayat -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow-x: auto;">

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #e8eee9; color: #52655c;">
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Nama Bahan</th>
                            <th style="padding: 14px;">Kode Batch</th>
                            <th style="padding: 14px;">Jumlah Keluar</th>
                            <th style="padding: 14px;">Tanggal</th>
                            <th style="padding: 14px;">Dicatat Oleh</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($movements as $movement)
                        <tr style="border-bottom: 1px solid #eee;">

                            <td style="padding: 14px;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding: 14px; font-weight: 600; color: #52655c;">
                                {{ $movement->ingredient->name }}
                            </td>

                            <td style="padding: 14px;">
                                {{ $movement->batch->batch_code ?? '-' }}
                            </td>

                            <td style="padding: 14px;">
                                <span style="background-color: #fde8e8; color: #dc2626; padding: 6px 10px; border-radius: 6px; font-weight: 600;">
                                    -{{ $movement->quantity }}
                                </span>
                            </td>

                            <td style="padding: 14px;">
                                {{ $movement->movement_date }}
                            </td>

                            <td style="padding: 14px;">
                                {{ $movement->user->name }}
                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" style="padding: 25px; text-align: center; color: #777;">
                                Belum ada riwayat stok keluar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>