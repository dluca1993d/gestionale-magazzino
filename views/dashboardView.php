<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Dashboard</title>
</head>
<body>
    <!-- NAVBAR -->
    <?php require __DIR__ . "/navbar.php" ?>
    <!-- TABELLA PRODOTTI IN ESAURIMENTO -->
    <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>
                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <h2>PRODOTTI IN ESAURIMENTO</h2>
                    <!--cella di intestazione-->
                    <tr>
                        <th>NOME PRODOTTO</th>
                        <th>CATEGORIA</th>
                        <th>QUANTITA` IN MAGAZZINO</th>
                        <th>SOGLIA MINIMA</th>
                    </tr>
                </thead>
                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE PRODOTTI IN ESAURIMENTO-->
                    <!--iterazione degli array chiave->valore ($prodotti_esaurimento->$prodotto)-->
                    <?php foreach ($prodotti_esaurimento as $prodotto) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($prodotto ["nome"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["categoria"] )?></td>
                        <td><?php echo htmlspecialchars($prodotto ["quantita_in_magazzino"]) ?></td>
                        <td><?php echo htmlspecialchars($prodotto ["soglia_minima"] )?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody> 
            </table>
        </div>

        <!-- TABELLA ULTIMI 10 ACQUISTI -->
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>
                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <h2>ULTIMI ACQUISTI</h2>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID ORDINE</th>
                        <th>ID FORNITORE</th>
                        <th>DATA ORDINE</th>
                        <th>TIPO ORDINE</th>
                    </tr>
                </thead>
                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE ULTIMI ACQUISTI-->
                    <!--iterazione degli array chiave->valore ($ultimi_acquisti->$ordine)-->
                    <?php foreach ($ultimi_acquisti as $ordine) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($ordine ["id_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($ordine ["id_fornitore"] )?></td>
                        <td><?php echo htmlspecialchars($ordine ["data_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($ordine ["tipo_ordine"]) ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody> 
            </table>
        </div>

        <!-- TABELLA ULTIME 10 VENDITE -->
        <div class="scroll-tabella">
            <!--contenitore di tutta la tabella-->
            <table>
                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <h2>ULTIME VENDITE</h2>
                    <!--cella di intestazione-->
                    <tr>
                        <th>ID ORDINE</th>
                        <th>ID CLIENTE</th>
                        <th>DATA ORDINE</th>
                        <th>TIPO ORDINE</th>
                    </tr>
                </thead>
                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--LEGGE ULTIME VENDITE-->
                    <!--iterazione degli array chiave->valore ($ultime_vendite->$ordine)-->
                    <?php foreach ($ultime_vendite as $ordine) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($ordine ["id_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($ordine ["id_cliente"] )?></td>
                        <td><?php echo htmlspecialchars($ordine ["data_ordine"]) ?></td>
                        <td><?php echo htmlspecialchars($ordine ["tipo_ordine"]) ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody> 
            </table>
        </div>

        <!-- VALORE TOTALE MERCE IN MAGAZZINO-->
        <div>
            <!--contenitore di tutta la tabella-->
            <table>
                <!--raggruppa la riga di intestazione della tabella-->
                <thead>
                    <!--cella di intestazione-->
                    <tr>
                        <th>VALORE TOTALE MERCE IN MAGAZZINO</th>
                    </tr>
                </thead>
                <!--raggruppa il body della tabella-->
                <tbody>
                    <!--MANDA A SCHERMO IL VALORE TOTALE-->
                    <tr>
                        <td><?php echo $valore_magazzino["valore_totale"]; ?><td>
                    </tr>
                </tbody> 
            </table>
        </div>
</body>
</html>