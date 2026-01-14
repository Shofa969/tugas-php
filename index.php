<?php
include 'database.php';

// Query untuk mengambil data wisata
$query = "SELECT * FROM destinasi_wisata ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website CRUD Wisata</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f8ff;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #1e90ff, #0047ab);
            color: white;
            padding: 30px 0;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-tambah {
            background-color: #28a745;
            color: white;
        }
        
        .btn-tambah:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        .btn-refresh {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-refresh:hover {
            background-color: #138496;
            transform: translateY(-2px);
        }
        
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        
        .card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.12);
        }
        
        .card-header {
            padding: 20px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .card-title {
            font-size: 1.4rem;
            color: #0047ab;
            margin-bottom: 5px;
        }
        
        .card-category {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 5px;
        }
        
        .category-alam { background-color: #d4edda; color: #155724; }
        .category-budaya { background-color: #fff3cd; color: #856404; }
        .category-sejarah { background-color: #f8d7da; color: #721c24; }
        .category-kuliner { background-color: #d1ecf1; color: #0c5460; }
        .category-religi { background-color: #e2e3e5; color: #383d41; }
        
        .card-body {
            padding: 20px;
        }
        
        .card-info {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .card-info i {
            width: 24px;
            color: #1e90ff;
            margin-right: 10px;
        }
        
        .card-actions {
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .btn-edit:hover {
            background-color: #e0a800;
        }
        
        .btn-hapus {
            background-color: #dc3545;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .btn-hapus:hover {
            background-color: #c82333;
        }
        
        .harga {
            font-weight: bold;
            color: #28a745;
            font-size: 1.1rem;
        }
        
        .empty-message {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            grid-column: 1 / -1;
        }
        
        .empty-message i {
            font-size: 3rem;
            color: #adb5bd;
            margin-bottom: 15px;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #666;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .card-container {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-map-marked-alt"></i> Website CRUD Wisata</h1>
            <p>Kelola data destinasi wisata dengan mudah</p>
        </header>
        
        <div class="action-buttons">
            <a href="tambah.php" class="btn btn-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Destinasi Wisata
            </a>
            <a href="index.php" class="btn btn-refresh">
                <i class="fas fa-sync-alt"></i> Refresh Data
            </a>
        </div>
        
        <div class="card-container">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo htmlspecialchars($row['nama']); ?></h3>
                            <span class="card-category category-<?php echo strtolower($row['kategori']); ?>">
                                <?php echo $row['kategori']; ?>
                            </span>
                        </div>
                        
                        <div class="card-body">
                            <div class="card-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($row['lokasi']); ?></span>
                            </div>
                            
                            <div class="card-info">
                                <i class="fas fa-file-alt"></i>
                                <span><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 100)) . '...'; ?></span>
                            </div>
                            
                            <div class="card-info">
                                <i class="fas fa-ticket-alt"></i>
                                <span class="harga">Rp <?php echo number_format($row['harga_tiket'], 0, ',', '.'); ?></span>
                            </div>
                            
                            <?php if(!empty($row['fasilitas'])): ?>
                            <div class="card-info">
                                <i class="fas fa-concierge-bell"></i>
                                <span><?php echo htmlspecialchars($row['fasilitas']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus destinasi ini?')">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-message">
                    <i class="fas fa-map-signs"></i>
                    <h3>Belum ada data destinasi wisata</h3>
                    <p>Mulai dengan menambahkan destinasi wisata baru</p>
                    <a href="tambah.php" class="btn btn-tambah" style="margin-top: 15px;">Tambah Destinasi</a>
                </div>
            <?php endif; ?>
        </div>
        
        <footer>
            <p>Website CRUD Wisata &copy; <?php echo date('Y'); ?> - Dibuat dengan PHP & MySQL</p>
            <p>Total Destinasi: <?php echo mysqli_num_rows($result); ?></p>
        </footer>
    </div>
</body>
</html>

<?php
// Tutup koneksi database
mysqli_close($conn);
?>