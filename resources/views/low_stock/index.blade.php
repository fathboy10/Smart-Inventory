<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Peringatan Stok Minimum
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 1100px; margin: auto;">

            <!-- Judul -->
            <h1 style="font-size: 24px; font-weight: bold; color: #52655c; margin-bottom: 8px;">
                Pemantauan Stok Minimum
            </h1>

            <p style="color: #777; margin-bottom: 25px;">
                Daftar bahan baku yang stoknya sudah mencapai atau berada di bawah batas minimum.
            </p>

            <!-- Tabel -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow-x: auto;">

                <table style="width: 100%; border-collapse: collapse; text-align: left;">

                    <thead>
                        <tr style="background-color: #fde8e8; color: #b91c1c;">
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Nama Bahan</th>
                            <th style="padding: 14px;">Stok Tersedia</th>
                            <th style="padding: 14px;">Stok Minimum</th>
                            <th style="padding: 14px;">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($ingredients as $ingredient)
                        <tr style="border-bottom: 1px solid #eee;">

                            <td style="padding: 14px;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding: 14px; font-weight: 600; color: #52655c;">
                                {{ $ingredient->name }}
                            </td>

                            <td style="padding: 14px;">
                                <span style="background-color: #fde8e8; color: #dc2626; padding: 6px 10px; border-radius: 6px; font-weight: 600;">
                                    {{ $ingredient->batches_sum_quantity_remaining ?? 0 }}
                                </span>
                            </td>

                            <td style="padding: 14px;">
                                {{ $ingredient->minimum_stock }}
                            </td>

                            <td style="padding: 14px;">
                                <span style="background-color: #fff0dc; color: #d97706; padding: 6px 10px; border-radius: 6px; font-size: 13px; font-weight: 600;">
                                    Perlu Ditambah
                                </span>
                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="5" style="padding: 25px; text-align: center; color: #657a71;">
                                Semua stok bahan baku dalam kondisi aman.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</x-app-layout>