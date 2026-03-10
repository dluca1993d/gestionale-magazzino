<?php
// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->quantita=$quantita ecc...)
class RigaOrdine {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
public function crea($id_ordine, $id_prodotto, $quantita, $prezzo, $tipo_ordine) {
    // OPERAZIONE 1: Inserisce la riga ordine nella tabella righe_ordine
    $stmt = $this->pdo->prepare("INSERT INTO righe_ordine (id_ordine,
                                                            id_prodotto, 
                                                            quantita, 
                                                            prezzo) 
                                    VALUES(?,?,?,?)");
    // Esegue la query sul db
    $stmt->execute([$id_ordine,
                    $id_prodotto, 
                    $quantita, 
                    $prezzo]);

    // OPERAZIONE 2: Aggiorna la quantita in magazzino in base al tipo ordine
    // Se e` un acquisto la quantita aumenta, se e` una vendita la quantita diminuisce
    if ($tipo_ordine == "acquisto") {
        // Acquisto: aggiunge la quantita acquistata al magazzino
        $stmt2 = $this->pdo->prepare("UPDATE prodotti 
                                        SET quantita_in_magazzino = quantita_in_magazzino + ? 
                                        WHERE id_prodotto = ?");
        $stmt2->execute([$quantita, $id_prodotto]);
    } else {
        // Vendita: sottrae la quantita venduta dal magazzino
        $stmt2 = $this->pdo->prepare("UPDATE prodotti 
                                        SET quantita_in_magazzino = quantita_in_magazzino - ? 
                                        WHERE id_prodotto = ?");
        $stmt2->execute([$quantita, $id_prodotto]);
    }
}

    // Read - tabella
    public function leggi($id_ordine) {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM righe_ordine WHERE id_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_ordine]);
        // prende i risultati e li mette in array associativo chiave->valore
        $righe_ordine = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array delle righe d'ordine che passera alla view
        return $righe_ordine;
    }

    //Read - singolo id
    public function leggiPerId($id_riga_ordine) {
        // Prepara la query con segnaposto
        $stmt = $this->pdo->prepare ("SELECT * FROM righe_ordine WHERE id_riga_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_riga_ordine]);
        // prende la singola riga ordine infatti uso fetch e non fetchAll e non uso $righe_ordine bensi $riga_ordine come var
        $riga_ordine = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce la riga ordine che passera alla view
        return $riga_ordine;
    }

    // Update
    public function aggiorna($id_riga_ordine, $id_ordine, $id_prodotto, $quantita, $prezzo) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("UPDATE righe_ordine
                                        SET id_ordine=?, 
                                            id_prodotto=?, 
                                            quantita=?, 
                                            prezzo=?
                                            WHERE id_riga_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_ordine, $id_prodotto, $quantita, $prezzo, $id_riga_ordine]);
    }

    // Delete
    public function elimina($id_righe_ordine) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("DELETE FROM righe_ordine WHERE id_riga_ordine=?");
        // Esegue la query sul db
        $stmt->execute([$id_righe_ordine]);
    }
}

?>