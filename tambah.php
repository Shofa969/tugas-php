<?php
include 'database.php';

$success = '';
$error = '';

// Proses form tambah data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_tiket = mysqli_real_escape_string($conn, $_POST['harga_tiket']);
    $fasilitas = mysqli_real_escape_string($conn, $_POST['fasilitas']);
    
    // Validasi input
    if (empty($nama) || empty($lokasi) || empty($deskripsi) || empty($kategori)) {
        $error = "Harap isi semua field yang wajib diisi!";
    } else {
        // Query insert data
        $query = "INSERT INTO destinasi_wisata (nama, lokasi, deskripsi, kategori, harga_tiket, fasilitas) 
                  VALUES ('$nama', '$lokasi', '$deskripsi', '$kategori', '$harga_tiket', '$fasilitas')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Destinasi wisata berhasil ditambahkan!";
            // Reset form
            $_POST = array();
        } else {
            $error = "Terjadi kesalahan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Destinasi Wisata</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #1e90ff, #0047ab);
            color: white;
            padding: 25px 0;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        header h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        
        header p {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-container {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #0047ab;
        }
        
        .required::after {
            content: " *";
            color: #dc3545;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #1e90ff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.2);
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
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
        
        .btn-submit {
            background-color: #28a745;
            color: white;
        }
        
        .btn-submit:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            color: #666;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 10px;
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
            <h1><i class="fas fa-plus-circle"></i> Tambah Destinasi Wisata</h1>
            <p>Isi form berikut untuk menambahkan destinasi wisata baru</p>
        </header>
        
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <form action="tambah.php" method="POST">
                <div class="form-group">
                    <label for="nama" class="required">Nama Destinasi Wisata</label>
                    <input type="text" id="nama" name="nama" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" placeholder="Contoh: Candi Borobudur" required>
                </div>
                
                <div class="form-group">
                    <label for="lokasi" class="required">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" value="<?php echo isset($_POST['lokasi']) ? htmlspecialchars($_POST['lokasi']) : ''; ?>" placeholder="Contoh: Magelang, Jawa Tengah" required>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi" class="required">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsikan destinasi wisata ini..." required><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="kategori" class="required">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Alam" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'Alam') ? 'selected' : ''; ?>>Alam</option>
                        <option value="Budaya" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'Budaya') ? 'selected' : ''; ?>>Budaya</option>
                        <option value="Sejarah" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'Sejarah') ? 'selected' : ''; ?>>Sejarah</option>
                        <option value="Kuliner" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'Kuliner') ? 'selected' : ''; ?>>Kuliner</option>
                        <option value="Religi" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'Religi') ? 'selected' : ''; ?>>Religi</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="harga_tiket">Harga Tiket (Rp)</label>
                    <input type="number" id="harga_tiket" name="harga_tiket" value="<?php echo isset($_POST['harga_tiket']) ? htmlspecialchars($_POST['harga_tiket']) : '0'; ?>" placeholder="0" min="0" step="500">
                </div>
                
                <div class="form-group">
                    <label for="fasilitas">Fasilitas</label>
                    <input type="text" id="fasilitas" name="fasilitas" value="<?php echo isset($_POST['fasilitas']) ? htmlspecialchars($_POST['fasilitas']) : ''; ?>" placeholder="Contoh: Parkir, Toilet, Guide, Restoran">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <a href="index.php" class="btn btn-cancel">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
        
        <footer>
            <p>Website CRUD Wisata &copy; <?php echo date('Y'); ?> - Tambah Data</p>
        </footer>
    </div>
</body>
</html>

<?php
// Tutup koneksi database
mysqli_close($conn);
?>