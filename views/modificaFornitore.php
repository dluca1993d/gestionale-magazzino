<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Modifica fornitore</title>
</head>
<body>
    <!-- FORM -->
    <form method="POST" action="index.php?pagina=fornitori&azione=aggiorna">
        <!-- hidden perche non devo poter modificare l'ID ma solo gli altri campi-->
        <input type="hidden" name="id_fornitore" value="<?php echo htmlspecialchars($fornitore_singolo['id_fornitore']) ?>">
        <!-- text o number con il value perche devo poter modificare i campi-->
        <input type="text" name="nome_fornitore" value="<?php echo htmlspecialchars($fornitore_singolo['nome_fornitore']) ?>">
        <input type="text" name="p_iva_fornitore" value="<?php echo htmlspecialchars($fornitore_singolo['p_iva_fornitore']) ?>">
        <input type="text" name="tel_fornitore" value="<?php echo htmlspecialchars($fornitore_singolo['tel_fornitore']) ?>">
        <input type="text" name="email_fornitore" value="<?php echo htmlspecialchars($fornitore_singolo['email_fornitore']) ?>">
        <!-- Bottone Modifica-->
        <button type="submit">Modifica</button>
    </form>
</body>
</html>