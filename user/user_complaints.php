<?php
session_start();
include("../includes/db/config.php"); // Adjust the path if needed

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT c.*, p.product_name 
FROM complaints c
LEFT JOIN products p ON c.product_id = p.product_id
WHERE c.user_id = '$user_id'
ORDER BY c.complaint_date DESC
";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Complaints | PetzZoo</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .complaints {
            width: 100%;
            border-collapse: collapse;
        }

        .complaints th,
        .complaints td {
            padding: 15px;
            text-align: left;
        }

        .complaints th {
            background-color: #eaf7f1;
            color: #2c3e50;
        }

        .complaints tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.resolved {
            background: #d4edda;
            color: #155724;
        }

        .status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .icon {
            color: #4caf50;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <?php include 'user_nav.php'; ?>
    <div class="container">
        <h2><i class="ri-message-2-line icon"></i> My Complaints</h2>
        <table class="complaints">
            <tr>
                <th>Complaint ID</th>
                <th>Product</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?= $row['complaint_id'] ?></td>
                        <td><?= htmlspecialchars($row['product_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($row['complaint_subject']) ?></td>
                        <td><?= htmlspecialchars($row['complaint_description']) ?></td>
                        <td><?= date("d M Y", strtotime($row['complaint_date'])) ?></td>
                        <td>
                            <?php
                            $status = strtolower($row['complaint_status']);
                            echo "<span class='status $status'>" . ucfirst($status) . "</span>";
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No complaints registered yet.</td>
                </tr>
            <?php endif; ?>
        </table>
        <div class="back-link">
            <a href="../index.php"><i class="ri-arrow-left-line"></i> Back to Home</a>
        </div>
    </div>
    <script>
        setInterval(function () {
            location.reload();

        }, 120000);
    </script>
</body>

</html>