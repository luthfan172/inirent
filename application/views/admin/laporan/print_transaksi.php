<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Rental</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 5px 0; font-size: 14px; color: #666; }
        .meta { margin-bottom: 20px; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background-color: #f4f4f4; font-weight: 600; text-transform: uppercase; font-size: 10px; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .summary { text-align: right; margin-top: 20px; font-weight: bold; font-size: 14px; }
        @media print {
            @page { margin: 10mm; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>RENTAL PRO</h1>
        <p>Laporan Riwayat Transaksi</p>
    </div>
    
    <div class="meta">
        <div>
            <strong>Periode:</strong> <?php echo date('d M Y', strtotime($start_date)); ?> - <?php echo date('d M Y', strtotime($end_date)); ?>
        </div>
        <div>
            <strong>Dicetak pada:</strong> <?php echo date('d F Y H:i'); ?>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="10%">Invoice</th>
                <th width="20%">Pelanggan</th>
                <th width="25%">Mobil</th>
                <th width="10%">Status</th>
                <th width="15%" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_omzet = 0;
            if(empty($laporan)): ?>
                <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
            <?php else: ?>
                <?php foreach($laporan as $row): 
                    $total_omzet += $row->total_harga;
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row->tanggal_pemesanan)); ?></td>
                    <td>#<?php echo $row->id_pemesanan; ?></td>
                    <td><?php echo $row->nama_customer; ?></td>
                    <td><?php echo $row->nama_mobil; ?> (<?php echo $row->plat; ?>)</td>
                    <td><?php echo $row->status_pemesanan; ?></td>
                    <td class="text-end">Rp <?php echo number_format($row->total_harga, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="summary">
        Total Transaksi: Rp <?php echo number_format($total_omzet, 0, ',', '.'); ?>
    </div>
    
    <div style="margin-top: 50px; text-align: right; width: 100%;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>Admin Rental</p>
    </div>
</body>
</html>
