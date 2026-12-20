
<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 20px; font-weight: 700; color: #52655c;">
            Dashboard SmartInventory F&B
        </h2>
    </x-slot>

    <div style="background-color: #f5f7f5; min-height: 100vh; padding: 40px 24px;">

        <div style="max-width: 1200px; margin: auto;">

            <p style="color: #545454; margin-bottom: 25px;">
                Selamat datang di Sistem Manajemen Inventaris Bahan Baku.
            </p>

            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 20px;
            ">

                <!-- Total Jenis Bahan -->
                <div style="
                    background-color: #e8eee9;
                    padding: 25px;
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                ">
                    <h3 style="color: #545454; font-size: 15px;">
                        Total Jenis Bahan
                    </h3>

                    <p style="
                        color: #52655c;
                        font-size: 32px;
                        font-weight: bold;
                        margin-top: 12px;
                    ">
                        {{ $totalIngredients }}
                    </p>

                    <p style="color: #777; font-size: 13px; margin-top: 8px;">
                        Jenis bahan terdaftar
                    </p>
                </div>

                <!-- Total Stok -->
                <div style="
                    background-color: #e5effa;
                    padding: 25px;
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                ">
                    <h3 style="color: #545454; font-size: 15px;">
                        Total Stok Tersedia
                    </h3>

                    <p style="
                        color: #52655c;
                        font-size: 32px;
                        font-weight: bold;
                        margin-top: 12px;
                    ">
                        {{ $totalStock }}
                    </p>

                    <p style="color: #777; font-size: 13px; margin-top: 8px;">
                        Total seluruh stok
                    </p>
                </div>

                <!-- Mendekati Kedaluwarsa -->
                <div style="
                    background-color: #fff0dc;
                    padding: 25px;
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                ">
                    <h3 style="color: #545454; font-size: 15px;">
                        Mendekati Kedaluwarsa
                    </h3>

                    <p style="
                        color: #d97706;
                        font-size: 32px;
                        font-weight: bold;
                        margin-top: 12px;
                    ">
                        {{ $nearExpiry }}
                    </p>

                    <p style="color: #777; font-size: 13px; margin-top: 8px;">
                        Batch dalam 3 hari
                    </p>
                </div>

                <!-- Stok Minimum -->
                <div style="
                    background-color: #fde8e8;
                    padding: 25px;
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                ">
                    <h3 style="color: #545454; font-size: 15px;">
                        Stok Minimum
                    </h3>

                    <p style="
                        color: #dc2626;
                        font-size: 32px;
                        font-weight: bold;
                        margin-top: 12px;
                    ">
                        {{ $lowStock }}
                    </p>

                    <p style="color: #777; font-size: 13px; margin-top: 8px;">
                        Bahan perlu ditambah
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
