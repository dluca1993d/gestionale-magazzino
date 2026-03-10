<?php
require __DIR__ . "/../models/utentiModel.php";

class UtenteController{
    public $pdo;
    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    // Verifica le credenziali dell'utente
    public function login(){
        $username = $_POST["username"];
        $password = $_POST["password"];
        // Istanza della classe con unica varibile $pdo
        $utente = new Login($this->pdo);
        // Richiamo il metodo login() della classe Login e lo salvo in una variabile
        $utente_trovato = $utente->login($username);
        // Condizioni annidate, prima verifica user e poi password:
        // se username non corretto -> messaggio
        if ($utente_trovato == false) {
            echo ("Username non corretto!");
        } else {
            // passa qui solo se user=true. Se password non corretta -> messaggio
            if (password_verify($password, $utente_trovato["password"]) == false) {
                echo ("Password non corretta!");
            // altrimenti fa partire le sessioni -> l'utente e` loggato  
            } else {
                $_SESSION["username"] = $utente_trovato["username"];
                $_SESSION["id_utente"] = $utente_trovato["id_utente"];
                // l'utente essendo loggato viene rimandato nella pagina dashboard (home)
                header("Location: index.php?pagina=dashboard");
                exit;
            }
        }
    }
}

// Questo file utenteController.php viene incluso da index.php tramite require. Quando PHP include un file, esegue solo il codice che sta fuori dalle classi, la definizione della classe viene caricata ma i metodi non vengono chiamati automaticamente. Quindi:
// Creo un'istanza della classe
$utente_controller = new UtenteController($pdo);
// Chiamo il metodo della classe
$utente_controller->login();

?>