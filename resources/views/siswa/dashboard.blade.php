<!-- resources/views/siswa/dashboard.blade.php (atau sesuai nama view siswa Anda) -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Pengaduan Sarana</title>
    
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
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            min-height: 100vh;
            color: #1e293b;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .header {
            background: linear-gradient(to right, #16a34a, #22c55e);
            color: white;
            padding: 2.5rem;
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
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-header {
            background: #f0fdf4;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #065f46;
            font-size: 1.1rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .top-actions {
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            display: inline-block;
            padding: 0.85rem 1.8rem;
            background: #16a34a;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #15803d;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
        }

        .success-message {
            background: #ecfdf5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #16a34a;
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
            background: #f0fdf4;
            font-weight: 600;
            color: #065f46;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status-badge {
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-dikirim  { background: #fef3c7; color: #92400e; }
        .status-diproses { background: #dbeafe; color: #1e40af; }
        .status-selesai  { background: #d1fae5; color: #065f46; }

        .action-link {
            color: #16a34a;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }

        .action-link:hover {
            color: #15803d;
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #64748b;
            font-size: 1.1rem;
            font-style: italic;
        }

        .logout-link {
            color: #ef4444;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            margin-top: 1.5rem;
        }

        .logout-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .header {
                padding: 2rem;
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
                color: #065f46;
            }
            td:nth-of-type(1):before { content: "No"; }
            td:nth-of-type(2):before { content: "Judul"; }
            td:nth-of-type(3):before { content: "Kategori"; }
            td:nth-of-type(4):before { content: "Status"; }
            td:nth-of-type(5):before { content: "Tanggal"; }
            td:nth-of-type(6):before { content: "Aksi"; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Dashboard Siswa</h1>
            <p>Selamat datang kembali, {{ Auth::user()->name }} 👋</p>
        </div>

        <div class="card">
            <div class="card-header">
                Aksi Cepat
            </div>
            <div class="card-body">
                <div class="top-actions">
                    <a href="{{ route('siswa.aspirasi.create') }}" class="btn-primary">
                        + Tambah Aspirasi Baru
                    </a>
                </div>

                @if(session('success'))
                    <div class="success-message">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Daftar Aspirasi Anda
            </div>
            <div class="card-body">
                @if($aspirasi->isEmpty())
                    <div class="no-data">
                        Anda belum mengirimkan aspirasi apapun.
                        <br><br>
                        Klik tombol di atas untuk menambahkan aspirasi baru.
                    </div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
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
                                <td>{{ optional($a->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}</td>
                                <td>
                                    <span class="status-badge status-{{ strtolower($a->status) }}">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                </td>
                                <td>{{ $a->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('siswa.aspirasi.detail', $a->id) }}" class="action-link">
                                        Lihat Detail →
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <a href="{{ route('logout') }}" class="logout-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

</body>
</html>