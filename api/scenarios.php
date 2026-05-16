<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT idScenario, nom, description, difficulte, duree, prixParPersonne FROM scenarios");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>