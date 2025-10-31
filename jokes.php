<?php
include 'includes/DatabaseConnection.php';

try {
    $sql = 'SELECT * FROM joke';
    $jokes = $pdo->query($sql);
    $title = 'List of Jokes';
    
    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>
