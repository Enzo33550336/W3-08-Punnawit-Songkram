<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลการเข้าพัก - ระบบจัดการที่พัก</title>
    <!-- Google Fonts for clean minimalist typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #0f1115;
            --card-bg: #181b20;
            --text-primary: #edeef0;
            --text-secondary: #9aa0a6;
            --border-color: #2b2f36;
            --accent-color: #4a7fb5;
            --accent-color-hover: #5f92c7;
            --hover-bg: #20242a;
            --badge-bg: #1e2c3d;
            --badge-text: #7fb0e0;
            --danger-color: #c25650;
            --warning-color: #d99a44;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Prompt', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* --- Navbar Minimalist --- */
        .navbar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-logo {
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand-logo::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: var(--text-primary);
            border-radius: 50%;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 0.5rem;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 0.9rem;
            font-weight: 400;
            padding: 0.5rem 0.85rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-primary);
            background-color: var(--hover-bg);
        }

        .nav-link.btn-add {
            background-color: var(--accent-color);
            color: #ffffff;
            font-weight: 500;
            margin-left: 0.5rem;
        }

        .nav-link.btn-add:hover {
            background-color: var(--accent-color-hover);
            color: #ffffff;
        }

        /* --- Layout Container --- */
        .main-container {
            max-width: 1100px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        /* --- Page Header --- */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 500;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .page-subtitle {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        /* --- Table Card Minimalist --- */
        .table-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.45);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #1c2025;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            padding: 1rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            border: none;
        }

        td {
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background-color 0.15s ease;
        }

        tbody tr:hover {
            background-color: #1e2228;
        }

        .order-id {
            font-family: monospace;
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
        }

        .guest-name {
            font-weight: 500;
        }

        .room-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            background-color: var(--badge-bg);
            color: var(--badge-text);
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .img-thumb {
            width: 60px;
            height: 45px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            display: block;
            background-color: #20242a;
        }

        /* --- Action Buttons --- */
        .action-cell {
            white-space: nowrap;
        }

        .btn-action {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.15s ease;
            margin-right: 0.25rem;
        }

        .btn-edit {
            color: var(--text-primary);
            background-color: var(--hover-bg);
            border: 1px solid var(--border-color);
        }

        .btn-edit:hover {
            background-color: #2a2f37;
        }

        .btn-delete {
            color: #ffffff;
            background-color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }

        .btn-delete:hover {
            background-color: #a8433c;
        }

        /* --- Action Bar Below Table --- */
        .action-bar {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.75rem;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            padding: 0.6rem 1.1rem;
            font-size: 0.875rem;
            font-weight: 400;
            color: var(--text-primary);
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .action-link:hover {
            background-color: var(--hover-bg);
            border-color: #ccc;
        }

        /* --- Footer Minimalist --- */
        .footer {
            background-color: var(--card-bg);
            border-top: 1px solid var(--border-color);
            padding: 1.5rem 2rem;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .footer-links {
            display: flex;
            gap: 1rem;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
        }

        .footer-links a:hover {
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .nav-container, .footer-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            .nav-menu {
                flex-wrap: wrap;
            }
            th, td {
                padding: 0.75rem 0.5rem;
            }
            .img-thumb {
                width: 45px;
                height: 35px;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo">ระบบจัดการที่พัก</a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">รายชื่อเข้าพัก</a></li>
                <li><a href="room.php" class="nav-link">ห้องพัก</a></li>
                <li><a href="manage_order.php" class="nav-link active">จัดการรายการ</a></li>
                <li><a href="add_order.php" class="nav-link btn-add">+ เพิ่มข้อมูล</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="main-container">

        <header class="page-header">
            <h1 class="page-title">จัดการข้อมูลการเข้าพัก</h1>
            <p class="page-subtitle">แก้ไขหรือลบรายการข้อมูลผู้เข้าพัก</p>
        </header>

        <?php
            include "action/connect.php";

            // ดึงข้อมูลรายการสั่งซื้อทั้งหมด
            $sql = "SELECT * FROM orders";
            $result = mysqli_query($con, $sql);
        ?>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>รหัสรายการ</th>
                        <th>ชื่อผู้เข้าพัก</th>
                        <th>ชำระเงิน</th>
                        <th>ประเภท</th>
                        <th>ห้อง</th>
                        <th>ภาพ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            foreach($result as $order){
                                // ดักจับคีย์ไอดีและชื่ออัตโนมัติ ไม่ให้ขึ้น Undefined Warning
                                $orderId = $order["orders_id"] ?? $order["order_id"] ?? $order["id"] ?? '';
                                $name    = $order["name_id"] ?? $order["customer_name"] ?? '-';
                                $payment = $order["payment"] ?? '-';
                                $usage   = $order["usage_type"] ?? '-';
                                $roomId  = $order["room_id"] ?? '-';
                                $image   = $order["image"] ?? '';
                                ?>  
                                    <tr>
                                        <td class="order-id">#<?= htmlspecialchars((string)$orderId) ?></td>
                                        <td class="guest-name"><?= htmlspecialchars((string)$name) ?></td>
                                        <td><?= htmlspecialchars((string)$payment) ?></td>
                                        <td><?= htmlspecialchars((string)$usage) ?></td>
                                        <td><span class="room-badge">ห้อง <?= htmlspecialchars((string)$roomId) ?></span></td>
                                        <td>
                                            <?php if(!empty($image)): ?>
                                                <img src="<?= htmlspecialchars((string)$image) ?>" alt="รูปภาพ" class="img-thumb">
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td class="action-cell">
                                            <a href="edit_order.php?id=<?= urlencode((string)$orderId) ?>" class="btn-action btn-edit">แก้ไข</a>
                                            <a href="action/delete_order.php?id=<?= urlencode((string)$orderId) ?>" class="btn-action btn-delete" onclick="return confirm('คุณต้องการลบรายการนี้ใช่หรือไม่?')">ลบ</a>
                                        </td>
                                    </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="7" style="text-align:center; color: var(--text-secondary);">ไม่พบข้อมูลรายการ</td></tr>';
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="action-bar">
            <a href="add_order.php" class="action-link">+ เพิ่มข้อมูล</a>
            <a href="index.php" class="action-link">กลับหน้า index</a>
        </div>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date("Y") ?> Punnawit. All rights reserved.</p>
            <div class="footer-links">
                <a href="index.php">หน้าแรก</a>
                <a href="room.php">ห้องพัก</a>
                <a href="add_order.php">เพิ่มข้อมูล</a>
                <a href="manage_order.php">แก้ไขข้อมูล</a>
            </div>
        </div>
    </footer>

</body>
</html>