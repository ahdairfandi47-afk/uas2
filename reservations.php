<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// ===== UPDATE STATUS =====
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    $valid_status = ['pending', 'konfirmasi', 'selesai', 'batal'];
    
    if (in_array($status, $valid_status)) {
        try {
            $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $_SESSION['msg'] = '✅ Status reservasi berhasil diupdate!';
            header('Location: reservations.php');
            exit;
        } catch (Exception $e) {
            $_SESSION['msg'] = '❌ Error: ' . $e->getMessage();
            header('Location: reservations.php');
            exit;
        }
    }
}

// ===== HAPUS RESERVASI =====
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['msg'] = '✅ Reservasi berhasil dihapus!';
        header('Location: reservations.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['msg'] = '❌ Error: ' . $e->getMessage();
        header('Location: reservations.php');
        exit;
    }
}

// ===== AMBIL SEMUA RESERVASI =====
try {
    $reservations = $pdo->query("SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC")->fetchAll();
} catch (Exception $e) {
    $reservations = [];
}

// ===== AMBIL PESAN SESSION =====
$msg = '';
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - SIKOLA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .header h1 {
            font-size: 28px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .header .total {
            color: #888;
            font-size: 14px;
        }
        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255,107,107,0.3);
        }
        .btn-danger {
            background: rgba(231,76,60,0.2);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
            padding: 5px 15px;
            font-size: 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: rgba(231,76,60,0.3);
        }
        .btn-edit {
            background: rgba(52,152,219,0.2);
            color: #3498db;
            border: 1px solid rgba(52,152,219,0.2);
            padding: 5px 15px;
            font-size: 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-edit:hover {
            background: rgba(52,152,219,0.3);
        }
        .btn-small {
            padding: 5px 12px;
            font-size: 12px;
        }
        .btn-status {
            padding: 4px 12px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
        }
        .btn-status:hover {
            transform: scale(1.05);
            opacity: 0.8;
        }
        .btn-pending { background: rgba(52,152,219,0.2); color: #3498db; }
        .btn-konfirmasi { background: rgba(46,204,113,0.2); color: #2ecc71; }
        .btn-selesai { background: rgba(46,204,113,0.2); color: #2ecc71; }
        .btn-batal { background: rgba(231,76,60,0.2); color: #e74c3c; }
        .btn-disabled {
            background: rgba(255,255,255,0.05);
            color: #555;
            cursor: not-allowed;
        }

        .alert {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-success {
            background: rgba(46,204,113,0.15);
            color: #2ecc71;
            border: 1px solid rgba(46,204,113,0.2);
        }
        .alert-error {
            background: rgba(231,76,60,0.15);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
        }

        .table-wrapper {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            overflow: hidden;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }
        thead {
            background: rgba(255,255,255,0.03);
        }
        th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 15px 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
        }

        .status-badge {
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-badge.pending { background: rgba(52,152,219,0.15); color: #3498db; }
        .status-badge.konfirmasi { background: rgba(46,204,113,0.15); color: #2ecc71; }
        .status-badge.selesai { background: rgba(46,204,113,0.15); color: #2ecc71; }
        .status-badge.batal { background: rgba(231,76,60,0.15); color: #e74c3c; }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .empty {
            text-align: center;
            padding: 40px;
            color: #555;
        }
        .empty .icon {
            font-size: 60px;
            display: block;
            margin-bottom: 15px;
        }
        .no-urut {
            color: #ff6b6b;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
                padding-top: 70px;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            th, td {
                padding: 10px 12px;
                font-size: 12px;
            }
            .actions {
                flex-direction: column;
            }
            .actions .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="header">
        <h1>📅 Kelola Reservasi</h1>
        <span class="total">Total: <?php echo count($reservations); ?> reservasi</span>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?php echo strpos($msg, '✅') !== false ? 'success' : 'error'; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Tamu</th>
                    <th>Meja</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($reservations) > 0): ?>
                    <?php 
                    $no = 1;
                    foreach ($reservations as $res): 
                        $current_status = $res['status'] ?? 'pending';
                    ?>
                        <tr>
                            <td><span class="no-urut"><?php echo $no; ?></span></td>
                            <td><strong><?php echo htmlspecialchars($res['customer_name']); ?></strong></td>
                            <td><?php echo date('d/m/Y', strtotime($res['reservation_date'])); ?></td>
                            <td><?php echo $res['reservation_time']; ?></td>
                            <td><?php echo $res['guests']; ?> orang</td>
                            <td><?php echo ucfirst($res['table_type'] ?? 'Reguler'); ?></td>
                            <td>
                                <span class="status-badge <?php echo $current_status; ?>">
                                    <?php echo ucfirst($current_status); ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <?php if ($current_status != 'konfirmasi'): ?>
                                        <a href="reservations.php?id=<?php echo $res['id']; ?>&status=konfirmasi" 
                                           class="btn-status btn-konfirmasi btn-small" 
                                           onclick="return confirm('Konfirmasi reservasi ini?')">✅ Konfirmasi</a>
                                    <?php else: ?>
                                        <span class="btn-status btn-disabled btn-small">✅ Konfirmasi</span>
                                    <?php endif; ?>

                                    <?php if ($current_status != 'selesai'): ?>
                                        <a href="reservations.php?id=<?php echo $res['id']; ?>&status=selesai" 
                                           class="btn-status btn-selesai btn-small" 
                                           onclick="return confirm('Tandai reservasi ini selesai?')">✅ Selesai</a>
                                    <?php else: ?>
                                        <span class="btn-status btn-disabled btn-small">✅ Selesai</span>
                                    <?php endif; ?>

                                    <?php if ($current_status != 'batal'): ?>
                                        <a href="reservations.php?id=<?php echo $res['id']; ?>&status=batal" 
                                           class="btn-status btn-batal btn-small" 
                                           onclick="return confirm('Yakin batalkan reservasi ini?')">❌ Batal</a>
                                    <?php else: ?>
                                        <span class="btn-status btn-disabled btn-small">❌ Batal</span>
                                    <?php endif; ?>

                                    <a href="reservations.php?delete=<?php echo $res['id']; ?>" 
                                       class="btn btn-danger btn-small" 
                                       onclick="return confirm('Yakin hapus reservasi ini secara permanen?')">🗑️ Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        $no++;
                    endforeach; 
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="empty">
                            <span class="icon">📭</span>
                            Belum ada reservasi.<br>
                            <span style="color:#555; font-size:13px;">Tunggu pelanggan melakukan reservasi.</span>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>