<?php
require __DIR__ . "/../models/prodottiModel.php";
require __DIR__ . "/../models/ordiniModel.php";

class DashboardController {
    public $pdo;
    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    // Legge i prodotti in esaurimento: creo l'istanza della classe Prodotto() e la salvo in una var->chiamo il metodo della classe istanziata->lo passo alla view della Dashboard
    public function leggiProdottiEsaurimento() {
        $prodottiEsaurimento = new Prodotto($this->pdo);
        $prodotti_esaurimento = $prodottiEsaurimento->leggiProdottiEsaurimentoModel();
        return $prodotti_esaurimento;
    }

    // Legge gli ultimi 10 acquisti: creo l'istanza della classe Ordine() e la salvo in una var->chiamo il metodo della classe istanziata->lo passo alla view della Dashboard
      public function leggiUltimiAcquisti() {
        $ultimiAcquisti = new Ordine($this->pdo);
        $ultimi_acquisti = $ultimiAcquisti->leggiUltimiAcquistiModel();
        return $ultimi_acquisti;
    }

    // Legge le ultime 10 vendite: creo l'istanza della classe Ordine() e la salvo in una var->chiamo il metodo della classe istanziata->lo passo alla view della Dashboard
      public function leggiUltimeVendite() {
        $ultimeVendite = new Ordine($this->pdo);
        $ultime_vendite = $ultimeVendite->leggiUltimeVenditeModel();
        return $ultime_vendite;
    }

    // Legge il valore totale della merce: creo l'istanza della classe Prodotto() e la salvo in una var->chiamo il metodo della classe istanziata->lo passo alla view della Dashboard
      public function leggiValoreMagazzino() {
        $valoreMagazzino = new Prodotto($this->pdo);
        $valore_magazzino = $valoreMagazzino->leggiValoreMagazzinoModel();
        return $valore_magazzino;
    }

    // Metodo unico che racchiude tutti i 4 sopra. Grazie al singolo metodo in view quando verra chiamato carichera i metodi 1 sola volta e non 4.
    public function leggi() {
        $prodotti_esaurimento = $this->leggiProdottiEsaurimento();
        $ultimi_acquisti = $this->leggiUltimiAcquisti();
        $ultime_vendite = $this->leggiUltimeVendite();
        $valore_magazzino = $this->leggiValoreMagazzino();
        require __DIR__ . "/../views/dashboardView.php";
    }
}

?>