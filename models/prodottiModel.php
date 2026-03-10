<?php
// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
//Quindi non creo variabili e proprieta per ogni colonna della tabella ($this->nome=$nome ecc...)
class Prodotto {
    // dichiaro la variabile pdo
    public $pdo;

    // unica propieta
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODI CRUD

    // Create
    public function crea($categoria, $nome, $prezzo_acquisto, $prezzo_vendita, $quantita_in_magazzino, $soglia_minima) {
        // Prepara la query (prima segna posto ?)
        $stmt = $this->pdo->prepare ("INSERT INTO prodotti (categoria, 
                                                            nome, 
                                                            prezzo_acquisto, 
                                                            prezzo_vendita, 
                                                            quantita_in_magazzino, 
                                                            soglia_minima) 
                                        VALUES(?,?,?,?,?,?);");
        // Esegue la query sul db
        $stmt->execute([$categoria, 
                        $nome, 
                        $prezzo_acquisto, 
                        $prezzo_vendita, 
                        $quantita_in_magazzino, 
                        $soglia_minima]);
    }

    // Read - tabella
    public function leggi() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM prodotti");
        // Esegue la query sul db
        $stmt->execute();
        // prende i risultati e li mette in array associativo chiave->valore
        $prodotti = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce l'array dei prodotti che passera alla view
        return $prodotti;
    }

    //Read - singolo id
    public function leggiPerId($id_prodotto) {
        // Prepara la query con segnaposto
        $stmt = $this->pdo->prepare ("SELECT * FROM prodotti WHERE id_prodotto=?");
        // Esegue la query sul db
        $stmt->execute([$id_prodotto]);
        // prende il singolo prodotto infatti uso fetch e non fetchAll e non uso $prodotti bensi $prodotto come var
        $prodotto = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce il prodotto che passera alla view
        return $prodotto;
    }

    // Read - prodotti in esaurimento (per Dashboard)
    public function  leggiProdottiEsaurimentoModel() {
        // Prepara la query
        $stmt = $this->pdo->prepare ("SELECT * FROM prodotti WHERE quantita_in_magazzino <= soglia_minima");
        // Esegue la query sul db
        $stmt->execute();
        // prende i prodotti
        $prodotti = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Restutuisce i prodotti che passeranno alla view
        return $prodotti;
    }

    // Read - valore totale in magazzino (per Dashboard)
    public function leggiValoreMagazzinoModel() {
        // prepara la query
        $stmt = $this->pdo->prepare ("SELECT SUM(prezzo_acquisto * quantita_in_magazzino) AS valore_totale FROM prodotti");
        // Esegue la query
        $stmt->execute();
        // prende il valore totale
        $valore = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce il valore che passeranno alla view
        return $valore;
    }

    // Update
    public function aggiorna($id_prodotto, $categoria, $nome, $prezzo_acquisto, $prezzo_vendita, $quantita_in_magazzino, $soglia_minima) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("UPDATE prodotti
                                        SET categoria=?, 
                                            nome=?, 
                                            prezzo_acquisto=?, 
                                            prezzo_vendita=?, 
                                            quantita_in_magazzino=?, 
                                            soglia_minima=?
                                            WHERE id_prodotto=?");
        // Esegue la query sul db
        $stmt->execute([$categoria, $nome, $prezzo_acquisto, $prezzo_vendita, $quantita_in_magazzino, $soglia_minima, $id_prodotto]);
    }

    // Delete
    public function elimina($id_prodotto) {
        // Prepara la query (prima segnaposto ?)
        $stmt = $this->pdo->prepare ("DELETE FROM prodotti WHERE id_prodotto=?");
        // Esegue la query sul db
        $stmt->execute([$id_prodotto]);
    }
}

?>