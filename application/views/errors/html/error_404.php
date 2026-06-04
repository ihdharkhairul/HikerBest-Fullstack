<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #333;
        }
        .container {
            text-align: center;
            padding: 40px;
        }
        h1 { font-size: 80px; color: #e74c3c; margin-bottom: 10px; }
        h2 { font-size: 24px; margin-bottom: 20px; }
        p  { color: #666; margin-bottom: 30px; }
        a  {
            display: inline-block;
            padding: 12px 28px;
            background: #2ecc71;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover { background: #27ae60; }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Halaman Tidak Ditemukan</h2>
        <p>Maaf, halaman yang kamu cari tidak ada atau sudah dipindahkan.</p>
        <a href="<?php echo base_url(); ?>">Kembali ke Beranda</a>
    </div>
</body>
</html>
