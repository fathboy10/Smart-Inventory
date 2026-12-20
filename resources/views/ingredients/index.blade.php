
<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Data Bahan Baku
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 1100px; margin: auto;">

            <!-- Judul dan Tombol Tambah -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h1 style="font-size: 24px; font-weight: bold; color: #52655c;">
                        Daftar Bahan Baku
                    </h1>

                    <p style="color: #777; margin-top: 5px;">
                        Kelola data bahan baku dan stok minimum.
                    </p>
                </div>

                <a href="/ingredients/create"
                   style="background-color: #657a71; color: white; padding: 11px 18px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    + Tambah Bahan
                </a>
            </div>

            <!-- Tabel Bahan Baku -->
            <div style="background-color: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow-x: auto;">

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #e8eee9; color: #52655c;">
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Nama Bahan</th>
                            <th style="padding: 14px;">Kategori</th>
                            <th style="padding: 14px;">Satuan</th>
                            <th style="padding: 14px;">Stok Minimum</th>
                            <th style="padding: 14px; text-align: center;">Aksi</th>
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

                            <td style="padding: 14px; color: #666;">
                                {{ $ingredient->category->name }}
                            </td>

                            <td style="padding: 14px;">
                                {{ $ingredient->unit }}
                            </td>

                            <td style="padding: 14px;">
                                {{ $ingredient->minimum_stock }}
                            </td>

                            <td style="padding: 14px; text-align: center; white-space: nowrap;">

                                <a href="/ingredients/{{ $ingredient->id }}/edit"
                                   style="background-color: #e5effa; color: #2563a6; padding: 0; border-radius: 6px; text-decoration: none;
                                   display: inline-flex; width: 65px; height: 34px; align-items: center; justify-content: center; box-sizing: border-box;">
                                    Edit
                                </a>

                                <form action="/ingredients/{{ $ingredient->id }}" method="POST" style="display: inline; margin-left: 8px;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus bahan ini?')"
                                            style="background-color: #fde8e8; color: #dc2626; border: none; padding: 0; border-radius: 6px; cursor: pointer;
                                            display: inline-flex; width: 65px; height: 34px; align-items: center; justify-content: center; box-sizing: border-box;">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" style="padding: 25px; text-align: center; color: #777;">
                                Belum ada data bahan baku.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>