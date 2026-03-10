<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Righe ordine</title>
</head>
<body>
    <!-- NAVBAR -->
    <?php require __DIR__ . "/navbar.php" ?>
    <div>
        <h2>RIGHE ORDINE</h2>
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>

                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID RIGA ORDINE</th>
                        <th>ID ORDINE</th>
                        <th>ID PRODOTTO</th>
                        <th>QUANTITA`</th>
                        <th>PREZZO</th>
                        <th>AZIONI</th>
                    </tr>
                </thead>

                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE-->
                    <!--iterazione degli array chiave->valore ($righe_ordine->$riga_ordine)-->
                    <?php foreach ($righe_ordine as $riga_ordine) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($riga_ordine ["id_riga_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($riga_ordine ["id_ordine"] )?></td>
                        <td><?php echo htmlspecialchars($riga_ordine ["id_prodotto"]) ?></td>
                        <td><?php echo htmlspecialchars($riga_ordine ["quantita"]) ?></td>
                        <td><?php echo htmlspecialchars($riga_ordine ["prezzo"]) ?></td>
                        <td>
                            <!--MODIFICA-->
                            <!--rimanda alla pagina index.php dove si puo selezionare il singola riga da modificare-->
                            <a href="index.php?pagina=righe_ordine&azione=leggiPerId&id_riga_ordine=<?php echo htmlspecialchars($riga_ordine['id_riga_ordine']) ?>">Modifica</a>
                            
                            <!--ELIMINA-->
                            <!--Invia i dati a index.php che chiama il metodo elimina() nel controller-->
                            <form method="POST" action="index.php?pagina=righe_ordine&azione=elimina">
                                <!--quando l'utente clicca Elimina su una riga, invia l'id di quella riga specifica al controller-->
                                <input type="hidden" name="id_riga_ordine" value="<?php echo htmlspecialchars($riga_ordine['id_riga_ordine']) ?>">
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
        <form method="POST" action="index.php?pagina=righe_ordine&azione=crea">
            <!-- iterazione di tutti gli ordini per non inserire l'id a mano con <input type="number" name="id_ordine">-->
            <select name="id_ordine">
                <option value="">-- Seleziona ordine --</option>
                <?php foreach ($ordini as $ordine) : ?>
                    <option value="<?php echo $ordine['id_ordine'] ?>">
                    <?php echo 
                        htmlspecialchars($ordine['id_ordine']) . " - " . 
                        htmlspecialchars($ordine['data_ordine']) . " - " . 
                        htmlspecialchars($ordine['tipo_ordine']) ?>
                    </option>
                <?php endforeach ?>
            </select>
            <!-- iterazione di tutti i prodotti per non inserire l'id a mano con <input type="number" name="id_prodotto">-->
            <select name="id_prodotto">
                <option value="">-- Seleziona prodotto --</option>
                <?php foreach ($prodotti as $prodotto) : ?>
                    <option value="<?php echo $prodotto['id_prodotto'] ?>">
                    <?php echo htmlspecialchars($prodotto['nome']) ?>
                </option>
                <?php endforeach ?>
            </select>
            <!-- Non metto il value perche non voglio campi pre-compilati, devono essere vuoti per aggiungere un cliente-->
            <input type="number" name="quantita" placeholder="Quantità">
            <input type="number" name="prezzo" step="0.01" placeholder="Prezzo">
            <button type="submit">Aggiungi</button>
        </form>
    </div>
</body>
</html>