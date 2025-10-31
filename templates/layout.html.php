<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="jokes.css">
  <!-- Optional: thêm Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header class="bg-dark text-white p-3 mb-4">
  <div class="container">
    <h1 class="mb-0">My Joke Website</h1>
    <nav class="mt-2">
      <ul class="nav nav-pills">
        <li class="nav-item"><a href="index.php" class="nav-link text-white">Home</a></li>
        <li class="nav-item"><a href="jokes.php" class="nav-link text-white">List Jokes</a></li>
        <li class="nav-item"><a href="addjoke.php" class="nav-link text-white">Add Joke</a></li>
      </ul>
    </nav>
  </div>
</header>

<main class="container">
  <?= $output ?>
</main>

<footer class="bg-light text-center text-muted py-3 mt-4">
  <small>© <?= date('Y') ?> Joke Website - Web Programming 1</small>
</footer>

</body>
</html>
