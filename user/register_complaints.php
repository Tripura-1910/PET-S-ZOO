<?php
session_start();
include("../includes/db/config.php"); // Your database connection

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}

$products = [];

$stmt = $conn->prepare("
   SELECT DISTINCT  p.product_id ,p.product_name FROM order_items oi
   JOIN products p ON oi.product_id= p.product_id WHERE  oi.user_id = ?
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$stmt->close();

// Check if form submitted
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['name']; // Make sure you set this during login
    $product_id = intval($_POST['product_id']);

    $subject = trim($_POST['complaint_subject']);
    $description = trim($_POST['complaint_description']);

    // Validation (you can add more)
    // if (empty($subject) || empty($description)) {
    // echo "<script>alert('All fields are required!'); window.history.back();</script>";
    // exit();
    //}

    // Prepare & insert
    $stmt = $conn->prepare("INSERT INTO complaints (user_id, user_name, product_id ,complaint_subject, complaint_description) VALUES (?, ?, ?, ?,?)");
    $stmt->bind_param("isiss", $user_id, $user_name, $product_id, $subject, $description);

    if ($stmt->execute()) {
        echo "<script>alert('Complaint registered successfully!'); window.location.href='user_complaints.php';</script>";
    } else {
        echo "<script>alert('Error registering complaint.'); window.history.back();</script>";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register a Complaint | Pet's zoo</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fefefeff, #001700ff);
            min-height: 100vh;
            margin: 0;

            justify-content: center;
            align-items: center;
        }

        .formboxy {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fefefeff, #001700ff);
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .complaint-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .complaint-container h2 {
            color: #02370eff;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .complaint-container input,
        .complaint-container select,
        .complaint-container textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #9b9c9bff;
            border-radius: 10px;
            outline: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .complaint-container input:focus,
        .complaint-container select:focus,
        .complaint-container textarea:focus {
            border-color: #084a0dff;
            box-shadow: 0 0 5px rgba(33, 2, 10, 0.3);
        }

        .complaint-container button {
            background-color: #135803ff;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }

        .complaint-container button:hover {
            background-color: #e6004c;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <?php include 'user_nav.php'; ?>

    <div class="formboxy">
        <div class="complaint-container">
            <h2>Register a Complaint</h2>
            <form action="" method="POST">
                <label for="product">Select Product:</label>
                <select id="product" name="product_id" required>
                    <option value="">--Choose Products--</option>
                    <?php foreach ($products as $prod): ?>
                        <option value="<?= $prod['product_id']; ?>"><?= htmlspecialchars($prod['product_name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="complaint_subject" placeholder="Complaint Subject" required>

                <select name="complaint_category" required>
                    <option value="">Select Complaint Category</option>
                    <option value="Delivery Issue">Delivery Issue</option>
                    <option value="Damaged Product">Damaged Product</option>
                    <option value="Late Delivery">Late Delivery</option>
                    <option value="Product Missing">Product Missing</option>
                    <option value="Other">Other</option>
                </select>

                <textarea name="complaint_description" rows="5" placeholder="Describe your complaint in detail..."
                    required></textarea>

                <button type="submit" name="submit" id="submit">Submit Complaint</button>
            </form>
        </div>

    </div>
</body>

</html>