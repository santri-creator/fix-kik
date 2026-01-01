<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Santri | PP. Kunuuzul Imam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e524e;
            --secondary: #2a9d8f;
            --accent: #e76f51;
            --bg: #f4f7f6;
            --white: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg);
            margin: 0;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--primary);
            min-height: 100vh;
            color: white;
            position: fixed;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            background: rgba(0,0,0,0.1);
        }

        .sidebar-header img {
            width: 60px;
            margin-bottom: 10px;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.3s;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 4px solid var(--accent);
        }

        .menu-item i { margin-right: 15px; width: 20px; }

        /* Main Content */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: var(--white);
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
            border-bottom: 4px solid #eee;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 20px;
        }

        .stat-info h3 { margin: 0; font-size: 14px; color: #888; text-transform: uppercase; }
        .stat-info p { margin: 5px 0 0 0; font-size: 20px; font-weight: 600; color: var(--primary); }

        /* Tables & Content */
        .content-card {
            background: var(--white);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #eee; color: #666; font-size: 14px; }
        td { padding: 15px 12px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-success { background: #e6fcf5; color: #0ca678; }
        .badge-danger { background: #fff5f5; color: #fa5252; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('gambar/logo.png') }}" alt="Logo">
        <div style="font-weight: 600; font-size: 14px;">KUNUUZUL IMAM</div>
    </div>
    
    <nav style="margin-top: 20px;">
        <a href="#" class="menu-item active"><i class="fas fa-home"></i> Beranda</a>
        <a href="#" class="menu-item"><i class="fas fa-book-open"></i> Raport Digital</a>
        <a href="#" class="menu-item"><i class="fas fa-money-bill-wave"></i> Keuangan</a>
        <a href="#" class="menu-item"><i class="fas fa-user-shield"></i> Pelanggaran</a>
        <a href="{{ url('/logout') }}" class="menu-item" style="color: #ff8787;"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main">
    <div class="top-bar">
        <div>
            <h2 style="margin:0; font-size: 20px;">Ahlan wa Sahlan, {{ $data->nama }}!</h2>
            <small style="color: #888;">Kelas: {{ $data->kelas }} | NIS: {{ $data->nis }}</small>
        </div>
        <div style="display: flex; align-items: center;">
            <i class="far fa-bell" style="margin-right: 20px; color: #888;"></i>
            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--secondary); display: flex; align-items: center; justify-content: center; color: white;">
                {{ substr($data->nama, 0, 1) }}
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card" style="border-bottom-color: var(--secondary);">
            <div class="stat-icon" style="background: #e6fcf5; color: var(--secondary);">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="stat-info">
                <h3>IPK / Nilai</h3>
                <p>{{ $data->nilai_rata_rata }}</p>
            </div>
        </div>

        <div class="stat-card" style="border-bottom-color: var(--accent);">
            <div class="stat-icon" style="background: #fff5f5; color: var(--accent);">
                <i class="fas fa-gavel"></i>
            </div>
            <div class="stat-info">
                <h3>Poin Takzir</h3>
                <p>{{ $data->poin_pelanggaran }} Poin</p>
            </div>
        </div>

        <div class="stat-card" style="border-bottom-color: #4dabf7;">
            <div class="stat-icon" style="background: #e7f5ff; color: #4dabf7;">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-info">
                <h3>Status SPP</h3>
                <p><span class="badge {{ $data->status_pembayaran == 'Lunas' ? 'badge-success' : 'badge-danger' }}">
                    {{ strtoupper($data->status_pembayaran) }}
                </span></p>
            </div>
        </div>
    </div>

    <div class="content-card">
        <h3 style="margin-top: 0; color: var(--primary);"><i class="fas fa-history"></i> Ringkasan Akademik</h3>
        <table>
            <thead>
                <tr>
                    <th>Mata Pelajaran</th>
                    <th>Ustadz/Pengajar</th>
                    <th>Kehadiran</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Fathul Qorib</td>
                    <td>K.H. Ahmad Syarif</td>
                    <td>98%</td>
                    <td><b style="color: var(--secondary);">95</b></td>
                </tr>
                <tr>
                    <td>Nahwu (Imriti)</td>
                    <td>Ust. M. Ridwan</td>
                    <td>90%</td>
                    <td><b style="color: var(--secondary);">88</b></td>
                </tr>
                <tr>
                    <td>Tahfidz Qur'an</td>
                    <td>Ust. Hamdan</td>
                    <td>100%</td>
                    <td><b style="color: var(--secondary);">92</b></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>