
# Esercitazione PHP & MySQLi: Negozio Online (Prepared Statements)

## Obiettivo
Scrivere il codice PHP necessario per connettersi al database `negozio_online` e implementare le operazioni richieste utilizzando **esclusivamente i Prepared Statements** (`mysqli_stmt`) per prevenire attacchi di SQL Injection.

## Contesto
Hai a disposizione un database per un E-commerce con le seguenti tabelle: `utenti`, `prodotti`, `ordini` e `dettagli_ordine`. I dati sono già stati importati tramite il file `ecommerce_db.sql`.

---

## Esercizi

### Livello Facile (Operazioni Base CRUD)

**1. Trova un utente per Email**
Scrivi una query parametrizzata per recuperare `nome` e `cognome` di un utente, accettando l'indirizzo email come parametro.

**2. Inserisci un nuovo Prodotto**
Scrivi lo script per inserire un nuovo prodotto tramite un prepared statement. Parametri richiesti: Nome, Descrizione, Prezzo e Quantità in magazzino.

**3. Aggiorna il prezzo di un Prodotto**
Un prodotto specifico (identificato tramite il suo `id`) è in sconto. Prepara lo statement per aggiornare il campo `prezzo`, fornendo i nuovi dati e l'ID del prodotto.

**4. Elimina un utente**
Cancella un utente dal sistema passando il suo `id`. *(Osservazione: grazie alla foreign key `ON DELETE CASCADE`, anche i suoi ordini verranno rimossi).*

---

### Livello Intermedio (Filtraggio Dati e Relazioni Semplici)

**5. Cerca Prodotti per Nome (LIKE)**
L'utente vuole cercare un prodotto. Usa il prepared statement per cercare tutti i prodotti il cui nome contiene una certa stringa (es. "Smart"). 
*Attenzione a come gestirai i caratteri `%` nei parametri di ricerca!*

**6. Elenco Ordini di uno specifico Utente**
Dato un `id_utente`, ottieni la data dell'ordine, il totale e lo stato di tutti i suoi acquisti.

**7. Aggiorna le Scorte (Operazione Matematica in UPDATE)**
Hai appena venduto un prodotto! Dato l' `id` di un prodotto e la `quantita` venduta, scrivi una query parametrizzata per sottrarre la quantità venduta dalla colonna `quantita_magazzino`.

---

### Livello Avanzato (JOIN e LOGICA COMPLESSA)

**8. Calcola il totale speso da un utente specifico**
Dato l' `id` di un utente (es. id = 1), calcola la somma dei campi `totale` di tutti i suoi ordini usando la funzione aggregata `SUM()`. 

**9. Dettaglio completo di un Ordine (JOIN a 3 tabelle)**
Dato un `id_ordine` specifico, restituisci l'elenco dei prodotti acquistati al suo interno. La query dovrà unire le tabelle `ordini`, `dettagli_ordine` e `prodotti` e mostrare: Nome del prodotto, Quantità acquistata e Prezzo unitario pagato.

**10. Inserimento Transazionale: Nuovo Ordine**
Crea la logica PHP per simulare un intero acquisto (ti serviranno 2 query con prepared statement separate). 
- Prima query: Inserisci una riga nella tabella `ordini` usando l'`id_utente` e un `totale` calcolato. Ottieni l'ID generato dell'ordine (`$mysqli->insert_id`).
- Seconda query: Inserisci un record associato nella tabella `dettagli_ordine` usando l'ID appena ottenuto, l'`id_prodotto`, la `quantita` e il `prezzo_unitario`.

**Parte finale**
Crea uno script index.php che consenta di testare tutte le operazioni sopra elencate, mostrando i risultati in modo chiaro e leggibile. L'utente
avrà la possibilità di interagire con il sistema e visualizzare i risultati delle operazioni scelte da un menu a tendina (es. "Cerca Prodotti", "Visualizza Ordini" etc..).
Assicurati di gestire eventuali errori di connessione o di esecuzione delle query, restituendo messaggi appropriati all'utente.
traccia_esercizio.md
Visualizzazione di traccia_esercizio.md.