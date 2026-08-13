<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการเข้าพัก - ระบบจัดการที่พัก</title>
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
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Prompt', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 2rem;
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
            color: var(--text-primary);
            text-decoration: none;
        }

        .main-container {
            max-width: 600px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        .form-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.45);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
            font-family: inherit;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: #1c2025;
            color: var(--text-primary);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            background-color: #22262c;
        }

        .btn-submit {
            display: inline-block;
            width: 100%;
            padding: 0.75rem;
            background-color: var(--accent-color);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background-color: var(--accent-color-hover);
        }

        .btn-cancel {
            display: inline-block;
            width: 100%;
            text-align: center;
            padding: 0.6rem;
            margin-top: 0.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo">ระบบจัดการที่พัก</a>
        </div>
    </nav>

    <main class="main-container">
        <div class="form-card">
            <h2 style="margin-bottom: 1.5rem; font-weight: 500;">แก้ไขข้อมูลการเข้าพัก</h2>

            <?php
            include "action/connect.php";

            $id = $_GET['id'] ?? '';

            // ตรวจสอบชื่อคอลัมน์ ID ใน DB อัตโนมัติ (orders_id หรือ order_id หรือ id)
            $check_column = mysqli_query($con, "SHOW COLUMNS FROM `orders` LIKE 'orders_id'");
            $id_col = (mysqli_num_rows($check_column) > 0) ? 'orders_id' : 'order_id';

            $sql = "SELECT * FROM orders WHERE `$id_col` = '$id'";
            $result = mysqli_query($con, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                $order = mysqli_fetch_assoc($result);
                $orderId = $order[$id_col] ?? '';
                $name    = $order['name'] ?? $order['customer_name'] ?? '';
                $payment = $order['payment'] ?? '';
                $usage   = $order['usage_type'] ?? '';
                $roomId  = $order['room_id'] ?? '';
                $image   = $order['image'] ?? '';
            ?>

            <form action="action/update_order.php" method="POST">
                <input type="hidden" name="id_col" value="<?= htmlspecialchars($id_col) ?>">
                <input type="hidden" name="old_id" value="<?= htmlspecialchars($orderId) ?>">

                <div class="form-group">
                    <label>รหัสรายการ (Order ID)</label>
                    <input type="text" name="orders_id" class="form-control" value="<?= htmlspecialchars($orderId) ?>" required>
                </div>

                <div class="form-group">
                    <label>ชื่อผู้เข้าพัก</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
                </div>

                <div class="form-group">
                    <label>การชำระเงิน</label>
                    <input type="text" name="payment" class="form-control" value="<?= htmlspecialchars($payment) ?>" required>
                </div>

                <div class="form-group">
                    <label>ประเภทการเข้าพัก</label>
                    <input type="text" name="usage_type" class="form-control" value="<?= htmlspecialchars($usage) ?>" required>
                </div>

                <div class="form-group">
                    <label>หมายเลขห้องพัก</label>
                    <input type="text" name="room_id" class="form-control" value="<?= htmlspecialchars($roomId) ?>" required>
                </div>

                <div class="form-group">
                    <label>ลิงก์รูปภาพ / Path รูป</label>
                    <input type="text" name="image" class="form-control" value="<?= htmlspecialchars($image) ?>">
                </div>

                <button type="submit" class="btn-submit">บันทึกการแก้ไข</button>
                <a href="manage_order.php" class="btn-cancel">ยกเลิก</a>
            </form>

            <?php
            } else {
                echo "<p style='color:red;'>ไม่พบข้อมูลรายการนี้ (ID: " . htmlspecialchars($id) . ")</p>";
                echo "<br><a href='manage_order.php'>กลับหน้าจัดการรายการ</a>";
            }
            ?>
        </div>
    </main>

</body>
</html>