<?php
session_start();

// ===== DATABASE CONNECTION =====
$conn = new mysqli("localhost", "root", "", "mywebsite3");
if ($conn->connect_error) die("Connection failed");

$siteName = "My Website";

// ===== LOGIN HANDLER =====
$loggedIn = false;

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $phone = $_POST['phone']; // phone acts as password

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND phone=?");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $result_login = $stmt->get_result();

    if ($result_login->num_rows > 0) {
        $_SESSION['user_email'] = $email;
        $loggedIn = true;
    } else {
        $error = "Invalid email or phone";
    }
} elseif (isset($_SESSION['user_email'])) {
    $loggedIn = true;
}

// ===== LOGOUT =====
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $siteName; ?></title>

    <!-- 
    DEVICE NOTES
    =========================
    PHONE  : max-width 600px
    TABLET : 601px - 1024px
    PC     : 1025px and above
    -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* ===== ALL DEVICES ===== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f9f9f9;
            color: #333;
        }

        /* HEADER */
        header {
            background: #222;
            color: #fff;
            padding: 15px 20px;
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        header h1 {
            font-size: 24px;
        }

        /* NAV LINKS */
        nav a {
            color: #fff;
            margin-left: 15px;
            text-decoration: none;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #f39c12;
        }

        /* HAMBURGER */
        .hamburger {
            display: none;
            font-size: 28px;
            cursor: pointer;
        }

        /* NAV LOGIN / LOGOUT */
        .nav-login {
            display: inline-block;
            margin-left: 20px;
        }

        .nav-login-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .nav-login-form input {
            padding: 5px 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .nav-login-form button {
            padding: 5px 10px;
            border-radius: 4px;
            border: none;
            background: #f39c12;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
        }

        .nav-login-form button:hover {
            background: #e67e22;
        }

        .logout-link {
            margin-left: 20px;
            color: #f39c12;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-link:hover {
            color: #fff;
        }

        /* MAIN */
        main {
            padding: 30px 20px;
            min-height: 60vh;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background: #222;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        /* FORM */
        form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        form button {
            padding: 10px 20px;
            background: #222;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        form button:hover {
            background: #f39c12;
            color: #000;
        }

        /* FOOTER */
        footer {
            background: #f2f2f2;
            text-align: center;
            padding: 15px;
            margin-top: 20px;
        }

        /* ===== PHONE ===== */
        @media (max-width: 600px) {
            .hamburger {
                display: block;
            }

            nav {
                display: none;
                width: 100%;
                margin-top: 10px;
            }

            nav a {
                display: block;
                margin: 8px 0;
            }

            nav.active {
                display: block;
            }

            .header-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            table,
            th,
            td {
                font-size: 14px;
            }

            form input,
            form button {
                font-size: 14px;
            }

            .nav-login-form {
                flex-direction: column;
                width: 100%;
                margin-top: 10px;
            }

            .nav-login-form input,
            .nav-login-form button {
                width: 100%;
            }

            .logout-link {
                display: block;
                margin: 10px 0 0 0;
            }
        }

        /* ===== TABLET ===== */
        @media (min-width: 601px) and (max-width: 1024px) {
            main {
                padding: 40px 30px;
            }
        }

        /* ===== PC ===== */
        @media (min-width: 1025px) {
            main {
                max-width: 1100px;
                margin: auto;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="header-inner">
            <h1><?php echo $siteName; ?></h1>

            <div class="hamburger" onclick="toggleMenu()">☰</div>

            <nav id="menu">
                <a href="#" onclick="loadPage('home')">Home</a>
                <a href="#" onclick="loadPage('about')">About</a>
                <a href="#" onclick="loadPage('contact')">Contact</a>

                <?php if (!$loggedIn) { ?>
                    <!-- LOGIN FORM inside nav -->
                    <div class="nav-login">
                        <form method="POST" class="nav-login-form">
                            <input type="email" name="email" placeholder="Email" required>
                            <input type="text" name="phone" placeholder="Phone" required>
                            <button type="submit" name="login">Login</button>
                        </form>
                    </div>
                <?php } else { ?>
                    <!-- LOGOUT LINK -->
                    <a href="?logout=1" class="logout-link">Logout (<?php echo $_SESSION['user_email']; ?>)</a>
                <?php } ?>

            </nav>
        </div>
    </header>

    <!-- MAIN -->
    <main>
        <div id="data-container">
            <?php if ($loggedIn) include "home.php"; ?>
        </div>
    </main>


    <!-- FOOTER -->
    <footer>
        <p>© <?php echo date("Y"); ?> <?php echo $siteName; ?></p>
    </footer>
    <script>
        // Hamburger toggle (phone)
        function toggleMenu() {
            document.getElementById("menu").classList.toggle("active");
        }

        // AJAX page loader
        function loadPage(page) {
            fetch(page + ".php")
                .then(response => response.text())
                .then(data => {
                    document.getElementById("data-container").innerHTML = data;
                })
                .catch(err => {
                    document.getElementById("data-container").innerHTML = "<p>Error loading page</p>";
                });
        }
    </script>

</body>

</html>