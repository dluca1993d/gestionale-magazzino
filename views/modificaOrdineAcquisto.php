<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Modifica ordine acquisto</title>
</head>
<body>
    <!-- FORM -->
    <form method="POST" action="index.php?pagina=ordini&azione=aggiorna">
        <!-- hidden perche non devo poter modificare l'ID ma solo gli altri campi-->
        <input type="hidden" name="id_ordine" value="<?php echo htmlspecialchars($ordine_singolo['id_ordine']) ?>">
        <!-- text o number con il value perche devo poter modificare i campi-->
         <!-- non inserisco id_cliente in quanto questo e` il file per acquisti-->
        <input type="text" name="id_fornitore" value="<?php echo htmlspecialchars($ordine_singolo['id_fornitore']) ?>">
        <input type="text" name="data_ordine" value="<?php echo htmlspecialchars($ordine_singolo['data_ordine']) ?>">
        <input type="text" name="tipo_ordine" value="<?php echo htmlspecialchars($ordine_singolo['tipo_ordine']) ?>">
        <!-- Bottone Modifica-->
        <button type="submit">Modifica</button>
    </form>
</body>
</html>