<?php
// Collego index al DB altrimenti i controller non avranno $pdo disponibile quando vengono inclusi con require
// Tutti i file presenti in index saranno quindi collegati al DB (non ci sara bisogno di includere il config in ogni file separatamente)
require __DIR__ . "/config/config.php";

// Avvio la sessione e verifico che l'utente sia loggato
session_start();

//LOGIN
// Se il parametro GET è 'login', carica il controller del login prima del controllo della sessione, così le credenziali vengono verificate e la sessione viene creata prima dell'if successivo
if (isset($_GET["pagina"]) && $_GET["pagina"] == "login") {
    require __DIR__ . "/controllers/utenteController.php";
    exit;
}

// LOGOUT
if(isset($_GET["pagina"]) && $_GET["pagina"] == "logout") {
    require __DIR__ . "/controllers/logoutController.php";
    exit;
}

//CONTROLLO DELLA SESSIONE
// Protezione dal login: qualcuno potrebbe digitare direttamente index.php?pagina=prodotti nel browser senza fare il login. Senza questa protezione vedrebbe i dati del gestionale senza autenticarsi.
// se non loggato rimanda al login
if (!isset($_SESSION["username"])) {
    header("Location: views/utentiView.php");
    // con exit chi e` dentro senza essersi loggato viene fatto uscire e il codice sotto non prosegue
    exit;}

// PAGINA CLICCATA
// Condizioni per permettere all'utente di essere indirizzato alla pagina giusta al momento del click
// Prendo il parametro "pagina" dall'URL tramite GET(che e` un array superglobale) e lo salvo nella variabile
$pagina_cliccata = $_GET["pagina"] ?? "dashboard";
switch($pagina_cliccata) {
    // Prodotti
    case "prodotti" :
        require __DIR__ . "/controllers/prodottoController.php";
            // Condizioni per caricamento del metodo che serve crea(), leggi(), aggiorna() o elimina()
            $azione = $_GET["azione"] ?? "leggi";
            switch ($azione) {
                case "crea" :
                    $prodotto_controller = new ProdottoController($pdo);
                    $prodotto_controller->crea();
                    break;
                case "leggi" :
                    $prodotto_controller = new ProdottoController($pdo);
                    $prodotto_controller->leggi();
                    break;
                case "leggiPerId" :
                    $prodotto_controller = new ProdottoController($pdo);
                    $prodotto_controller->leggiPerId($_GET["id_prodotto"]);
                    break;
                case "aggiorna" :
                    $prodotto_controller = new ProdottoController($pdo);
                    $prodotto_controller->aggiorna();
                    break;
                case "elimina" :
                    $prodotto_controller = new ProdottoController($pdo);
                    $prodotto_controller->elimina();
                    break;
                    }
        break;
    // Clienti    
    case "clienti" :
        require __DIR__ . "/controllers/clienteController.php";
            // Condizioni per caricamento del metodo che serve crea(), leggi(), aggiorna() o elimina()
            $azione = $_GET["azione"] ?? "leggi";
            switch ($azione) {
                case "crea" :
                    $cliente_controller = new ClienteController($pdo);
                    $cliente_controller->crea();
                    break;
                case "leggi" :
                    $cliente_controller = new ClienteController($pdo);
                    $cliente_controller->leggi();
                    break;
                case "leggiPerId" :
                    $cliente_controller = new ClienteController($pdo);
                    $cliente_controller->leggiPerId($_GET["id_cliente"]);
                    break;
                case "aggiorna" :
                    $cliente_controller = new ClienteController($pdo);
                    $cliente_controller->aggiorna();
                    break;
                case "elimina" :
                    $cliente_controller = new ClienteController($pdo);
                    $cliente_controller->elimina();
                    break;
                    }
        break;
    // Fornitori
    case "fornitori" :
        require __DIR__ . "/controllers/fornitoreController.php";
            // Condizioni per caricamento del metodo che serve crea(), leggi(), aggiorna() o elimina()
            $azione = $_GET["azione"] ?? "leggi";
            switch ($azione) {
                case "crea" :
                    $fornitore_controller = new FornitoreController($pdo);
                    $fornitore_controller->crea();
                    break;
                case "leggi" :
                    $fornitore_controller = new FornitoreController($pdo);
                    $fornitore_controller->leggi();
                    break;
                case "leggiPerId" :
                    $fornitore_controller = new FornitoreController($pdo);
                    $fornitore_controller->leggiPerId($_GET["id_fornitore"]);
                    break;
                case "aggiorna" :
                    $fornitore_controller = new FornitoreController($pdo);
                    $fornitore_controller->aggiorna();
                    break;
                case "elimina" :
                    $fornitore_controller = new FornitoreController($pdo);
                    $fornitore_controller->elimina();
                    break;
                    }
        break;
    // Ordini
    case "ordini" :
        require __DIR__ . "/controllers/ordineController.php";
            // Condizioni per caricamento del metodo che serve crea(), leggi(), aggiorna() o elimina()
            $azione = $_GET["azione"] ?? "leggiVendite";
            switch ($azione) {
                case "crea" :
                    $ordine_controller = new OrdineController($pdo);
                    $ordine_controller->crea();
                    break;
                case "leggiAcquisti" :
                    $ordine_controller = new OrdineController($pdo);
                    $ordine_controller->leggiAcquisti();
                    break;
                case "leggiVendite" :
                    $ordine_controller = new OrdineController($pdo);
                    $ordine_controller->leggiVendite();
                    break;
                case "leggiPerId" :
                    $ordine_controller = new OrdineController($pdo);
                    $ordine_controller->leggiPerId($_GET["id_ordine"]);
                    break;
                case "aggiorna" :
                    $ordine_controller = new OrdineController($pdo);
                    $ordine_controller->aggiorna();
                    break;
                case "elimina" :
                    $ordine_controller = new OrdineController($pdo);
                    $ordine_controller->elimina();
                    break;
                    }
        break;
    // Righe ordine
    case "righe_ordine" :
        require __DIR__ . "/controllers/riga_ordineController.php";
            // Condizioni per caricamento del metodo che serve crea(), leggi(), aggiorna() o elimina()
            $azione = $_GET["azione"] ?? "leggi";
            switch ($azione) {
                case "crea" :
                    $riga_ordine_controller = new RigaOrdineController($pdo);
                    $riga_ordine_controller->crea();
                    break;
                case "leggi" :
                    $riga_ordine_controller = new RigaOrdineController($pdo);
                    $riga_ordine_controller->leggi();
                    break;
                case "leggiPerId" :
                    $riga_ordine_controller = new RigaOrdineController($pdo);
                    $riga_ordine_controller->leggiPerId($_GET["id_riga_ordine"]);
                    break;
                case "aggiorna" :
                    $riga_ordine_controller = new RigaOrdineController($pdo);
                    $riga_ordine_controller->aggiorna();
                    break;
                case "elimina" :
                    $riga_ordine_controller = new RigaOrdineController($pdo);
                    $riga_ordine_controller->elimina();
                    break;
                    }
        break;
    // Dashboard
    case "dashboard" :
         require __DIR__ . "/controllers/dashboardController.php";
         $dashboard = new DashboardController($pdo);
         $dashboard->leggi();
         break;
    // Default
    default: echo "Pagina non trovata";
}

?>