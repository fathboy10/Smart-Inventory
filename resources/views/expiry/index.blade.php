<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Peringatan Kedaluwarsa
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 1200px; margin: auto;">

            <h1 style="font-size: 24px; font-weight: bold; color: #52655c; margin-bottom: 8px;">
                Pemantauan Kedaluwarsa
            </h1>

            <p style="color: #777; margin-bottom: 25px;">
                Pantau bahan baku yang mendekati atau sudah melewati tanggal kedaluwarsa.
            </p>

            <!-- Mendekati Kedaluwarsa -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 25px; overflow-x: auto;">

                <h2 style="font-size: 18px; font-weight: bold; color: #d97706; margin-bottom: 15px;">
                    Mendekati Kedaluwarsa (3 Hari)
                </h2>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #fff0dc; color: #b45309;">
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Nama Bahan</th>
                            <th style="padding: 14px;">Kode Batch</th>
                            <th style="padding: 14px;">Sisa Stok</th>
                            <th style="padding: 14px;">Tanggal Kedaluwarsa</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($nearExpiry as $batch)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 14px;">{{ $loop->iteration }}</td>
                            <td style="padding: 14px; font-weight: 600;">
                                {{ $batch->ingredient->name }}
                            </td>
                            <td style="padding: 14px;">{{ $batch->batch_code }}</td>
                            <td style="padding: 14px;">{{ $batch->quantity_remaining }}</td>
                            <td style="padding: 14px; color: #d97706; font-weight: 600;">
                                {{ $batch->expiry_date }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 20px; text-align: center; color: #777;">
                                Tidak ada bahan yang mendekati kedaluwarsa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Sudah Kedaluwarsa -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow-x: auto;">

                <h2 style="font-size: 18px; font-weight: bold; color: #dc2626; margin-bottom: 15px;">
                    Sudah Kedaluwarsa
                </h2>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #fde8e8; color: #b91c1c;">
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Nama Bahan</th>
                            <th style="padding: 14px;">Kode Batch</th>
                            <th style="padding: 14px;">Sisa Stok</th>
                            <th style="padding: 14px;">Tanggal Kedaluwarsa</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($expired as $batch)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 14px;">{{ $loop->iteration }}</td>
                            <td style="padding: 14px; font-weight: 600;">
                                {{ $batch->ingredient->name }}
                            </td>
                            <td style="padding: 14px;">{{ $batch->batch_code }}</td>
                            <td style="padding: 14px;">{{ $batch->quantity_remaining }}</td>
                            <td style="padding: 14px; color: #dc2626; font-weight: 600;">
                                {{ $batch->expiry_date }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 20px; text-align: center; color: #777;">
                                Tidak ada bahan yang sudah kedaluwarsa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>