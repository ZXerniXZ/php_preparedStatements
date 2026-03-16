<?php
    require_once 'C:\xampp\htdocs\db5h\5hecommerce\config.php';

    $conn = getConnection();

    $id = 5;
    $prezzo_nuovo = 10;


    $sql = "UPDATE prodotti SET prezzo = ? WHERE id = ?";

    $stmt = $conn->prepare($sql);
    

    $stmt->bind_param("di", $prezzo_nuovo, $id); 
    

    if ($stmt->execute()) {
      
        echo "aggiornato con successo " . $stmt->insert_id;
    } else {

        echo "Errore durante l'aggiornamento: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

?>