<?php
include("includes/db/config.php");
session_start();

// --- Utility functions for validation ---
function json_response($arr) {
    header('Content-Type: application/json');
    echo json_encode($arr);
    exit;
}

function is_disposable_domain($email) {
    // small sample list of disposable domains (extend as needed)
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

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Include at least one uppercase letter.";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Include at least one lowercase letter.";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Include at least one digit.";
    }
    if (!preg_match('/[\W_]/', $password)) {
        $errors[] = "Include at least one special character (e.g. !@#$%).";
    }

    // Reject if password contains the local part of the email
    if ($email_local !== '' && stripos($password, $email_local) !== false) {
        $errors[] = "Password must not contain your email username.";
    }

    // Reject common passwords (partial list; extend as needed)
    $common = [
        '123456','password','12345678','qwerty','abc123','111111','123456789','12345','1234','password1'
    ];
    foreach ($common as $c) {
        if (strcasecmp($password, $c) === 0) {
            $errors[] = "Password is too common; choose a stronger one.";
            break;
        }
    }

    // Reject long repeated sequences like 'aaaa', 'ababab', etc.
    if (preg_match('/(.)\1\1\1+/', $password)) {
        $errors[] = "Password has repeated characters — avoid long repeats.";
    }

    // Reject repeated subsequences (e.g. 'abcabcabc')
    foreach (range(3, (int)floor(strlen($password)/2)) as $len) {
        for ($i = 0; $i + 2*$len <= strlen($password); $i++) {
            $part = substr($password, $i, $len);
            $next = substr($password, $i+$len, $len);
            if ($part === $next) {
                $errors[] = "Avoid repeated sequences in password.";
                break 2;
            }
        }
    }

    return $errors;
}

// --- AJAX realtime validation endpoint ---
// Frontend can call this endpoint via POST with:
// { ajax_validate: 1, field: 'email', value: '...' }
// or { ajax_validate: 1, field: 'password', value: '...', email: 'optional user email to check local part' }
if (isset($_POST['ajax_validate'])) {
    $field = isset($_POST['field']) ? $_POST['field'] : '';
    $value = isset($_POST['value']) ? trim($_POST['value']) : '';

    if ($field === 'email') {
        $email = $value;
        // basic format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_response(['valid' => false, 'msg' => 'Invalid email format.']);
        }

        // disposable domain check
        if (is_disposable_domain($email)) {
            json_response(['valid' => false, 'msg' => 'Disposable email addresses are not allowed.']);
        }

        // MX record check (best-effort)
        $domain = substr(strrchr($email, "@"), 1);
        if ($domain === false || $domain === '') {
            json_response(['valid' => false, 'msg' => 'Invalid email domain.']);
        }
        if (!checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
            json_response(['valid' => false, 'msg' => 'Email domain does not appear to accept mail (no MX/A records).']);
        }

        // Check existence in DB (users/admin)
        $exists = false;
        // check users
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) $exists = true;
            $stmt->close();
        }
        // check admin only if not found in users
        if (!$exists) {
            $stmt = $conn->prepare("SELECT admin_id FROM admin WHERE admin_email = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) $exists = true;
                $stmt->close();
            }
        }

        // Return result. If you want to only allow existing emails for login, return exists:true
        json_response([
            'valid' => true,
            'msg' => 'Email format OK.',
            'exists' => $exists
        ]);
    }

    else if ($field === 'password') {
        $password = $value;
        $email_for_local = isset($_POST['email']) ? $_POST['email'] : '';
        $email_local = '';
        if ($email_for_local && filter_var($email_for_local, FILTER_VALIDATE_EMAIL)) {
            $email_local = explode('@', $email_for_local)[0];
        }

        $errs = password_strength_check($password, $email_local);
        if (!empty($errs)) {
            json_response(['valid' => false, 'msg' => implode(' ', $errs)]);
        } else {
            // optional entropy-like hint (very rough)
            $classes = 0;
            if (preg_match('/[a-z]/', $password)) $classes++;
            if (preg_match('/[A-Z]/', $password)) $classes++;
            if (preg_match('/[0-9]/', $password)) $classes++;
            if (preg_match('/[\W_]/', $password)) $classes++;
            $score = strlen($password) * $classes;
            $strength = $score > 60 ? 'strong' : ($score > 40 ? 'good' : 'weak');

            json_response(['valid' => true, 'msg' => 'Password looks good.', 'strength' => $strength]);
        }
    }

    // Unknown field
    json_response(['valid' => false, 'msg' => 'Unknown validation field.']);
}

// --- Login processing (when form submitted) ---
$login_error = '';
if (isset($_POST['btn-submit'])) {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Basic server-side validation before DB ops
    if ($email === '' || $password === '') {
        $login_error = "Please fill both fields.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $login_error = "Invalid email format.";
    } else {
        // Try fetch user by email using prepared statement
        $stmt = $conn->prepare("SELECT user_id, name, password FROM users WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $res = $stmt->get_result();
            $data = $res->fetch_assoc();
            $stmt->close();

            if ($data) {
                // Verify hashed password
                if (password_verify($password, $data['password'])) {
                    // Update user_status to Active after login
                    $updateStmt = $conn->prepare("UPDATE users SET user_status = 'Active' WHERE user_id = ?");
                    if ($updateStmt) {
                        $updateStmt->bind_param('i', $data['user_id']);
                        $updateStmt->execute();
                        $updateStmt->close();
                    }

                    $_SESSION['user_id'] = $data['user_id'];
                    $_SESSION['name'] = $data['name'];
                    $redirect = isset($_SESSION['redirect_to']) ? $_SESSION['redirect_to'] : 'login_loader.php';
                    unset($_SESSION['redirect_to']);
                    header("Location: $redirect");
                    exit;
                } else {
                    $login_error = "Invalid email or password.";
                }
            } else {
                // Not a regular user — try admin
                $stmt = $conn->prepare("SELECT admin_id, admin_name, admin_password FROM admin WHERE admin_email = ? LIMIT 1");
                if ($stmt) {
                    $stmt->bind_param('s', $email);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $dataAdmin = $res->fetch_assoc();
                    $stmt->close();

                    if ($dataAdmin && password_verify($password, $dataAdmin['admin_password'])) {
                        $_SESSION['admin_id'] = $dataAdmin['admin_id'];
                        $_SESSION['admin_name'] = $dataAdmin['admin_name'];
                        header("Location: login_loader.php");
                        exit;
                    } else {
                        $login_error = "Invalid email or password.";
                    }
                } else {
                    // query prepare failed
                    $login_error = "Server error (admin lookup). Try again later.";
                }
            }
        } else {
            $login_error = "Server error (user lookup). Try again later.";
        }
    }
}
// end of backend
?>

<!DOCTYPE html>
<html>

<head>
    <title>Pet's Zoo | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>

             :root {
            --primary-color: #03310bff;
            --secondary-color: rgba(247, 247, 249, 1);
            --text-dark: #131212ff;
            --text-light: #3c3c3cff;
            --extra-light: #f5f6f5;
            --white: #ffffff;
            --max-width: 1500px;
            --header-font: "Merriweather", serif;



            /* Border radius */
            --border-radius-s: 8px;
            --border-radius-m: 30px;
            --border-radius-circle: 50%;

            /* Font size */
            --font-size-s: 0.9rem;
            --font-size-n: 1rem;
            --font-size-m: 1.12rem;
            --font-size-l: 1.5rem;
            --font-size-xl: 2rem;
            --font-size-xxl: 2.3rem;

            /* Font weight */
            --font-weight-normal: 400;
            --font-weight-medium: 500;
            --font-weight-semibold: 600;
            --font-weight-bold: 700;



        }

         * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
         

        }
        body {
            background: linear-gradient(to bottom right, #d2facdff, #055001ff);
            font-family: 'Segoe UI', sans-serif;
            overflow:hidden;
            height: 100vh;
            justify-content: center;
            align-items: center;
            margin: 0;
             z-index:-2;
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

        .mine {
              height: 100vh;
            justify-items: center;
            align-items: center;
            margin: 80px auto;
            width:100%;
              z-index: 0;
              position: relative;

            
        }

        .login-box {
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
            width: 680px;
          
            text-align: center;
           
        }

        .login-box h2 {
            margin-bottom: 30px;
            color: #444;
            font-size: 28px;
        }

        .login-box input {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #073801ff;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }

        .login-box input:focus {
            border-color: #2ae305ff;
            outline: none;
        }

        .login-box input[type="submit"] {
            background: #0a6703ff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .login-box input[type="submit"]:hover {
            background: #60c360ff;
        }

        .error {
            color: #e60000;
            margin-bottom: 15px;
            text-align: center;
            background: #ffe5e5;
            border: 1px solid #e60000;
            padding: 10px;
            border-radius: 5px;
        }

        .note {
            font-size: 14px;
            color: #555;
            margin-top: 10px;
        }

        .note a {
            color: #266217ff;
            text-decoration: none;
            font-weight: bold;
        }

        .note a:hover {
            text-decoration: underline;
        }

        


   


      

        .logo {
            font-size: 2rem;
            font-weight: 600;
            font-family: var(--header-font);

        }

        img {
            display: flex;
            width: 100%;
            border-radius: 20px;

        }

        a {
            text-decoration: none;
            transition: 0.3s;

        }

        ul {
            list-style: none;


        }

        html,
        body {
            scroll-behavior: smooth;



        }


        nav {
            margin-right: 80;
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: var(--max-width);
            margin-inline: auto;
            z-index: 10;

        }

        .nav_header {
            padding: 1rem;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: var(--primary-color);

        }

        .nav_logo .logo {
            color: var(--white);
        }



        .nav__menu__btn {
            font-size: 1.5rem;
            color: var(--white);
            cursor: pointer;
        }

        .nav__links {
            display: flex;
            flex-direction: column;
            background-color: rgba(1, 32, 6, 1);
            position: absolute;
            top: 65px;
            left: 0;
            width: 100%;
            padding: 2rem;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            transition: 0.5s;
              z-index: 3000;
            transform: translateY(-650px);
        }

        .nav__links.open {

            transform: translateY(0);
        }


        .nav__links a {
            font-weight: 400;
            color: var(--white);

        }








        @media (width>768px) {
            nav {
                position: isolate;
                padding: 2rem 1rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 2rem;
            }






            .nav_header {
                flex: 1;
                padding: 0;
                background-color: transparent;
            }

            .nav__menu__btn {
                display: none;
            }

            .nav_logo .logo {
                color: var(--primary-color);
                border-radius: 20px;
            }

            .nav__links {
                position: static;
                padding: 0;
                width: fit-content;
                flex-direction: row;
                gap: 3rem;
                background-color: transparent;
                transform: none;

            }

            .nav__links a {
                color: var(--text-dark);

            }

            .nav__links a:hover {
                color: var(--primary-color);
            }
        }

        @media (width<1000px) {

            
            .login-box {
                width:460px;
                max-width:100%;
            }
        }
    </style>
</head>

<body>
      <nav>
        <div class="nav_header">
            <div class="nav_logo">
                <i class="fa-light fa-fish-fins"></i>
                <a href="#" class="logo">Pet's zoo</a>
            </div>

            <div class="nav__menu__btn" id="menu-btn">
                <i class="ri-menu-line" id="i"></i>
            </div>
        </div>
        <ul class="nav__links" id="nav-links">
             <?php if(isset($_SESSION['user_id'])) : ?>
                <li><a href="user/user_profile.php"><i class="ri-user-2-fill"></i>Profile</a></li>
                <?php endif; ?>
            <li><a href="index.php"><i class="ri-home-smile-line"></i>Home</a></li>
            <?php if(isset($_SESSION['user_id'])) : ?>
           
            <li><a href="user/cart.php" onclick="return checkLogin3()"><i class="ri-shopping-cart-line"></i>Cart</a>
            </li>
             <li><a href="user/user_orders.php" onclick="return checkLogin4()"><i class="ri-list-unordered"></i>My
                    orders</a></li>
                   
                  
                    <?php else: ?>
                        <li><a href="log.php"><i class="ri-login-box-line"></i>Login</a></li>
            <?php endif; ?>
           
            <li><a href="user/search.php"><i class="ri-search-eye-line"></i>Search</a></li>
            


           
            <li><a href="user/pr.php"><i class="ri-product-hunt-line"></i>Products</a></li>
            <li><a href="learnmore.php"><i class="ri-questionnaire-line"></i>About</a></li>
            <li><a href="index.php#contact"><i class="ri-contacts-book-3-line"></i>Contact</a></li>
           
        </ul>







    </nav>
<div class="mine">
    
    <div class="login-box">
        <h2>🐾 Welcome to Pet's Zoo 🐾</h2>

        <?php if (!empty($login_error)): ?>
            <div class="error"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <input type="submit" name="btn-submit" id="btn-submit" value="Login">
        </form>

        <div class="note">Don't have an account? <a href="register.php">Register here</a></div>
        <div class="note"> Forgot password? <a href="user/forgot_password.php">Click here</a></div>

    </div>
    </div>
    
    <script>
        console.log("menu.js loaded");

        const menuBtn = document.getElementById("menu-btn");
        const navLinks = document.getElementById("nav-links");
        const menuBtnIcon = menuBtn.querySelector("i");

        menuBtn.addEventListener("click", (e) => {
            navLinks.classList.toggle("open");
            const isOpen = navLinks.classList.contains("open");
            menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line");
        });

        navLinks.addEventListener("click", (e) => {
            navLinks.classList.remove("open");
            menuBtnIcon.setAttribute("class", "ri-menu-line");
        });

    </script>

    <script>
    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');

    // validate email in real-time
    emailInput.addEventListener("blur", () => {
        const emailValue = emailInput.value.trim();
        if (!emailValue) return;
        fetch("log.php", {
            method: "POST",
            headers: {"Content-Type":"application/x-www-form-urlencoded"},
            body: new URLSearchParams({ ajax_validate: 1, field: "email", value: emailValue })
        })
        .then(r => r.json())
        .then(data => {
            console.log("Email validation:", data);
            if (!data.valid) {
                alert(data.msg);
            }
        });
    });

    // validate password in real-time
    passwordInput.addEventListener("blur", () => {
        const pwdValue = passwordInput.value;
        const emailValue = emailInput.value.trim();
        if (!pwdValue) return;
        fetch("log.php", {
            method: "POST",
            headers: {"Content-Type":"application/x-www-form-urlencoded"},
            body: new URLSearchParams({ ajax_validate: 1, field: "password", value: pwdValue, email: emailValue })
        })
        .then(r => r.json())
        .then(data => {
            console.log("Password validation:", data);
            if (!data.valid) {
                alert(data.msg);
            } else {
                console.log("Strength:", data.strength);
            }
        });
    });
</script>
</body>

</html>