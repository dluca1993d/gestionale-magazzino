<?php

// Importo il file ordiniModel.php
require __DIR__ . "/../models/ordiniModel.php";
// Impordo fornitoriModel perche in leggiAcquisti() avro l'istanza della classe Fornitore (serve per non impostare l'ID a mano ma per avere un menu a tendina in ordiniAcquistiView e scegliere il fornitore scorrendo il menu)
require __DIR__ . "/../models/fornitoriModel.php";
// Impordo clientiModel perche in leggiVendite() avro l'istanza della classe Cliente (serve per non impostare l'ID a mano ma per avere un menu a tendina in ordiniVenditeView e scegliere il cliente scorrendo il menu)
require __DIR__ . "/../models/clientiModel.php";

// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->data_ordine=$data_ordine ecc...)
class OrdineController {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea() {
        // Dati del nuovo ordine creato dall'utente arrivano tramite metodo $_POST 
       // Condiuzione nel caso in cui viene creato acquisti o vendite
        if ($_POST["tipo_ordine"] == "acquisto") {
            $id_fornitore = $_POST["id_fornitore"];
            $id_cliente = null;
        }else {
            $id_cliente = $_POST["id_cliente"];
            $id_fornitore = null;
        }
        $data_ordine = $_POST ["data_ordine"];
        $tipo_ordine = $_POST["tipo_ordine"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $ordini
        $ordini = new Ordine($this->pdo);
        // Chiamo il metodo crea() di ordiniModel.php e NON lo metto nella var $ordini perche non deve contenere la lista di ordini come in leggi()
        $ordini->crea($id_fornitore, $id_cliente,  $data_ordine, $tipo_ordine);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso ordine)
        header("Location: index.php?pagina=dashboard");
        exit;
    }

    // Read - acquisti
    public function leggiAcquisti() {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $ordine
        $ordine = new Ordine($this->pdo);
        // Istanza della classe Fornitore() per menu a tendina dei fornitori
        $fornitore = new Fornitore($this->pdo);
        // Chiamo il metodo leggiAcquisti() di ordiniModel.php e lo metto nella var $ordini che contiene l'array degli ordini
        $ordini = $ordine->leggiAcquisti();
        // Chiamo metodo leggi() della classe Fornitore() istanziata sopra
        $fornitori = $fornitore->leggi();
        // Importo il file in ordiniAcquistiView.php cosi da mostrare l'array all'utente
        require __DIR__ . "/../views/ordiniAcquistiView.php";
    }

    // Read - vendite
    public function leggiVendite() {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $ordine
        $ordine = new Ordine($this->pdo);
         // Istanza della classe Cliente() per menu a tendina dei clienti
        $cliente = new Cliente($this->pdo);
        // Chiamo il metodo leggiVendite() di ordiniModel.php e lo metto nella var $ordini che contiene l'array degli ordini
        $ordini = $ordine->leggiVendite();
        // Chiamo metodo leggi() della classe Cliente() istanziata sopra
        $clienti = $cliente->leggi();
        // Importo il file in ordiniVenditeView.php cosi da mostrare l'array all'utente
        require __DIR__ . "/../views/ordiniVenditeView.php";
    }

    // Read - singolo id
    public function leggiPerId($id_ordine) {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $ordine
        $ordine = new Ordine($this->pdo);
        // Chiamo il metodo leggiPerId() di ordiniModel.php e lo metto nella var $ordine_singolo che contiene l'ordine
        $ordine_singolo = $ordine->leggiPerId($id_ordine);
        // Condizione per far comparire acquisti o vendite e verra importato modificaOrdineAcquisto.php o modificaOrdineVendita.php
        if ($ordine_singolo["tipo_ordine"] == "acquisto") {
            require __DIR__ . "/../views/modificaOrdineAcquisto.php";
        } else {
            require __DIR__ . "/../views/modificaOrdineVendita.php";}
    }

    // Update
    public function aggiorna() {
        // Dati dell'ordine aggiornati dall'utente arrivano tramite metodo $_POST 
        $id_ordine = $_POST["id_ordine"];
        // Condiuzione nel caso in cui viene aggiornato acquisti o vendite
        if ($_POST["tipo_ordine"] == "acquisto") {
            $id_fornitore = $_POST["id_fornitore"];
            $id_cliente = null;
        }else {
            $id_cliente = $_POST["id_cliente"];
            $id_fornitore = null;
        }
        $data_ordine = $_POST ["data_ordine"];
        $tipo_ordine = $_POST["tipo_ordine"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $ordine
        $ordine = new Ordine($this->pdo);
        // Chiamo il metodo aggiorna() di ordiniModel.php e NON lo metto nella var $ordini perche non deve contenere la lista degli ordini come in leggi()
        $ordine->aggiorna($id_ordine,$id_fornitore, $id_cliente,  $data_ordine, $tipo_ordine);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso ordine)
       header("Location: index.php?pagina=dashboard");
       exit;
    }

    // Delete
    public function elimina() {
        // ID dell'ordine al quale l'utente vorra attingere per eliminare uno o piu ordini, anche esso arriva tramite metodo $_POST 
        $id_ordine = $_POST["id_ordine"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $ordine
        $ordine = new Ordine($this->pdo);
        // Chiamo il metodo elimina() di ordiniModel.php e NON lo metto nella var $ordini perche non deve contenere la lista degli ordini come in leggi()
        // Inserisco solo id_ordine perche non ce bisoogno di tutte le colonne per eliminare un'ordine
        $ordine->elimina($id_ordine);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso ordine)
        header("Location: index.php?pagina=dashboard");
        exit;
    } 
}

?>