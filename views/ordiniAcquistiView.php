<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Acquisti</title>
</head>
<body>
    <!-- NAVBAR -->
    <?php require __DIR__ . "/navbar.php" ?>
    <div>
        <h2>ACQUISTI</h2>
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>

                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID ORDINE</th>
                        <th>ID FORNITORE</th>
                        <th>DATA ORDINE</th>
                        <th>TIPO ORDINE</th>
                        <th>AZIONI</th>
                    </tr>
                </thead>

                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE-->
                    <!--iterazione degli array chiave->valore ($ordini->$ordine)-->
                    <?php foreach ($ordini as $ordine) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($ordine ["id_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($ordine ["id_fornitore"] )?></td>
                        <td><?php echo htmlspecialchars($ordine ["data_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($ordine ["tipo_ordine"]) ?></td>
                        <td>
                            <!--MODIFICA-->
                            <!--rimanda alla pagina index.php dove si puo selezionare il singolo acquisto da modificare-->
                            <a href="index.php?pagina=ordini&azione=leggiPerId&id_ordine=<?php echo htmlspecialchars($ordine['id_ordine']) ?>">Modifica</a>
                            
                            <!--ELIMINA-->
                            <!--Invia i dati a index.php che chiama il metodo elimina() nel controller-->
                            <form method="POST" action="index.php?pagina=ordini&azione=elimina">
                                <!--quando l'utente clicca Elimina su una riga, invia l'id di quell'ordine specifico al controller-->
                                <input type="hidden" name="id_ordine" value="<?php echo htmlspecialchars($ordine['id_ordine']) ?>">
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
        <form method="POST" action="index.php?pagina=ordini&azione=crea">
            <!-- iterazione di tutti i fornitori per non inserire l'id a mano con <input type="number" name="id_fornitore">-->
            <select name="id_fornitore">
                <option value="">-- Seleziona fornitore --</option>
                <?php foreach ($fornitori as $fornitore) : ?>
                    <option value="<?php echo $fornitore['id_fornitore'] ?>">
                    <?php echo htmlspecialchars($fornitore['nome_fornitore']) ?>
                </option>
                <?php endforeach ?>
            </select>
            <!-- Non metto il value perche non voglio campi pre-compilati, devono essere vuoti per aggiungere un'ordine-->
            <input type="date" name="data_ordine">
            <input type="text" name="tipo_ordine" placeholder="Tipo ordine">
            <button type="submit">Aggiungi</button>
        </form>
    </div>
</body>
</html>