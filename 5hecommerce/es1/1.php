<?php
    require_once 'C:\xampp\htdocs\db5h\5hecommerce\config.php';

    $conn= getConnection();

    $email= "mario.rossi@example.com";//ipotesi:questo dato arriva da un form
    //ipotesi:questo dato arriva da un form
    //sostituisco tutti i parametri con un ?
    $sql = "SELECT id, nome, cognome, data_registrazione FROM utenti WHERE email = ?";
    //invece di chiamare il metodo query(), chiamo il metodo prepare()
    //mi restituisce un oggetto STATEMENTS (stmt abbreviato)
    //uno statement è una frase che identifica lo scheletro di una query
    //questo scheletro NON puo cambiare
    //lo statement passa dai controlli sulla presenza di codice malevolo

    $stmt = $conn-> prepare($sql);
    //il primo parametro è una stringa in cui ogni cararttere
    //rappresenta il tipo di dato di un parametro
    //N.B. è posizionale
    $stmt -> bind_param("s", $email);//bind parameter-> associazione di parmetri
    $stmt -> execute();

    $result=$stmt->get_result();

    // 3. Estraggo e stampo i dati correttamente con un ciclo
    if ($result->num_rows > 0) {
        // fetch_assoc() estrae una riga alla volta sotto forma di array associativo
        while($row = $result->fetch_assoc()) {
            echo "ID: " . $row["id"] . " - nome: " . $row["nome"] . " - cognome: " . $row["cognome"].  "<br>";
        }
    } else {
        echo "Nessun utente trovato.";
    }

    // Buona pratica: chiudere lo statement alla fine
    $stmt->close();
?>