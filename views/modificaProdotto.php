<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Modifica prodotto</title>
</head>
<body>
    <!-- FORM -->
    <form method="POST" action="index.php?pagina=prodotti&azione=aggiorna">
        <!-- hidden perche non devo poter modificare l'ID ma solo gli altri campi-->
        <input type="hidden" name="id_prodotto" value="<?php echo htmlspecialchars($prodotto_singolo['id_prodotto']) ?>">
        <!-- text o number con il value perche devo poter modificare i campi-->
        <input type="text" name="categoria" value="<?php echo htmlspecialchars($prodotto_singolo['categoria']) ?>">
        <input type="text" name="nome" value="<?php echo htmlspecialchars($prodotto_singolo['nome']) ?>">
        <input type="number" step="0.01" name="prezzo_acquisto" value="<?php echo htmlspecialchars($prodotto_singolo['prezzo_acquisto']) ?>">
        <input type="number" step="0.01" name="prezzo_vendita" value="<?php echo htmlspecialchars($prodotto_singolo['prezzo_vendita']) ?>">
        <input type="number" name="quantita_in_magazzino" value="<?php echo htmlspecialchars($prodotto_singolo['quantita_in_magazzino']) ?>">
        <input type="number" name="soglia_minima" value="<?php echo htmlspecialchars($prodotto_singolo['soglia_minima']) ?>">
        <!-- Bottone Modifica-->
        <button type="submit">Modifica</button>
    </form>
</body>
</html>