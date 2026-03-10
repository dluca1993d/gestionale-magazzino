<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Prodotti</title>
</head>
<body>
    <!-- NAVBAR -->
    <?php require __DIR__ . "/navbar.php" ?>
    <div>
        <h2>PRODOTTI</h2>
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>

                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID PRODOTTO</th>
                        <th>CATEGORIA</th>
                        <th>NOME</th>
                        <th>PREZZO ACQUISTO</th>
                        <th>PREZZO VENDITA</th>
                        <th>QUANTITA` IN MAGAZZINO</th>
                        <th>SOGLIA MINIMA</th>
                        <th>AZIONI</th>
                    </tr>
                </thead>

                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE-->
                    <!--iterazione degli array chiave->valore ($prodotti->$prodotto)-->
                    <?php foreach ($prodotti as $prodotto) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($prodotto ["id_prodotto"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["categoria"] )?></td>
                        <td><?php echo htmlspecialchars($prodotto ["nome"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["prezzo_acquisto"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["prezzo_vendita"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["quantita_in_magazzino"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["soglia_minima"] )?></td>
                        <td>
                            <!--MODIFICA-->
                            <!--rimanda alla pagina index.php dove si puo selezionare il singolo prodotto da modificare-->
                            <a href="index.php?pagina=prodotti&azione=leggiPerId&id_prodotto=<?php echo htmlspecialchars($prodotto['id_prodotto']) ?>">Modifica</a>
                            
                            <!--ELIMINA-->
                            <!--Invia i dati a index.php che chiama il metodo elimina() nel controller-->
                            <form method="POST" action="index.php?pagina=prodotti&azione=elimina">
                                <!--quando l'utente clicca Elimina su una riga, invia l'id di quel prodotto specifico al controller-->
                                <input type="hidden" name="id_prodotto" value="<?php echo htmlspecialchars($prodotto['id_prodotto']) ?>">
                                <button>Elimina</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody> 
            </table>
        </div>
        <!--AGGIUNGI-->
        <!-- Invia i dati a index.php che chiama il metodo crea() nel controller -->
        <form method="POST" action="index.php?pagina=prodotti&azione=crea">
            <!-- Non metto il value perche non voglio campi pre-compilati, devono essere vuoti per aggiungere un prodotto-->
            <input type="text" name="categoria" placeholder="Categoria">
            <input type="text" name="nome" placeholder="Nome">
            <input type="number" step="0.01" name="prezzo_acquisto" placeholder="Prezzo d'acquisto">
            <input type="number" step="0.01" name="prezzo_vendita" placeholder="Prezzo di vendita">
            <input type="number" name="quantita_in_magazzino" placeholder="Quantità in magazzino">
            <input type="number" name="soglia_minima" placeholder="Soglia minima">
            <button type="submit">Aggiungi</button>
        </form>
    </div>
</body>
</html>