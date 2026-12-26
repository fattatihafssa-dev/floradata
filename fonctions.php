<?php
function e($texte) {
    return htmlspecialchars((string) $texte);
}

function requete($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
