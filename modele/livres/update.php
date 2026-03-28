
<?php

require_once '../db.php';

function update_book_cover($id, $filename) {
    global $mysqli;
    
    $update = $mysqli->prepare("UPDATE livre SET cover = ? WHERE id_livre = ?");
    $update->bind_param("si", $filename, $id);
    
    if ($update->execute()) {
        return true;
    } else {
        return false;
    }
}

function get_book_cover_name($id) {
    global $mysqli;
    
    $query = "SELECT cover FROM livre WHERE id_livre = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['cover'];
    } else {
        return null;
    }
}
?>