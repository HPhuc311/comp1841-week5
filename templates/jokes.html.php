<h2 class="mb-4 text-primary">List of Jokes</h2>

<?php foreach ($jokes as $joke): ?>
  <blockquote>
    <p><?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?></p>
    <footer><?= $joke['jokedate'] ?></footer>

    <form action="deletejoke.php" method="post">
      <input type="hidden" name="id" value="<?= $joke['id'] ?>">
      <input type="submit" value="Delete" class="btn btn-danger btn-sm mt-2">
    </form>
  </blockquote>
<?php endforeach; ?>
