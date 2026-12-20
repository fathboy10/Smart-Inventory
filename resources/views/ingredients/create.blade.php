<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 600; color: #52655c;">
            Tambah Bahan Baku
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">
        <div style="max-width: 700px; margin: auto;">

            <h1 style="font-size: 24px; font-weight: bold; color: #52655c; margin-bottom: 8px;">
                Tambah Bahan Baku
            </h1>

            <p style="color: #777; margin-bottom: 25px;">
                Masukkan informasi bahan baku yang akan dikelola.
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

                <form action="/ingredients" method="POST">
                    @csrf

                    <!-- Nama Bahan -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #52655c; margin-bottom: 8px;">
                            Nama Bahan
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Susu UHT Full cream"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; outline-color: #657a71;"
                        >
                    </div>

                    <!-- Kategori -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #52655c; margin-bottom: 8px;">
                            Kategori
                        </label>

                        <select
                            name="category_id"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; outline-color: #657a71; background-color: white;"
                        >
                            <option value="">Pilih Kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Satuan -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #52655c; margin-bottom: 8px;">
                            Satuan
                        </label>

                        <input
                            type="text"
                            name="unit"
                            value="{{ old('unit') }}"
                            placeholder="Contoh: Liter, Kg, Gram, Pcs"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; outline-color: #657a71;"
                        >
                    </div>

                    <!-- Stok Minimum -->
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 600; color: #52655c; margin-bottom: 8px;">
                            Stok Minimum
                        </label>

                        <input
                            type="number"
                            name="minimum_stock"
                            value="{{ old('minimum_stock', 0) }}"
                            min="0"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; outline-color: #657a71;"
                        >
                    </div>

                    <!-- Tombol -->
                    <div style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
                        <a href="/ingredients"
                           style="background-color: #e5e7eb; color: #545454; padding: 11px 18px; border-radius: 8px; text-decoration: none;">
                            Kembali
                        </a>

                        <button
                            type="submit"
                            style="background-color: #657a71; color: white; border: none; padding: 11px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Simpan Bahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>