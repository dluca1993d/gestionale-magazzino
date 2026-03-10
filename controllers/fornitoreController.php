<?php

// Importo il file fornitoriModel.php
require __DIR__ . "/../models/fornitoriModel.php";

// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome_fornitore=$nome_fornitore ecc...)
class FornitoreController {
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
        $nome_fornitore = $_POST ["nome_fornitore"];
        $p_iva_fornitore = $_POST ["p_iva_fornitore"];
        $tel_fornitore = $_POST ["tel_fornitore"];
        $email_fornitore = $_POST ["email_fornitore"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $fornitori
        $fornitori = new Fornitore($this->pdo);
        // Chiamo il metodo crea() di fornitoriModel.php e NON lo metto nella var $fornitori perche non deve contenere la lista di fornitori come in leggi()
        $fornitori->crea($nome_fornitore, $p_iva_fornitore,  $tel_fornitore, $email_fornitore);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso fornitore)
        header("Location: index.php?pagina=fornitori&azione=leggi");
        exit;
    }

    // Read - tabella
    public function leggi() {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $fornitore
        $fornitore = new Fornitore($this->pdo);
        // Chiamo il metodo leggi() di fornitoriModel.php e lo metto nella var $fornitori che contiene l'array dei fotnitori
        $fornitori = $fornitore->leggi();
        // Importo il file in fornitoriView.php cosi da mostrare l'array all'utente
        require __DIR__ . "/../views/fornitoriView.php";
    }

     // Read - singolo id
    public function leggiPerId($id_fornitore) {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $fornitore
        $fornitore = new Fornitore($this->pdo);
        // Chiamo il metodo leggiPerId() di fornitoriModel.php e lo metto nella var $fornitore_singolo che contiene il fornitore
        $fornitore_singolo = $fornitore->leggiPerId($id_fornitore);
        // Importo il file in modificaFornitore.php cosi da mostrare il singolo fornitore
        require __DIR__ . "/../views/modificaFornitore.php";
    }

    // Update
    public function aggiorna() {
        // Dati del fornitore aggiornati dall'utente arrivano tramite metodo $_POST 
        $id_fornitore = $_POST["id_fornitore"];
        $nome_fornitore = $_POST ["nome_fornitore"];
        $p_iva_fornitore = $_POST ["p_iva_fornitore"];
        $tel_fornitore = $_POST ["tel_fornitore"];
        $email_fornitore = $_POST ["email_fornitore"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $fornitore
        $fornitore = new Fornitore($this->pdo);
        // Chiamo il metodo aggiorna() di fornitoriModel.php e NON lo metto nella var $fornitori perche non deve contenere la lista di fornitori come in leggi()
        $fornitore->aggiorna($id_fornitore,$nome_fornitore, $p_iva_fornitore,  $tel_fornitore, $email_fornitore);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso fornitore)
        header("Location: index.php?pagina=fornitori&azione=leggi");
        exit;
    }

    // Delete
    public function elimina() {
        // ID del fornitore al quale l'utente vorra attingere per eliminare uno o piu fornitori, anche esso arriva tramite metodo $_POST 
        $id_fornitore = $_POST["id_fornitore"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $fornitore
        $fornitore = new Fornitore($this->pdo);
        // Chiamo il metodo elimina() di fornitoriModel.php e NON lo metto nella var $fornitori perche non deve contenere la lista di fornitori come in leggi()
        // Inserisco solo id_fornitore perche non ce bisoogno di tutte le colonne per eliminare un fornitore
        $fornitore->elimina($id_fornitore);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso fornitore)
        header("Location: index.php?pagina=fornitori&azione=leggi");
        exit;
    } 
}

?>