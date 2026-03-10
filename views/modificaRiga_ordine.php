<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Modifica riga ordine</title>
</head>
<body>
    <!-- FORM -->
    <form method="POST" action="index.php?pagina=righe_ordine&azione=aggiorna">
        <!-- hidden perche non devo poter modificare l'ID ma solo gli altri campi-->
        <input type="hidden" name="id_riga_ordine" value="<?php echo htmlspecialchars($riga_ordine_singolo['id_riga_ordine']) ?>">
        <!-- text o number con il value perche devo poter modificare i campi-->
        <input type="number" name="id_ordine" value="<?php echo htmlspecialchars($riga_ordine_singolo['id_ordine']) ?>">
        <input type="number" name="id_prodotto" value="<?php echo htmlspecialchars($riga_ordine_singolo['id_prodotto']) ?>">
        <input type="number" name="quantita" value="<?php echo htmlspecialchars($riga_ordine_singolo['quantita']) ?>">
        <input type="number" name="prezzo" value="<?php echo htmlspecialchars($riga_ordine_singolo['prezzo']) ?>">
        <!-- Bottone Modifica-->
        <button type="submit">Modifica</button>
    </form>
</body>
</html>