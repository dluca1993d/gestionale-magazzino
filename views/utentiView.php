<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Login</title>
</head>
<body>
    <!-- Form di Login-->
    <form method="POST" action="/gestionale_magazzino/index.php?pagina=login">
        <h2>USERNAME</h2>
        <input type="text" name="username">
        <h2>PASSWORD</h2>
        <input type="password" name="password">
        <button type="submit">Login</button>
    </form>
</body>
</html>