<?php
require __DIR__ . '/../controllers/PlantController.php';
$action = $_GET['action'] ?? 'list';

if ($action == 'create') {
    formulairePlante($pdo);
} elseif ($action == 'edit') {
    formulairePlante($pdo, $_GET['id'] ?? 0);
} elseif ($action == 'delete') {
    effacerPlante($pdo);
} else {
    listePlantes($pdo);
}
