<?php

// Importo il file prodottiModel.php
require __DIR__ . "/../models/prodottiModel.php";

// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome=$nome ecc...)
class ProdottoController {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea() {
        // Dati del nuovo prodotto creato dall'utente arrivano tramite metodo $_POST 
        $categoria = $_POST ["categoria"];
        $nome = $_POST ["nome"];
        $prezzo_acquisto = $_POST ["prezzo_acquisto"];
        $prezzo_vendita = $_POST ["prezzo_vendita"];
        $quantita_in_magazzino = $_POST ["quantita_in_magazzino"];
        $soglia_minima = $_POST ["soglia_minima"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $prodotto
        $prodotto = new Prodotto($this->pdo);
        // Chiamo il metodo crea() di prodottiModel.php e NON lo metto nella var $prodotti perche non deve contenere la lista di prodotti come in leggi()
        $prodotto->crea($categoria, $nome, $prezzo_acquisto, $prezzo_vendita, $quantita_in_magazzino, $soglia_minima);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso prodotto)
        header("Location: index.php?pagina=prodotti&azione=leggi");
        exit;
    }

    // Read - tabella
    public function leggi() {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $prodotto
        $prodotto = new Prodotto($this->pdo);
        // Chiamo il metodo leggi() di prodottiModel.php e lo metto nella var $prodotti che contiene l'array dei prodotti
        $prodotti = $prodotto->leggi();
        // Importo il file in prodottiView.php cosi da mostrare l'array all'utente
        require __DIR__ . "/../views/prodottiView.php";
    }

     // Read - singolo id
    public function leggiPerId($id_prodotto) {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $prodotto
        $prodotto = new Prodotto($this->pdo);
        // Chiamo il metodo leggiPerId() di prodottiModel.php e lo metto nella var $prodotto_singolo che contiene il singolo prodotto
        $prodotto_singolo = $prodotto->leggiPerId($id_prodotto);
        // Importo il file in modificaProdotto.php cosi da mostrare il singolo prodotto
        require __DIR__ . "/../views/modificaProdotto.php";
    }

    // Update
    public function aggiorna() {
        // Dati del prodotto aggiornati dall'utente arrivano tramite metodo $_POST 
        $id_prodotto = $_POST["id_prodotto"];
        $categoria = $_POST ["categoria"];
        $nome = $_POST ["nome"];
        $prezzo_acquisto = $_POST ["prezzo_acquisto"];
        $prezzo_vendita = $_POST ["prezzo_vendita"];
        $quantita_in_magazzino = $_POST ["quantita_in_magazzino"];
        $soglia_minima = $_POST ["soglia_minima"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $prodotto
        $prodotto = new Prodotto($this->pdo);
        // Chiamo il metodo aggiorna() di prodotti.php e NON lo metto nella var $prodotti perche non deve contenere la lista di prodotti come in leggi()
        $prodotto->aggiorna($id_prodotto, $categoria, $nome, $prezzo_acquisto, $prezzo_vendita, $quantita_in_magazzino, $soglia_minima);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso prodotto)
        header("Location: index.php?pagina=prodotti&azione=leggi");
        exit;
    }

    // Delete
    public function elimina() {
        // ID del prodotto al quali l'utente vorra attingere per eliminare uno o piu prodotti, anche esso arriva tramite metodo $_POST 
        $id_prodotto = $_POST["id_prodotto"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $prodotto
        $prodotto = new Prodotto($this->pdo);
        // Chiamo il metodo elimina() di prodottiModel.php e NON lo metto nella var $prodotti perche non deve contenere la lista di prodotti come in leggi()
        // Inserisco solo id_prodotto perche non ce bisoogno di tutte le colonne per eliminare un prodotto
        $prodotto->elimina($id_prodotto);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso prodotto)
        header("Location: index.php?pagina=prodotti&azione=leggi");
        exit;
    } 
}

?>