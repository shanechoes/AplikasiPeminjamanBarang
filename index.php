<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #6fb7e9;
            /* biru pastel */
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background-color: #fff3e0;
            /* cream */
            width: 320px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 6px 6px 0 #333;
        }

        h2 {
            text-align: center;
            background-color: #ffd54f;
            /* kuning pastel */
            padding: 12px;
            border-radius: 18px;
            margin-bottom: 15px;
        }

        label {
            font-weight: 600;
            color: #444;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 12px;
            border: 2px solid #333;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #ff8a80;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            border-radius: 15px;
            border: none;
            background-color: #f8bbd0;
            /* pink pastel */
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 4px 4px 0 #333;
        }

        button:hover {
            background-color: #f48fb1;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <h2>LOGIN</h2>

        <?php if (isset($_GET['pesan'])): ?>
            <script>
                // Memunculkan popup bawaan browser
                alert("<?= htmlspecialchars($_GET['pesan']); ?>");

                // Membersihkan URL agar popup tidak muncul lagi saat di-refresh
                window.history.replaceState({}, document.title, window.location.pathname);
            </script>
        <?php endif; ?>


        <form action="auth/proses_login.php" method="POST">
            <label>Username</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password</label><br>
            <input type="password" name="password" required><br>

            <button type="submit">Masuk</button>
        </form>
    </div>

</body>

</html>