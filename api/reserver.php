<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

// Vérifier que les données sont reçues
if (!$data) {
    echo json_encode(["success" => false, "error" => "Données invalides"]);
    exit;
}

// 1. Créer le client
$stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, telephone, email) VALUES (?, ?, ?, ?)");
$stmt->execute([
    $data['nom'],
    $data['prenom'],
    $data['telephone'],
    $data['email']
]);
$idClient = $pdo->lastInsertId();

// 2. Récupérer le prix du scénario
$stmt = $pdo->prepare("SELECT prixParPersonne FROM scenarios WHERE idScenario = ?");
$stmt->execute([$data['idScenario']]);
$scenario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$scenario) {
    echo json_encode(["success" => false, "error" => "Scénario introuvable"]);
    exit;
}

$prixTotal = $scenario['prixParPersonne'] * $data['nombrePersonnes'];

// 3. Créer la réservation
$stmt = $pdo->prepare("
    INSERT INTO reservations 
    (idClient, idScenario, dateSession, heureDebut, nombrePersonnes, langue, prixTotal, statut)
    VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE')
");
$stmt->execute([
    $idClient,
    $data['idScenario'],
    $data['dateSession'],
    $data['heureDebut'],
    $data['nombrePersonnes'],
    $data['langue'],
    $prixTotal
]);
$idReservation = $pdo->lastInsertId();

echo json_encode([
    "success"       => true,
    "idReservation" => $idReservation,
    "prixTotal"     => $prixTotal,
    "statut"        => "CONFIRMEE"
]);
?>