<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Modifica cliente</title>
</head>
<body>
    <!-- FORM -->
    <form method="POST" action="index.php?pagina=clienti&azione=aggiorna">
        <!-- hidden perche non devo poter modificare l'ID ma solo gli altri campi-->
        <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($cliente_singolo['id_cliente']) ?>">
        <!-- text o number con il value perche devo poter modificare i campi-->
        <input type="text" name="nome_cliente" value="<?php echo htmlspecialchars($cliente_singolo['nome_cliente']) ?>">
        <input type="text" name="p_iva_cliente" value="<?php echo htmlspecialchars($cliente_singolo['p_iva_cliente']) ?>">
        <input type="text" name="tel_cliente" value="<?php echo htmlspecialchars($cliente_singolo['tel_cliente']) ?>">
        <input type="text" name="email_cliente" value="<?php echo htmlspecialchars($cliente_singolo['email_cliente']) ?>">
        <!-- Bottone Modifica-->
        <button type="submit">Modifica</button>
    </form>
</body>
</html>