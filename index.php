    <!DOCTYPE html>
    <html lang="th">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ระบบจัดการการเข้าพัก - Index</title>
        <!-- Google Fonts for clean minimalist typography -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
        
        <style>
            :root {
                --bg-color: #f7f7f5;
                --card-bg: #ffffff;
                --text-primary: #1a1a1a;
                --text-secondary: #666666;
                --border-color: #e5e5e0;
                --accent-color: #2b2b2b;
                --hover-bg: #f0f0ed;
                --badge-bg: #f0ede6;
                --badge-text: #4a4a40;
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
                background-color: #000000;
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

            /* --- Header Section --- */
            .page-header {
                margin-bottom: 2rem;
                display: flex;
                justify-content: space-between;
                align-items: flex-end;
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

            /* --- Table Styling --- */
            .table-card {
                background-color: var(--card-bg);
                border: 1px solid var(--border-color);
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            }

            table {
                width: 100%;
                border-collapse: collapse;
                text-align: left;
            }

            thead {
                background-color: #fafafa;
                border-bottom: 1px solid var(--border-color);
            }

            th {
                padding: 1rem 1.25rem;
                font-size: 0.8rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: var(--text-secondary);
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
                background-color: #fcfcfb;
            }

            /* Cell Specifics */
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
                font-size: 0.8rem;
                font-weight: 500;
            }

            .img-thumb {
                width: 70px;
                height: 50px;
                object-fit: cover;
                border-radius: 4px;
                border: 1px solid var(--border-color);
                display: block;
                background-color: #f0f0f0;
            }

            /* --- Quick Action Links Bar --- */
            .action-bar {
                margin-top: 1.5rem;
                display: flex;
                gap: 0.75rem;
                flex-wrap: wrap;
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
                .nav-container, .page-header, .footer-container {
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
                    width: 50px;
                    height: 40px;
                }
            }
        </style>
    </head>
    <body>

        <!-- Navigation Bar (เชื่อมโยง 5 หน้าหลัก) -->
        <nav class="navbar">
            <div class="nav-container">
                <a href="index.php" class="brand-logo">StayManager</a>
                <ul class="nav-menu">
                    <li><a href="index.php" class="nav-link active">รายชื่อเข้าพัก</a></li>
                    <li><a href="room.php" class="nav-link">ห้องพัก</a></li>
                    <li><a href="manage_order.php" class="nav-link">จัดการรายการ</a></li>
                    <li><a href="report.php" class="nav-link">รายงาน</a></li>
                    <li><a href="add_order.php" class="nav-link btn-add">+ เพิ่มข้อมูล</a></li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-container">
            
            <?php
                include "action/connect.php";
                // ดึงข้อมูลทั้งหมดจากตาราง orders
                $sql = "SELECT * FROM orders";
                $result = mysqli_query($con, $sql);
            ?>

            <header class="page-header">
                <div>
                    <h1 class="page-title">รายชื่อผู้เข้าพัก</h1>
                    <p class="page-subtitle">รายการและข้อมูลการเข้าพักทั้งหมดในระบบ</p>
                </div>
            </header>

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
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            foreach($result as $order){
                                ?>
                                <tr>
                                    <td class="order-id">#<?= htmlspecialchars($order["orders_id"]) ?></td>
                                    <td class="guest-name"><?= htmlspecialchars($order["name"]) ?></td>
                                    <td><?= htmlspecialchars($order["payment"]) ?></td>
                                    <td><?= htmlspecialchars($order["usage_type"]) ?></td>
                                    <td><span class="room-badge">ห้อง <?= htmlspecialchars($order["room_id"]) ?></span></td>
                                    <td>
                                        <img 
                                            src="<?= htmlspecialchars($order["image"]) ?>"
                                            alt="ภาพสลิป/ผู้เข้าพัก"
                                            class="img-thumb"
                                        >
                                    </td>
                                </tr>
                                <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- ปุ่มลิงก์เชื่อมโยงตามโจทย์เดิม -->
            <div class="action-bar">
                <a href="room.php" class="action-link">ไปหน้า Room</a>  
                <a href="add_order.php" class="action-link">เพิ่มข้อมูล</a> 
                <a href="manage_order.php" class="action-link">ไปหน้าแก้ไข</a> 
                <a href="room.php" class="action-link">ไปหน้า Room</a> 
            </div>

        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-container">
                <p>&copy; <?= date("Y") ?> Sarayut. All rights reserved.</p>
                <div class="footer-links">
                    <a href="index.php">หน้าแรก</a>
                    <a href="room.php">ห้องพัก</a>
                    <a href="add_order.php">เพิ่มข้อมูล</a>
                    <a href="manage_order.php">แก้ไขข้อมูล</a>
                    <a href="report.php">รายงาน</a>
                </div>
            </div>
        </footer>

    </body>
    </html>
