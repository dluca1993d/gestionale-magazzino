1. STRUTTURA DEL DATABASE
Il database si chiama db_magazzino ed e' composto da 6 tabelle collegate tra loro tramite foreign key.
-----------------------
1.1- Query di creazione
-------------------------
Eseguire le seguenti query in MySQL/phpMyAdmin per creare il database e tutte le tabelle:

CREATE DATABASE db_magazzino;
USE db_magazzino;

CREATE TABLE prodotti (
  id_prodotto INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  categoria VARCHAR(250) NOT NULL,
  nome VARCHAR(250) NOT NULL,
  prezzo_acquisto DECIMAL(10,2) NOT NULL,
  prezzo_vendita DECIMAL(10,2) NOT NULL,
  quantita_in_magazzino INT NOT NULL,
  soglia_minima INT NOT NULL
);

CREATE TABLE fornitori (
  id_fornitore INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  nome_fornitore VARCHAR(50) NOT NULL,
  p_iva_fornitore VARCHAR(20) UNIQUE NOT NULL,
  tel_fornitore VARCHAR(15) UNIQUE NOT NULL,
  email_fornitore VARCHAR(30) UNIQUE NOT NULL
);

CREATE TABLE clienti (
  id_cliente INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  nome_cliente VARCHAR(50) NOT NULL,
  p_iva_cliente VARCHAR(20) UNIQUE NOT NULL,
  tel_cliente VARCHAR(15) UNIQUE NOT NULL,
  email_cliente VARCHAR(30) UNIQUE NOT NULL
);

CREATE TABLE ordini (
  id_ordine INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  id_fornitore INT,
  id_cliente INT,
  FOREIGN KEY (id_fornitore) REFERENCES fornitori(id_fornitore),
  FOREIGN KEY (id_cliente) REFERENCES clienti(id_cliente),
  data_ordine DATE NOT NULL,
  tipo_ordine VARCHAR(200) NOT NULL
);

CREATE TABLE righe_ordine (
  id_riga_ordine INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  id_ordine INT,
  id_prodotto INT,
  FOREIGN KEY (id_ordine) REFERENCES ordini(id_ordine),
  FOREIGN KEY (id_prodotto) REFERENCES prodotti(id_prodotto),
  quantita INT NOT NULL,
  prezzo DECIMAL(10,2) NOT NULL
);

CREATE TABLE utenti (
  id_utente INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  nome VARCHAR(50) NOT NULL,
  cognome VARCHAR(50) NOT NULL,
  username VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

---------------------------
1.2- Schema
---------------------------
Le tabelle sono collegate nel seguente modo:
•	prodotti: catalogo di tutti i prodotti trattati dalla ditta
•	fornitori: anagrafica dei fornitori
•	clienti: anagrafica dei clienti
•	ordini: ogni ordine ha un fornitore (acquisto) oppure un cliente (vendita)
•	righe ordine: ogni riga appartiene a un ordine e contiene un prodoto con quantita e prezzo
•	utenti: utenti che possono accedere al gestionale

=============================================================================================================================================================================

2. FLUSSO DI FUNZIONAMENTO DEL GESTIONALE

------------------------------
2.1- Login
-------------------------------
Prima di accedere al gestionale l'utente deve autenticarsi con username e password. Il sistema verifica le credenziali nel database, le password sono salvate in formato hash. Se le credenziali sono corrette l'utente viene reindirizzato alla Dashboard, altrimenti riceve un messaggio di errore.
Per creare il primo utente bisogna inserirlo manualmente in phpMyAdmin con la password hashata, generabile con questo script PHP:
<?php echo password_hash('la_tua_password', PASSWORD_DEFAULT); ?>

----------------------
2.2 Dashboard (Home)
--------------------------------
E' la pagina principale del gestionale. Mostra 4 sezioni in tempo reale:
•	Prodotti in esaurimento: lista dei prodotti dove la quantita in magazzino e' scesa sotto la soglia minima impostata
•	Ultimi 10 acquisti: gli ordini di acquisto piu recenti ordinati per data
•	Ultime 10 vendite: gli ordini di vendita piu recenti ordinati per data
•	Valore totale merce in magazzino: somma di (quantita x prezzo acquisto) per tutti i prodotti

---------------------------
2.3 Prodotti
--------------------------------
Gestisce il catalogo dei prodotti. Ogni prodotto ha: categoria, nome, prezzo di acquisto, prezzo di vendita, quantita in magazzino e soglia minima. La quantita si aggiorna automaticamente quando si creano righe ordine di acquisto o vendita. La soglia minima serve per gli alert nella Dashboard.

-----------------------
2.4 Fornitori
------------------------
Gestisce l'anagrafica dei fornitori. Ogni fornitore ha: nome, P.IVA (univoca), telefono (univoco) ed email (univoca). I fornitori vengono usati negli ordini di acquisto.

----------------------------
2.5 Clienti
----------------------
Gestisce l'anagrafica dei clienti. Stessa struttura dei fornitori. I clienti vengono usati negli ordini di vendita. Nota: non e' possibile eliminare un cliente se ha ordini collegati.

----------------------
2.6 Acquisti
--------------------
Gestisce gli ordini di acquisto, cioe' quando la ditta compra merce dai fornitori. Per ogni acquisto si registra il fornitore (scelto da menu a tendina), la data e il tipo ordine. Dopo aver creato l'ordine si aggiungono le righe ordine con i prodotti acquistati.

--------------------
2.7 Vendite
------------------------
Gestisce gli ordini di vendita, cioe' quando la ditta vende merce ai clienti. Stessa struttura degli acquisti ma con il cliente al posto del fornitore.

---------------------
2.8 Righe Ordine
------------------------
E' il dettaglio di ogni ordine. Ogni riga rappresenta un prodotto specifico dentro un ordine. Si sceglie l'ordine, il prodotto, la quantita e il prezzo. Quando si aggiunge una riga ordine la quantita in magazzino si aggiorna automaticamente:
•	Ordine di acquisto: quantita_in_magazzino + quantita
•	Ordine di vendita: quantita_in_magazzino - quantita

=========================================================================================================================================================================================

3. FLUSSO OPERATIVO CONSIGLIATO
Per usare correttamente il gestionale seguire questo ordine:
1-Registrare i fornitori nell'apposita sezione
2-Registrare i prodotti nel catalogo (quantita iniziale = 0)
3-Creare un ordine di acquisto scegliendo il fornitore e la data
4-Aggiungere le righe ordine con i prodotti acquistati e le quantita
5-Verificare che le quantita in magazzino si siano aggiornate
6-Registrare i clienti nell'apposita sezione
7-Creare un ordine di vendita scegliendo il cliente e la data
8-Aggiungere le righe ordine con i prodotti venduti
9-Controllare la Dashboard per monitorare lo stato del magazzino
=====================================================================================================================================================================================

4. Architettura Tecnica

-------------------
4.1 Pattern MVC
-------------------
Il gestionale e' sviluppato con il pattern Model-View-Controller:
•	Model: gestisce la logica di accesso al database tramite PDO con prepared statements
•	View: HTML puro con PHP per la visualizzazione dei dati, senza logica di business
•	Controller: riceve le richieste, chiama i model e carica le view appropriate
•	index.php: punto di ingresso unico, routing tramite switch su pagina e azione

-----------------
4.2 Sicurezza
--------------------------
•	Autenticazione con sessioni PHP
•	Password hashate con bcrypt (password_hash/password_verify)
•	Protezione XSS con htmlspecialchars() in tutte le view
•	Protezione SQL injection con PDO prepared statements
•	Protezione accesso diretto alle pagine tramite controllo sessione in index.php

==================================================================================================================================================================================

5. Note Tecniche e Sviluppi Futuri

---------------------------
5.1 Limitazioni attuali
-----------------------------
•	Non e' possibile eliminare un cliente o fornitore se ha ordini collegati (foreign key constraint)
•	Non e' implementata la soft delete (i record vengono eliminati fisicamente)
•	Non e' presente un sistema di ruoli utente (tutti gli utenti hanno gli stessi permessi)
•	I prezzi nelle righe ordine vengono inseriti manualmente

---------------------------------
5.2 Possibili sviluppi futuri
--------------------------------
•	Soft delete: aggiungere un campo 'attivo' alle tabelle per non perdere lo storico
•	Ruoli utente: admin, operatore, sola lettura
•	Export PDF o Excel per ordini e report di magazzino
•	Storico movimenti magazzino per tracciare ogni entrata e uscita
•	Gestione resi da clienti e fornitori
•	Notifiche email automatiche per prodotti in esaurimento

