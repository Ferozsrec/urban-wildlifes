<?php
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function uploadImage($file, $target_dir = "../assets/uploads/") {
    $target_file = $target_dir . time() . '_' . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return false;
    }
    
    if($file["size"] > 5000000) {
        return false;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return false;
    }
    
    if(move_uploaded_file($file["tmp_name"], $target_file)) {
        return str_replace("../", "", $target_file);
    }
    
    return false;
}

function getTotalCount($pdo, $table) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
    return $stmt->fetchColumn();
}

function getRecentSightings($pdo, $limit = 5) {
    $stmt = $pdo->prepare("SELECT s.*, u.username FROM wildlife_sightings s 
                           JOIN users u ON s.user_id = u.id 
                           WHERE s.status = 'verified' 
                           ORDER BY s.created_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}
?>