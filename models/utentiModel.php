<?php
// Ci sarà solo una propieta ($pdo) in quanto la logica e` basata sul collegamento php->db. 
class Login {
    public $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // METODO CRUD
    // Read - legge utente (lo legge per username)
    public function login($username) {
        // Prepara la query con segnaposto per estrapolare l'user
        $stmt = $this->pdo->prepare ("SELECT * FROM utenti WHERE username=?");
        // Esegue la query sul db passando l'user
        $stmt->execute([$username]);
         // prende il singolo user infatti uso fetch e non fetchAll e non uso $utenti bensi $utente come var
        $utente = $stmt->fetch(PDO::FETCH_ASSOC);
        // Restutuisce l'utente che si e` loggato che passera alla view
        return $utente;
    }
}

?>