<?php
session_start();

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$connectionString = "mysql:host=localhost:3306;dbname=php-login;charset=utf8mb4";
$connectionOptions = [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $pdo = new PDO($connectionString, 'root', '', $connectionOptions);


    $sql = ("SELECT email, role FROM users where email = :email AND password = :password ");
    $preq = $pdo->prepare($sql);
    $preq->execute(['email' => $email, 'password' => $password]);
    $user = $preq->fetch();

    echo '<pre>';
    print_r($user);
        echo '</pre>';

    if ($user['email'] === $email) {
        $_SESSION['connected'] = true;
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        
        // Rediriger vers la page membres après connexion réussie
        header('Location: members.php');
        exit();
    } else {
        // Rediriger vers la page de connexion si identifiants invalides
        header('Location: index.php?error=1');
        exit();
    }
} catch (PDOException $e) {
    print_r($e);
    header('Location: index.php?error=1');
    exit();
}

?>