<?php
    require_once 'C:\xampp\htdocs\db5h\5hecommerce\config.php';

    $conn = getConnection();

    $id = 3;

    $sql = "DELETE FROM utenti WHERE id = ?";

    $stmt = $conn->prepare($sql);
    

    $stmt->bind_param("i", $id); 
    

    if ($stmt->execute()) {
      
        echo "utente eliminato " . $stmt->insert_id;
    } else {

        echo "errore " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

?>