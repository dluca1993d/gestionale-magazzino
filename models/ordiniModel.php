<?php
// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome_cliente=$nome_cliente ecc...)
class Ordine {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea($id_fornitore, $id_cliente, $data_ordine, $tipo_ordine) {
        // Prepara la query (prima segna posto ?)
        $stmt = $this->pdo->prepare ("INSERT INTO ordini (id_fornitore, 
                                                           id_cliente, 
                                                            data_ordine, 
                                                            tipo_ordine) 
                                        VALUES(?,?,?,?);");
        // Esegue la query sul db
        $stmt->execute([$id_fornitore, 
                        $id_cliente, 
                        $data_ordine, 
                        $tipo_ordine]);
    }

    // Read tot. acquisti + vendite
    public function leggi() {
        // Prepara la query con tutti gli acquisti e tutti gli ordini con FROM ordini
        $stmt = $this->pdo->prepare ("SELECT * FROM ordini");
        // Esegue la query sul db
        $stmt->execute();
        // prende i risultati e li mette in array associativo chiave->valore
        $ordini = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array degli ordini che passera alla view
        return $ordini;
    }

    // Read acquisti - tabella
    public function leggiAcquisti() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM ordini WHERE tipo_ordine = 'acquisto'");
        // Esegue la query sul db
        $stmt->execute();
        // prende i risultati e li mette in array associativo chiave->valore
        $ordini = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array degli ordini che passera alla view
        return $ordini;
    }

    // Read - ultimi 10 acquisti (per Dashboard)
    public function  leggiUltimiAcquistiModel() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM ordini WHERE tipo_ordine = 'acquisto' ORDER BY id_ordine DESC LIMIT 10");
        // Esegue la query sul db
        $stmt->execute();
        // prende gli ordini
        $ordini = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce gli ordini che passeranno alla view
        return $ordini;
    }

    // Read vendite - tabella
    public function leggiVendite() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM ordini WHERE tipo_ordine = 'vendita'");
        // Esegue la query sul db
        $stmt->execute();
        // prende i risultati e li mette in array associativo chiave->valore
        $ordini = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array dei prodotti che passera alla view
        return $ordini;
    }

    // Read - ultime 10 vendite (per Dashboard)
    public function  leggiUltimeVenditeModel() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM ordini WHERE tipo_ordine = 'vendita' ORDER BY id_ordine DESC LIMIT 10");
        // Esegue la query sul db
        $stmt->execute();
        // prende gli ordini
        $ordini = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce gli ordini che passeranno alla view
        return $ordini;
    }

    //Read - singolo id
    public function leggiPerId($id_ordine) {
        // Prepara la query con segnaposto
        $stmt = $this->pdo->prepare ("SELECT * FROM ordini WHERE id_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_ordine]);
        // prende il singolo ordine infatti uso fetch e non fetchAll e non uso $ordini bensi $ordine come var
        $ordine = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce l'ordine che passera alla view
        return $ordine;
    }

    // Update
    public function aggiorna($id_ordine, $id_fornitore, $id_cliente, $data_ordine, $tipo_ordine) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("UPDATE ordini
                                        SET id_fornitore=?, 
                                            id_cliente=?, 
                                            data_ordine=?, 
                                            tipo_ordine=?
                                            WHERE id_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_fornitore, $id_cliente, $data_ordine, $tipo_ordine, $id_ordine]);
    }

    // Delete
    public function elimina($id_ordine) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("DELETE FROM ordini WHERE id_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_ordine]);
    }
}

?>