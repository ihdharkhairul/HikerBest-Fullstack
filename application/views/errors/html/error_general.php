<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Error - HikerBest</title>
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
            max-width: 600px;
        }
        h1 { font-size: 60px; color: #e67e22; margin-bottom: 10px; }
        h2 { font-size: 22px; margin-bottom: 15px; }
        p  { color: #666; margin-bottom: 10px; }
        .detail {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
            font-size: 13px;
            color: #e74c3c;
        }
        a  {
            display: inline-block;
            padding: 12px 28px;
            background: #3498db;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover { background: #2980b9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>⚠️</h1>
        <h2>Terjadi Kesalahan</h2>
        <p>Maaf, terjadi kesalahan pada aplikasi.</p>
        <?php if (isset($heading) && isset($message)): ?>
        <div class="detail">
            <strong><?php echo $heading; ?></strong><br>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        <a href="<?php echo base_url(); ?>">Kembali ke Beranda</a>
    </div>
</body>
</html>
