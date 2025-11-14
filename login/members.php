<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true) {
    // Rediriger vers la page de connexion si pas authentifié
    header('Location: index.php');
    exit();
}

// Traiter la déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    $_SESSION = [];
    setcookie(session_name(), '', time() - 3600, '/');
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .user-info {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #007bff;
        }
        .user-info p {
            margin: 10px 0;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bonjour, <?php echo htmlspecialchars($_SESSION['email']); ?>!</h1>
        <p>Vous êtes connecté à votre profil.</p>
        
        <div class="user-info">
            <h2>Informations de session</h2>
            <p><strong>Email :</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
            <p><strong>Rôle :</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
        </div>

        <form method="GET" action="">
            <input type="hidden" name="logout" value="1">
            <button type="submit" class="logout-btn">Se déconnecter</button>
        </form>
    </div>
</body>
</html>