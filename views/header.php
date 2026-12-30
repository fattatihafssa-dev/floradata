
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloraDesk | Administration</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f7f1;
            color: #263b2c;
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        header {
            background: #ffffff;
            padding: 25px 35px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 4px 20px rgba(40, 70, 45, 0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            background: #e6f0e4;
            color: #34734a;
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 25px;
        }

        h1 {
            font-size: 25px;
            color: #285638;
        }

        .subtitle {
            color: #89958a;
            font-size: 13px;
            margin-top: 4px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        nav a {
            text-decoration: none;
            color: #536957;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        nav a:hover {
            background: #eaf2e8;
            color: #285638;
        }

        main {
            margin-top: 35px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #839084;
            font-size: 14px;
        }

        .messages {
            background: #e8f4e8;
            border: 1px solid #c9e4cc;
            color: #28723b;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .succes {
            color: #28723b;
        }

        .erreur {
            color: #c0392b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(40, 70, 45, 0.05);
        }

        th {
            background: #eaf2e8;
            color: #285638;
            text-align: left;
            font-weight: 600;
        }

        td, th {
            padding: 15px;
            border-bottom: 1px solid #edf1eb;
        }

        .critique {
            background: #fff0ed;
        }

        footer {
            text-align: center;
            margin-top: 45px;
            color: #9aa69b;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            header {
                padding: 20px;
            }

            nav {
                width: 100%;
            }

            nav a {
                flex: 1;
                text-align: center;
                padding: 10px 8px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header>
        <div class="brand">
            <div class="brand-icon">🌿</div>

            <div>
                <h1>FloraDesk</h1>
                <p class="subtitle">Administration · Gestion de pépinière</p>
            </div>
        </div>

        <nav>
            <a href="/dashboard/index.php">Tableau de bord</a>
            <a href="/plants/index.php">Plantes</a>
            <a href="/orders/index.php">Commandes</a>
        </nav>
    </header>

    <main>

        <section class="welcome">
            <h2>Bienvenue sur FloraDesk 👋</h2>
            <p>Gérez votre pépinière et suivez vos activités en un seul endroit.</p>
        </section>

        <?php if (isset($_SESSION['message'])) : ?>
            <div class="messages succes">
                <?= e($_SESSION['message']) ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

    </main>

    <footer>
        &copy; <?= date('Y') ?> FloraDesk · Gestion intelligente de votre pépinière 🌱
    </footer>

</div>

</body>
</html>
