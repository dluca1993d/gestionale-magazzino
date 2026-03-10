<?php
// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome_cliente=$nome_cliente ecc...)
class Cliente {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea($nome_cliente, $p_iva_cliente, $tel_cliente, $email_cliente) {
        // Prepara la query (prima segna posto ?)
        $stmt = $this->pdo->prepare ("INSERT INTO clienti (nome_cliente, 
                                                            p_iva_cliente, 
                                                            tel_cliente, 
                                                            email_cliente) 
                                        VALUES(?,?,?,?);");
        // Esegue la query sul db
        $stmt->execute([$nome_cliente, 
                        $p_iva_cliente, 
                        $tel_cliente, 
                        $email_cliente]);
    }

    // Read - tabella
    public function leggi() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM clienti");
        // Esegue la query sul db
        $stmt->execute();
        // prende i risultati e li mette in array associativo chiave->valore
        $clienti = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array dei clienti che passera alla view
        return $clienti;
    }

    //Read - singolo id
    public function leggiPerId($id_cliente) {
        // Prepara la query con segnaposto
        $stmt = $this->pdo->prepare ("SELECT * FROM clienti WHERE id_cliente=?");
        // Esegue la query sul db
        $stmt->execute([$id_cliente]);
        // prende il singolo cliente infatti uso fetch e non fetchAll e non uso $clienti bensi $cliente come var
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce il cliente che passera alla view
        return $cliente;
    }

    // Update
    public function aggiorna($id_cliente, $nome_cliente, $p_iva_cliente, $tel_cliente, $email_cliente) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("UPDATE clienti
                                        SET nome_cliente=?, 
                                            p_iva_cliente=?, 
                                            tel_cliente=?, 
                                            email_cliente=?
                                            WHERE id_cliente=?");
        // Esegue la query sul db
        $stmt->execute([$nome_cliente, $p_iva_cliente, $tel_cliente, $email_cliente, $id_cliente]);
    }

    // Delete
    public function elimina($id_cliente) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("DELETE FROM clienti WHERE id_cliente=?");
        // Esegue la query sul db
        $stmt->execute([$id_cliente]);
    }
}

?>