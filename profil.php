<?php
session_start();
require_once 'config/connexion.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

$id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prenom = trim($_POST['prenom']);

    $stmt = $pdo->prepare("
        UPDATE utilisateurs
        SET prenom = :prenom
        WHERE id = :id
    ");

    $stmt->execute([
        'prenom' => $prenom,
        'id' => $id
    ]);

    echo "Profil mis à jour";
}


$photo = $_FILES['photo'];

$nomPhoto = time() . '_' . $photo['name'];

move_uploaded_file(
    $photo['tmp_name'],
    'uploads/' . $nomPhoto
);

?>

<form method="POST">

    <input type="text" name="prenom" required>

    <button type="submit">
        Modifier
    </button>

</form>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="photo">

</form>

<img src="uploads/<?php echo $user['photo_profil']; ?>" width="120">



