<?php
// Devo chiamare session_start anche per distruggere una sessione
session_start();
// Svuota tuttte le variabili di sessione
session_unset();
// Distrugge la sessione
session_destroy();
// Reindirizza al login
header("Location: views/utentiView.php");
exit;

?>