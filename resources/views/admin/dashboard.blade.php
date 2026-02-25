<!-- resources/views/admin/dashboard.blade.php (atau sesuai nama view Anda) -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pengaduan Sarana</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e6efff 100%);
            min-height: 100vh;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(to right, #2563eb, #3b82f6);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header {
            background: #f8fafc;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #334155;
        }

        .card-body {
            padding: 1.5rem;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: flex-end;
        }

        .form-group {
            flex: 1;
            min-width: 180px;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f1f5f9;
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status {
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-pending { background: #fef3c7; color: #92400e; }
        .status-proses  { background: #dbeafe; color: #1e40af; }
        .status-selesai { background: #d1fae5; color: #065f46; }

        .menu-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .menu-section ul {
            list-style: none;
        }

        .menu-section a {
            display: block;
            padding: 0.75rem 1rem;
            color: #2563eb;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .menu-section a:hover {
            background: #eff6ff;
        }

        .logout {
            color: #ef4444;
            font-weight: 500;
            text-decoration: none;
            margin-top: 1rem;
            display: inline-block;
        }

        .logout:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #64748b;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr {
                margin-bottom: 1.5rem;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
            }
            td {
                border: none;
                border-bottom: 1px solid #e2e8f0;
                position: relative;
                padding-left: 50%;
            }
            td:before {
                position: absolute;
                top: 1rem;
                left: 1rem;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: 600;
                color: #334155;
            }
            td:nth-of-type(1):before { content: "No"; }
            td:nth-of-type(2):before { content: "Judul"; }
            td:nth-of-type(3):before { content: "Pengirim"; }
            td:nth-of-type(4):before { content: "Kategori"; }
            td:nth-of-type(5):before { content: "Status"; }
            td:nth-of-type(6):before { content: "Tanggal"; }
            td:nth-of-type(7):before { content: "Aksi"; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Selamat datang kembali, {{ Auth::user()->name }} 👋</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Filter Aspirasi / Pengaduan</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="filter-form">
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ request('tanggal') }}">
                    </div>

                    <div class="form-group">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nama_siswa">Nama Siswa / Pengirim</label>
                        <input type="text" id="nama_siswa" name="nama_siswa"
                               value="{{ request('nama_siswa') }}"
                               placeholder="Cari nama siswa...">
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Daftar Aspirasi / Pengaduan</h3>
            </div>
            <div class="card-body">
                @if($aspirasi->isEmpty())
                    <div class="no-data">Tidak ada data ditemukan sesuai filter Anda.</div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Pengirim</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aspirasi as $index => $a)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $a->judul }}</td>
                                <td>{{ $a->user->name ?? '-' }}</td>
                                <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
                                <td>
                                    <span class="status status-{{ strtolower($a->status) }}">
                                        {{ $a->status }}
                                    </span>
                                </td>
                                <td>{{ $a->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.aspirasi.detail', $a->id) }}" 
                                       style="color:#2563eb; font-weight:500; text-decoration:none;">
                                        Detail / Edit →
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div class="menu-section">
            <h3>Menu Admin</h3>
            <ul>
                <li><a href="{{ route('kategori.index') }}">Kelola Kategori</a></li>
                <!-- Tambahkan menu lain di sini nanti, misal: Kelola Pengguna, Laporan, dll -->
            </ul>

            <a href="{{ route('logout') }}" class="logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </div>

</body>
</html>