<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการเข้าพัก - StayManager</title>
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
            --input-bg: #fafafa;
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
            max-width: 550px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        /* --- Form Card Minimalist --- */
        .form-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .form-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .form-title {
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .form-subtitle {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.4rem;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 0.65rem 0.85rem;
            background-color: var(--input-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.9rem;
            color: var(--text-primary);
            transition: all 0.2s ease;
            outline: none;
        }

        input[type="text"]:focus,
        select:focus {
            background-color: #ffffff;
            border-color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
        }

        button {
            width: 100%;
            background-color: var(--accent-color);
            color: #ffffff;
            border: none;
            padding: 0.75rem;
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        button:hover {
            background-color: #000000;
        }

        button:active {
            transform: scale(0.99);
        }

        .back-link-wrapper {
            margin-top: 1.25rem;
            text-align: center;
        }

        .back-link-wrapper a {
            display: inline-block;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 0.875rem;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .back-link-wrapper a:hover {
            color: var(--text-primary);
            background-color: var(--hover-bg);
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
        }
    </style>
</head>
<body>

    <!-- Navigation Bar (เชื่อมโยง 5 หน้าหลัก) -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo">StayManager</a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">รายชื่อเข้าพัก</a></li>
                <li><a href="room.php" class="nav-link">ห้องพัก</a></li>
                <li><a href="manage_order.php" class="nav-link active">จัดการรายการ</a></li>
                <li><a href="report.php" class="nav-link">รายงาน</a></li>
                <li><a href="add_order.php" class="nav-link btn-add">+ เพิ่มข้อมูล</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="main-container">

        <?php
            $id = isset($_GET["id"]) ? $_GET["id"] : '';

            include "action/connect.php";

            $sql = "SELECT * FROM orders WHERE orders_id ='$id' ";

            $result = mysqli_query($con, $sql);

            $order = mysqli_fetch_assoc($result);

            //var_dump($order);
        ?>

        <div class="form-card">
            <div class="form-header">
                <h1 class="form-title">แก้ไขข้อมูลการเข้าพัก</h1>
                <p class="form-subtitle">แก้ไขรายละเอียดรายการเข้าพัก รหัส #<?= htmlspecialchars($id) ?></p>
            </div>

            <form action="action/update_order.php" method="post">
                <div class="form-group">
                    <label for="name">ชื่อผู้เข้าพัก</label>
                    <input type="text" id="name" name="name" value="<?= isset($order["name"]) ? htmlspecialchars($order["name"]) : '' ?>"> <br>
                </div>

                <div class="form-group">
                    <label for="payment">การใช้เงิน</label>
                    <input type="text" id="payment" name="payment" value="<?= isset($order["payment"]) ? htmlspecialchars($order["payment"]) : '' ?>"> <br>
                </div>

                <div class="form-group">
                    <label for="usage_type">ประเภคการใช้งาน</label>
                    <input type="text" id="usage_type" name="usage_type" value="<?= isset($order["usage_type"]) ? htmlspecialchars($order["usage_type"]) : '' ?>"> <br>
                </div>

                <div class="form-group">
                    <label for="image">ภาพผู้เข้าพัก</label>
                    <input type="text" id="image" name="image" value="<?= isset($order["image"]) ? htmlspecialchars($order["image"]) : '' ?>"> <br>
                </div>

                <?php
                include "action/connect.php";
                // ดึงทั้งหมด จากตาราง orders
                $sql = "SELECT * FROM rooms";
                $result = mysqli_query($con, $sql);
                ?>

                <div class="form-group">
                    <label for="room_id">เลือกห้องพัก</label>
                    <select name="room_id" id="room_id">
                        <?php 
                        foreach($result as $room){
                            $selected = (isset($order["room_id"]) && $order["room_id"] == $room['room_id']) ? 'selected' : '';
                            ?>
                            <option value="<?= $room["room_id"]?>" <?= $selected ?>>
                                <?= $room["room_id"]."_". $room["price"] . "บาท"?>
                            </option>
                            <?php
                        }
                        ?>
                    </select>
                </div>

                <input type="hidden" name="orders_id" value="<?= isset($order['orders_id']) ? htmlspecialchars($order['orders_id']) : '' ?>">
                <br>
                <button type="submit">บันทึก</button>
            </form>
        </div>

        <div class="back-link-wrapper">
            <a href="index.php">กลับหน้าindex</a>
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