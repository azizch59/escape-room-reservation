<?php
require_once 'config.php';

$stmt = $pdo->query("
    SELECT r.*, 
           c.nom, c.prenom, c.email, c.telephone,
           s.nom AS nomScenario, s.difficulte
    FROM reservations r
    JOIN clients c ON r.idClient = c.idClient
    JOIN scenarios s ON r.idScenario = s.idScenario
    ORDER BY r.dateSession DESC
");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>