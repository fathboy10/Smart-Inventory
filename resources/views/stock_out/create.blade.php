<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Tambah Stok Keluar
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 700px; margin: auto;">

            <h1 style="font-size: 24px; font-weight: bold; color: #52655c; margin-bottom: 8px;">
                Form Stok Keluar
            </h1>

            <p style="color: #777; margin-bottom: 25px;">
                Catat penggunaan atau pengeluaran bahan baku dari gudang.
            </p>

            <div style="background-color: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">

                <!-- Pesan Validasi -->
                @if ($errors->any())
                    <div style="background-color: #fde8e8; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                        <ul style="padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/stock-out" method="POST">
                    @csrf

                    <!-- Pilih Bahan -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #52655c; margin-bottom: 8px;">
                            Bahan Baku
                        </label>

                        <select
                            name="ingredient_id"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; background-color: white;"
                        >
                            <option value="">Pilih Bahan</option>

                            @foreach ($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}"
                                    {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                                    {{ $ingredient->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jumlah Keluar -->
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 600; color: #52655c; margin-bottom: 8px;">
                            Jumlah Keluar
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            value="{{ old('quantity') }}"
                            min="1"
                            placeholder="Masukkan jumlah stok keluar"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px;"
                        >
                    </div>

                    <!-- Tombol -->
                    <div style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
                        <a href="/stock-out"
                           style="background-color: #e5e7eb; color: #545454; padding: 11px 18px; border-radius: 8px; text-decoration: none;">
                            Kembali
                        </a>

                        <button
                            type="submit"
                            style="background-color: #657a71; color: white; border: none; padding: 11px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Simpan Stok Keluar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>