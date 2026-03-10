<?php
// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome_fornitore=$nome_fornitore ecc...)
class Fornitore {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea($nome_fornitore, $p_iva_fornitore, $tel_fornitore, $email_fornitore) {
        // Prepara la query (prima segna posto ?)
        $stmt = $this->pdo->prepare ("INSERT INTO fornitori (nome_fornitore, 
                                                            p_iva_fornitore, 
                                                            tel_fornitore, 
                                                            email_fornitore) 
                                        VALUES(?,?,?,?);");
        // Esegue la query sul db
        $stmt->execute([$nome_fornitore, 
                        $p_iva_fornitore, 
                        $tel_fornitore, 
                        $email_fornitore]);
    }

    // Read - tabella
    public function leggi() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM fornitori");
        // Esegue la query sul db
        $stmt->execute();
        // prende i risultati e li mette in array associativo chiave->valore
        $fornitori = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array dei fornitori che passera alla view
        return $fornitori;
    }

    //Read - singolo id
    public function leggiPerId($id_fornitore) {
        // Prepara la query con segnaposto
        $stmt = $this->pdo->prepare ("SELECT * FROM fornitori WHERE id_fornitore=?");
        // Esegue la query sul db
        $stmt->execute([$id_fornitore]);
        // prende il singolo fornitore infatti uso fetch e non fetchAll e non uso $fornitori bensi $fornitore come var
        $fornitore = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce il fornitore che passera alla view
        return $fornitore;
    }

    // Update
    public function aggiorna($id_fornitore, $nome_fornitore, $p_iva_fornitore, $tel_fornitore, $email_fornitore) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("UPDATE fornitori
                                        SET nome_fornitore=?, 
                                            p_iva_fornitore=?, 
                                            tel_fornitore=?, 
                                            email_fornitore=?
                                            WHERE id_fornitore=?");
        // Esegue la query sul db
        $stmt->execute([$nome_fornitore, $p_iva_fornitore, $tel_fornitore, $email_fornitore, $id_fornitore]);
    }

    // Delete
    public function elimina($id_fornitore) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("DELETE FROM fornitori WHERE id_fornitore=?");
        // Esegue la query sul db
        $stmt->execute([$id_fornitore]);
    }
}

?>