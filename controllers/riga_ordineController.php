<?php

// Importo il file righe_ordineModel.php
require __DIR__ . "/../models/righe_ordineModel.php";
// Impordo ordiniModel perche in leggi() avro l'istanza della classe Ordine() (serve per non impostare l'ID a mano ma per avere un menu a tendina in righe_ordineView e scegliere l'ordine scorrendo il menu)
require __DIR__ . "/../models/ordiniModel.php";
// Impordo prodottiModel perche in leggi() avro l'istanza della classe Prodotti() (serve per non impostare l'ID a mano ma per avere un menu a tendina in righe_ordineView e scegliere il prodotto scorrendo il menu)
require __DIR__ . "/../models/prodottiModel.php";

// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->quantita=$quantita ecc...)
class RigaOrdineController {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea() {
        // Dati del nuovo fornitore creato dall'utente arrivano tramite metodo $_POST 
        $id_ordine = $_POST ["id_ordine"];
        $id_prodotto = $_POST ["id_prodotto"];
        $quantita = $_POST ["quantita"];
        $prezzo = $_POST ["prezzo"];
        // Legge l'ordine dal database per sapere se e` acquisto o vendita
        $ordine = new Ordine($this->pdo);
        $ordine_singolo = $ordine->leggiPerId($id_ordine);
        $tipo_ordine = $ordine_singolo["tipo_ordine"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $righe_ordine
        $righe_ordine = new RigaOrdine($this->pdo);
        // Chiamo il metodo crea() di righe_ordineModel.php e NON lo metto nella var $righe_ordine perche non deve contenere la lista di righe come in leggi()
        $righe_ordine->crea($id_ordine, $id_prodotto,  $quantita, $prezzo, $tipo_ordine);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo la stessa riga)
        header("Location: index.php?pagina=righe_ordine&azione=leggi");
        exit;
    }

    // Read - tabella
    public function leggi() {
        // Uso $id_ordine perche la riga fara parte di un id_ordine. Lo mostro con $GET in quanto siamo nella CRUD di sola lettura
        $id_ordine = $_GET["id_ordine"] ?? null;
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $riga_ordine
        $riga_ordine = new RigaOrdine($this->pdo);
        // Istanza della classe Ordine() per menu a tendina dei righe ordine
        $ordine = new Ordine($this->pdo);
        // Istanza della classe Prodotto() per menu a tendina dei righe ordine
        $prodotto = new Prodotto($this->pdo);
        // Chiamo il metodo leggi() di righe_ordineModel.php e lo metto nella var $righe_ordine che contiene l'array delle righe
        $righe_ordine = $riga_ordine->leggi($id_ordine);
        // Chiamo metodo leggi() della classe Ordine() istanziata sopra
        $ordini = $ordine->leggi();
        // Chiamo metodo leggi() della classe Prodotto() istanziata sopra
        $prodotti = $prodotto->leggi();
        // Importo il file in righe_ordineView.php cosi da mostrare l'array all'utente
        require __DIR__ . "/../views/righe_ordineView.php";
    }

    // Read - singolo id
    public function leggiPerId($id_riga_ordine) {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $riga_ordine
        $riga_ordine = new RigaOrdine($this->pdo);
        // Chiamo il metodo leggiPerId() di righe_ordineModel.php e lo metto nella var $riga_ordine_singolo che contiene la riga ordine
        $riga_ordine_singolo = $riga_ordine->leggiPerId($id_riga_ordine);
        // Importo il file in modificaRiga_ordine.php cosi da mostrare la singola riga ordine
        require __DIR__ . "/../views/modificaRiga_ordine.php";
    }

    // Update
    public function aggiorna() {
        // Dati del cliente aggiornati dall'utente arrivano tramite metodo $_POST 
        $id_riga_ordine = $_POST["id_riga_ordine"];
        $id_ordine = $_POST ["id_ordine"];
        $id_prodotto = $_POST ["id_prodotto"];
        $quantita = $_POST ["quantita"];
        $prezzo = $_POST ["prezzo"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $riga_ordine
        $riga_ordine = new RigaOrdine($this->pdo);
        // Chiamo il metodo aggiorna() di righe_ordineModel.php e NON lo metto nella var $righe_ordine perche non deve contenere la lista di righe come in leggi()
        $riga_ordine->aggiorna($id_riga_ordine,$id_ordine, $id_prodotto,  $quantita, $prezzo);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo la stessa riga)
        header("Location: index.php?pagina=righe_ordine&azione=leggi");
        exit;
    }

    // Delete
    public function elimina() {
        // ID della riga al quale l'utente vorra attingere per eliminare uno o piu righe, anche esso arriva tramite metodo $_POST 
        $id_riga_ordine = $_POST["id_riga_ordine"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $riga_ordine
        $riga_ordine = new RigaOrdine($this->pdo);
        // Chiamo il metodo elimina() di righe_ordineModel.php e NON lo metto nella var $righe_ordine perche non deve contenere la lista di righe come in leggi()
        // Inserisco solo id_riga_ordine perche non ce bisoogno di tutte le colonne per eliminare una riga
        $riga_ordine->elimina($id_riga_ordine);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo la stessa riga)
        header("Location: index.php?pagina=righe_ordine&azione=leggi");
        exit;
    } 
}

?>