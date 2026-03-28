<?php 
 function ajout_utilisateur($username, $email, $password, $role = 'membre') {
    global $mysqli;

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
   $demande = "INSERT INTO utilisateurs (username, email, mot_de_passe, role) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($demande);
    if (!$stmt) {
        header('Location: ../view/login.php?created=0&error=prepare_failed');
        exit();
    }

    $stmt->bind_param("ssss", $username,  $email, $hashed_password, $role);

    if ($stmt->execute()) {
        header('Location: ../view/login.php?created=1');
        exit();
    } else {
        header('Location: ../view/login.php?created=0&error=' . urlencode($stmt->error));
        exit();
    }
}
?>