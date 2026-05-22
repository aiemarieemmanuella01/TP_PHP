<?php 

if ($_SESSION['role'] !== 'admin') {
    die("Accès refusé");
}

$stmt = $pdo->query("SELECT * FROM utilisateurs");

$users = $stmt->fetchAll();

foreach ($users as $user) {

    echo $user['prenom'] . "<br>";

}

$token = bin2hex(random_bytes(32));

if ($tentatives >= 5) {

    $bloque = date('Y-m-d H:i:s', strtotime('+15 minutes'));

}

setcookie(
    'remember_me',
    $token,
    time() + (30 * 24 * 60 * 60),
    '/'
);

if (isset($_COOKIE['remember_me'])) {


}

?> 