<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Fornitori</title>
</head>
<body>
    <!-- NAVBAR -->
    <?php require __DIR__ . "/navbar.php" ?>
    <div>
        <h2>FORNITORI</h2>
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>

                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID FORNITORE</th>
                        <th>NOME FORNITORE</th>
                        <th>P.IVA FORNITORE</th>
                        <th>TELEFONO FORNITORE</th>
                        <th>EMAIL FORNITORE</th>
                        <th>AZIONI</th>
                    </tr>
                </thead>

                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE-->
                    <!--iterazione degli array chiave->valore ($fornitori->$fornitore)-->
                    <?php foreach ($fornitori as $fornitore) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fornitore ["id_fornitore"]) ?></td>
                        <td><?php echo htmlspecialchars($fornitore ["nome_fornitore"] )?></td>
                        <td><?php echo htmlspecialchars($fornitore ["p_iva_fornitore"]) ?></td>
                        <td><?php echo htmlspecialchars($fornitore ["tel_fornitore"]) ?></td>
                        <td><?php echo htmlspecialchars($fornitore ["email_fornitore"]) ?></td>
                        <td>
                            <!--MODIFICA-->
                            <!--rimanda alla pagina index.php dove si puo selezionare il singolo fornitore da modificare-->
                            <a href="index.php?pagina=fornitori&azione=leggiPerId&id_fornitore=<?php echo htmlspecialchars($fornitore['id_fornitore']) ?>">Modifica</a>
                            
                            <!--ELIMINA-->
                            <!--Invia i dati a index.php che chiama il metodo elimina() nel controller-->
                            <form method="POST" action="index.php?pagina=fornitori&azione=elimina">
                                <!--quando l'utente clicca Elimina su una riga, invia l'id di quel fornitore specifico al controller-->
                                <input type="hidden" name="id_fornitore" value="<?php echo htmlspecialchars($fornitore['id_fornitore']) ?>">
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
        <form method="POST" action="index.php?pagina=fornitori&azione=crea">
            <!-- Non metto il value perche non voglio campi pre-compilati, devono essere vuoti per aggiungere un fornitore-->
            <input type="text" name="nome_fornitore" placeholder="Nome fornitore">
            <input type="text" name="p_iva_fornitore" placeholder="P.IVA">
            <input type="text" name="tel_fornitore" placeholder="Telefono">
            <input type="text" name="email_fornitore" placeholder="Email">
            <button type="submit">Aggiungi</button>
        </form>
    </div>
</body>
</html>