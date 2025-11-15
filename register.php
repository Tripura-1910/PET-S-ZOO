<?php
session_start();
include("includes/db/config.php");

// --- Helper functions ---
function json_response($arr) {
    header('Content-Type: application/json');
    echo json_encode($arr);
    exit;
}

function is_disposable_domain($email) {
    $disposable = [
        'mailinator.com','10minutemail.com','tempmail.com','guerrillamail.com','trashmail.com'
    ];
    $parts = explode('@', $email);
    if (count($parts) !== 2) return true;
    $domain = strtolower($parts[1]);
    return in_array($domain, $disposable, true);
}

function password_strength_check($password, $email_local = '') {
    $errors = [];

    if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters.";
    if (!preg_match('/[A-Z]/', $password)) $errors[] = "Include at least one uppercase letter.";
    if (!preg_match('/[a-z]/', $password)) $errors[] = "Include at least one lowercase letter.";
    if (!preg_match('/[0-9]/', $password)) $errors[] = "Include at least one digit.";
    if (!preg_match('/[\W_]/', $password)) $errors[] = "Include at least one special character.";

    if ($email_local !== '' && stripos($password, $email_local) !== false) {
        $errors[] = "Password must not contain your email username.";
    }

    $common = ['123456','password','12345678','qwerty','abc123','111111','123456789','12345','1234','password1'];
    foreach ($common as $c) {
        if (strcasecmp($password, $c) === 0) {
            $errors[] = "Password is too common.";
            break;
        }
    }

    if (preg_match('/(.)\1\1\1+/', $password)) $errors[] = "Avoid long repeated characters.";
    // repeated subsequences
    $plen = strlen($password);
    for ($len = 3; $len <= floor($plen/2); $len++) {
        for ($i = 0; $i + 2*$len <= $plen; $i++) {
            if (substr($password,$i,$len) === substr($password,$i+$len,$len)) {
                $errors[] = "Avoid repeated sequences in password.";
                break 2;
            }
        }
    }

    return $errors;
}

function is_valid_image($file) {
    if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) 
        return "No file uploaded or upload error.";
    
    $maxSize = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $maxSize) 
        return "File too large. Max 2MB allowed.";
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    // ✅ allow more JPG variants
    $allowed = [
        'image/jpeg',
        'image/jpg',
        'image/pjpeg',
        'image/png',
        'image/gif'
    ];

    if (!in_array(strtolower($mime), $allowed, true)) {
        return "Invalid image type. Use JPG, PNG or GIF.";
    }
    return true;
}

function make_unique_filename($original) {
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    $name = pathinfo($original, PATHINFO_FILENAME);
    $safe = preg_replace('/[^A-Za-z0-9_-]/', '_', $name);
    return $safe . '' . time() . '' . bin2hex(random_bytes(4)) . '.' . $ext;
}

// AJAX realtime validation endpoint
if (isset($_POST['ajax_validate'])) {
    $field = $_POST['field'] ?? '';
    $value = trim($_POST['value'] ?? '');

    if ($field === 'email') {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            json_response(['valid' => false, 'msg' => 'Invalid email format.']);
        }
        if (is_disposable_domain($value)) json_response(['valid'=>false,'msg'=>'Disposable email addresses are not allowed.']);
        $domain = substr(strrchr($value, "@"), 1);
        if ($domain === false || $domain === '') json_response(['valid'=>false,'msg'=>'Invalid email domain.']);
        if (!checkdnsrr($domain,'MX') && !checkdnsrr($domain,'A')) {
            json_response(['valid'=>false,'msg'=>'Email domain does not appear to accept mail.']);
        }

        // check uniqueness in users table
        $exists = false;
        $stmt = $conn->prepare("SELECT 1 FROM users WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $value);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) $exists = true;
            $stmt->close();
        }
        // also check admin
        if (!$exists) {
            $stmt = $conn->prepare("SELECT 1 FROM admin WHERE admin_email = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('s', $value);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) $exists = true;
                $stmt->close();
            }
        }

        json_response(['valid' => true, 'msg' => 'Email looks good.', 'exists' => $exists]);
    }

    if ($field === 'password') {
        $email = $_POST['email'] ?? '';
        $email_local = '';
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) $email_local = explode('@', $email)[0];
        $errs = password_strength_check($value, $email_local);
        if (!empty($errs)) json_response(['valid' => false, 'msg' => implode(' ', $errs)]);
        // quick strength score
        $classes = 0;
        if (preg_match('/[a-z]/', $value)) $classes++;
        if (preg_match('/[A-Z]/', $value)) $classes++;
        if (preg_match('/[0-9]/', $value)) $classes++;
        if (preg_match('/[\W_]/', $value)) $classes++;
        $score = strlen($value) * $classes;
        $strength = $score > 60 ? 'strong' : ($score > 40 ? 'good' : 'weak');
        json_response(['valid'=>true,'msg'=>'Password OK.','strength'=>$strength]);
    }

    if ($field === 'phone') {
        $clean = preg_replace('/\D+/', '', $value);
        if (strlen($clean) !== 10) json_response(['valid'=>false,'msg'=>'Enter a valid 10-digit phone number.']);
        json_response(['valid'=>true,'msg'=>'Phone looks fine.']);
    }

    if ($field === 'pincode') {
        $clean = preg_replace('/\D+/', '', $value);
        if (strlen($clean) !== 6) json_response(['valid'=>false,'msg'=>'Enter a valid 6-digit pincode.']);
        json_response(['valid'=>true,'msg'=>'Pincode OK.']);
    }

    json_response(['valid'=>false,'msg'=>'Unknown field']);
}

// --- Registration handling ---
$register_mssg = '';
if (isset($_POST['register'])) {
    // sanitize inputs
    $Name = trim($_POST['name'] ?? '');
    $Email = trim($_POST['email'] ?? '');
    $Password = $_POST['password'] ?? '';
    $Confirmpassword = $_POST['cpassword'] ?? '';
    $Gender = $_POST['gender'] ?? '';
    $Contact = trim($_POST['phone'] ?? '');
    $Address = trim($_POST['address'] ?? '');
    $Pincode = trim($_POST['pincode'] ?? '');

    // Basic required checks
    if ($Name === '' || $Email === '' || $Password === '' || $Confirmpassword === '' || $Gender === '' || $Contact === '' || $Address === '' || $Pincode === '') {
        $register_mssg = "Please fill all required fields.";
    }
    // Email format and disposable
    elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $register_mssg = "Invalid email format.";
    }
    elseif (is_disposable_domain($Email)) {
        $register_mssg = "Disposable email addresses are not allowed.";
    }
    else {
        // Unique email check
        $exists = false;
        $stmt = $conn->prepare("SELECT 1 FROM users WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $Email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) $exists = true;
            $stmt->close();
        }
        if (!$exists) {
            $stmt = $conn->prepare("SELECT 1 FROM admin WHERE admin_email = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('s', $Email);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) $exists = true;
                $stmt->close();
            }
        }
        if ($exists) {
            $register_mssg = "Email already registered. Try logging in.";
        }
    }

    // Password checks
    if ($register_mssg === '') {
        if ($Password !== $Confirmpassword) {
            $register_mssg = "Password and Confirm Password do not match.";
        } else {
            $email_local = explode('@', $Email)[0] ?? '';
            $pw_errs = password_strength_check($Password, $email_local);
            if (!empty($pw_errs)) $register_mssg = implode(' ', $pw_errs);
        }
    }

    // Phone check
    if ($register_mssg === '') {
        $cleanPhone = preg_replace('/\D+/', '', $Contact);
        if (strlen($cleanPhone) !== 10) $register_mssg = "Enter a valid 10-digit phone number.";
    }

    // Pincode check (India: 6 digits)
    if ($register_mssg === '') {
        $cleanPin = preg_replace('/\D+/', '', $Pincode);
        if (strlen($cleanPin) !== 6) $register_mssg = "Enter a valid 6-digit pincode.";
    }

    // Image upload validation
    $uploaded_name = '';
    if ($register_mssg === '') {
        if (!isset($_FILES['profile_image'])) {
            $register_mssg = "Profile image is required.";
        } else {
            $validImage = is_valid_image($_FILES['profile_image']);
            if ($validImage !== true) {
                $register_mssg = $validImage; // error message
            } else {
                $unique = make_unique_filename($_FILES['profile_image']['name']);
                $targetDir = 'includes/images/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
                $dest = $targetDir . $unique;
                if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $dest)) {
                    $register_mssg = "Failed to save uploaded image. Check permissions.";
                } else {
                    $uploaded_name = $unique;
                }
            }
        }
    }

    // Final insert
    if ($register_mssg === '') {
        $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);
        $hashedConfirm = password_hash($Confirmpassword, PASSWORD_DEFAULT); // kept for compatibility with your DB column

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, cpassword, gender, phone, address, pincode, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sssssssss', $Name, $Email, $hashedPassword, $hashedConfirm, $Gender, $cleanPhone, $Address, $cleanPin, $uploaded_name);
            if ($stmt->execute()) {
              echo "<script>alert('Registered successfully.');window.location.href='log.php';</script>";
                
                 exit;
            } else {
                $register_mssg = "Database error during registration. Try again later.";
                // remove uploaded file on failure
                @unlink($dest);
            }
            $stmt->close();
        } else {
            $register_mssg = "Server error (prepare failed). Try again later.";
            @unlink($dest);
        }
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body {
            background: linear-gradient(to bottom right, #d2facdff, #055001ff);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;

        }

        body::before {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            background: url('https://cdn-icons-png.flaticon.com/512/616/616408.png') no-repeat center/contain;
            opacity: 0.1;
            top: 20%;
            left: 10%;
            transform: rotate(-30deg);
        }

        body::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            background: url('https://cdn-icons-png.flaticon.com/512/616/616408.png') no-repeat center/contain;
            opacity: 0.1;
            bottom: 10%;
            right: 15%;
            transform: rotate(20deg);
        }


        .wrapper {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);
        }

        .wrapper h2 {
            margin-bottom: 30px;
            color: #444;
            font-size: 28px;
            text-align: center;
        }

        .form-toggle {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-weight: bold;
            color: #2e7d32;
            font-size: 18px;
        }

        .form-toggle a {
            text-decoration: none;
            color: #2e7d32;
        }

        .form-toggle a.active {
            color: #fff;
            background: #2e7d32;
            padding: 8px 16px;
            border-radius: 6px;
        }

        form {
            display: none;
        }

        form.active {
            display: block;
        }

        .form-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .form-group {
            flex: 1 1 45%;
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            flex: 1 1 100%;
        }

        input,
        select,
        textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 5px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"],
        input[type="button"] {
            background: #2e7d32;
            color: white;
            border: none;
            cursor: pointer;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            transition: background 0.3s;
        }

        input[type="submit"]:hover,
        input[type="button"]:hover {
            background: #256c2c;
        }

        #loginMsg {
            color: red;
            margin-top: 10px;
        }


        .success {
            color: #1feb14ff;
            margin-bottom: 15px;
            text-align: center;
            background: #ffe5e5;
            border: 1px solid #073001ff;
            padding: 10px;
            border-radius: 5px;
        }

        .note {
            font-size: 16px;
            color: #555;
            margin-top: 10px;
            text-align: center;
        }

        .note a {
            color: #266217ff;
            text-decoration: none;
            font-weight: bold;
        }

        .note a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-grid {
                flex-direction: column;
            }

            .form-group {
                flex: 1 1 100%;
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <div class="note">Already have an account? <a href="log.php">Login</a></div>
        <!-- Register Form -->
        <form id="registerForm" class="active" action="" method="post" enctype="multipart/form-data">
            <h2>🐾 Welcome to Pet's Zoo 🐾<br>Register</h2>
            <?php if (!empty($register_mssg)): ?>
                <div class="success"><?php echo htmlspecialchars($register_mssg); ?></div>
            <?php endif; ?>
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="cpassword" placeholder="Confirm Password" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
              <div class="form-group">
    <label>Phone Number</label>
    <input type="text" name="phone" placeholder="Phone Number" required pattern="\d{10}" maxlength="10" title="Enter a valid 10-digit phone number">
</div>
                <div class="form-group full">
                    <label>Address</label>
                    <textarea name="address" placeholder="Address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Pincode</label>
                    <input type="text" name="pincode" placeholder="Pincode" required>
                </div>
                <div class="form-group full">
                    <label>Profile Image</label>
                    <input type="file" name="profile_image" required>
                </div>
            </div>
            <input type="submit" name="register" value="Register">
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const registerForm = document.getElementById('registerForm');
        const showRegister = document.getElementById('showRegister');
        const showLogin = document.getElementById('showLogin');

        if (showRegister) {
            showRegister.addEventListener('click', () => {
                registerForm.classList.add('active');
                showRegister.classList.add('active');
                showLogin?.classList.remove('active');
            });
        }

        if (showLogin) {
            showLogin.addEventListener('click', () => {
                registerForm.classList.remove('active');
                showLogin.classList.add('active');
                showRegister?.classList.remove('active');
            });
        }
    </script>

</body>

</html>