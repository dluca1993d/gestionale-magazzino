<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Clienti</title>
</head>
<body>
    <!-- NAVBAR -->
    <?php require __DIR__ . "/navbar.php" ?>
    <div>
        <h2>CLIENTI</h2>
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>

                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID CLIENTE</th>
                        <th>NOME CLIENTE</th>
                        <th>P.IVA CLIENTE</th>
                        <th>TELEFONO CLIENTE</th>
                        <th>EMAIL CLIENTE</th>
                        <th>AZIONI</th>
                    </tr>
                </thead>

                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE-->
                    <!--iterazione degli array chiave->valore ($clienti->$cliente)-->
                    <?php foreach ($clienti as $cliente) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cliente ["id_cliente"]) ?></td>
                        <td><?php echo htmlspecialchars($cliente ["nome_cliente"] )?></td>
                        <td><?php echo htmlspecialchars($cliente ["p_iva_cliente"]) ?></td>
                        <td><?php echo htmlspecialchars($cliente ["tel_cliente"]) ?></td>
                        <td><?php echo htmlspecialchars($cliente ["email_cliente"]) ?></td>
                        <td>
                            <!--MODIFICA-->
                            <!--rimanda alla pagina index.php dove si puo selezionare il singolo cliente da modificare-->
                            <a href="index.php?pagina=clienti&azione=leggiPerId&id_cliente=<?php echo htmlspecialchars($cliente['id_cliente']) ?>">Modifica</a>
                            
                            <!--ELIMINA-->
                            <!--Invia i dati a index.php che chiama il metodo elimina() nel controller-->
                            <form method="POST" action="index.php?pagina=clienti&azione=elimina">
                                <!--quando l'utente clicca Elimina su una riga, invia l'id di quel cliente specifico al controller-->
                                <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($cliente['id_cliente']) ?>">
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
        <form method="POST" action="index.php?pagina=clienti&azione=crea">
            <!-- Non metto il value perche non voglio campi pre-compilati, devono essere vuoti per aggiungere un cliente-->
            <input type="text" name="nome_cliente" placeholder="Nome cliente">
            <input type="text" name="p_iva_cliente" placeholder="P.IVA">
            <input type="text" name="tel_cliente" placeholder="Telefono">
            <input type="text" name="email_cliente" placeholder="Email">
            <button type="submit">Aggiungi</button>
        </form>
    </div>
</body>
</html>