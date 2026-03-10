<?php

// Importo il file clientiModel.php
require __DIR__ . "/../models/clientiModel.php";

// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome_cliente=$nome_cliente ecc...)
class ClienteController {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea() {
        // Dati del nuovo cliente creato dall'utente arrivano tramite metodo $_POST 
        $nome_cliente = $_POST ["nome_cliente"];
        $p_iva_cliente = $_POST ["p_iva_cliente"];
        $tel_cliente = $_POST ["tel_cliente"];
        $email_cliente = $_POST ["email_cliente"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $clienti
        $clienti = new Cliente($this->pdo);
        // Chiamo il metodo crea() di clientiModel.php e NON lo metto nella var $clienti perche non deve contenere la lista di clienti come in leggi()
        $clienti->crea($nome_cliente, $p_iva_cliente,  $tel_cliente, $email_cliente);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso cliente)
         header("Location: index.php?pagina=clienti&azione=leggi");
         exit;
    }

    // Read - tabella
    public function leggi() {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $cliente
        $cliente = new Cliente($this->pdo);
        // Chiamo il metodo leggi() di clientiModel.php e lo metto nella var $clienti che contiene l'array dei clienti
        $clienti = $cliente->leggi();
        // Importo il file in clientiView.php cosi da mostrare l'array all'utente
        require __DIR__ . "/../views/clientiView.php";
    }

    // Read - singolo id
    public function leggiPerId($id_cliente) {
        // Creo istanza della classe e passo il pdo. Metto tutto nella var $cliente
        $cliente = new Cliente($this->pdo);
        // Chiamo il metodo leggiPerId() di clientiModel.php e lo metto nella var $cliente_singolo che contiene il cliente
        $cliente_singolo = $cliente->leggiPerId($id_cliente);
        // Importo il file in modificaCliente.php cosi da mostrare il singolo cliente
        require __DIR__ . "/../views/modificaCliente.php";
    }

    // Update
    public function aggiorna() {
        // Dati del cliente aggiornati dall'utente arrivano tramite metodo $_POST 
        $id_cliente = $_POST["id_cliente"];
         $nome_cliente = $_POST ["nome_cliente"];
        $p_iva_cliente = $_POST ["p_iva_cliente"];
        $tel_cliente = $_POST ["tel_cliente"];
        $email_cliente = $_POST ["email_cliente"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $cliente
        $cliente = new Cliente($this->pdo);
        // Chiamo il metodo aggiorna() di clientiModel.php e NON lo metto nella var $clienti perche non deve contenere la lista di clienti come in leggi()
        $cliente->aggiorna($id_cliente,$nome_cliente, $p_iva_cliente,  $tel_cliente, $email_cliente);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso cliente)
         header("Location: index.php?pagina=clienti&azione=leggi");
         exit;
    }

    // Delete
    public function elimina() {
        // ID del cliente al quale l'utente vorra attingere per eliminare uno o piu clienti, anche esso arriva tramite metodo $_POST 
        $id_cliente = $_POST["id_cliente"];
         // Creo istanza della classe e passo il pdo. Metto tutto nella var $cliente
        $cliente = new Cliente($this->pdo);
        // Chiamo il metodo elimina() di clientiModel.php e NON lo metto nella var $clienti perche non deve contenere la lista di clienti come in leggi()
        // Inserisco solo id_cliente perche non ce bisoogno di tutte le colonne per eliminare un cliente
        $cliente->elimina($id_cliente);
        // Reindirizzo tutto alla view (non con require altrimenti quando utente aggiorna riaggiungera di nuovo lo stesso cliente)
         header("Location: index.php?pagina=clienti&azione=leggi");
         exit;
    } 
}

?>