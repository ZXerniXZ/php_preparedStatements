<?php
    require_once 'C:\xampp\htdocs\db5h\5hecommerce\config.php';

    $conn = getConnection();

    $nome_prodotto = "acqua";
    $descrizione = "water fresh";
    $prezzo = 2; 
    $quantita_magazzino = 3;

    $sql = "INSERT INTO prodotti(nome, descrizione, prezzo, quantita_magazzino) VALUES (?,?,?,?)";

    $stmt = $conn->prepare($sql);
    

    $stmt->bind_param("ssdd", $nome_prodotto, $descrizione, $prezzo, $quantita_magazzino); 
    

    if ($stmt->execute()) {
      
        echo "Nuovo prodotto inserito con successo! " . $stmt->insert_id;
    } else {

        echo "Errore durante l'inserimento: " . $stmt->error;
    }

    $stmt->close();

?>