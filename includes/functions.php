<?php
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function displayMessage($type, $message) {
    $alertClass = $type === 'success' ? 'alert-success' : 'alert-danger';
    return "<div class='alert $alertClass alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

function getAwarenessTips($pdo, $limit = null) {
    $sql = "SELECT * FROM awareness_tips ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function getPrecautions($pdo, $limit = null) {
    $sql = "SELECT * FROM precautions ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function getWeatherUpdates($pdo, $limit = null) {
    $sql = "SELECT * FROM weather_updates ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}
?>