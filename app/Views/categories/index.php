<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\View;

?>

<h1>Categories</h1>

<?php foreach ($errors as $error): ?>
    <p><?= View::escape($error) ?></p>
<?php endforeach; ?>

<form method="post" action="/categories">
  <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>"/>

  <label for="name">
    Name
    <input id="name" type="text" name="name"/>
  </label>

  <button type="submit">Add</button>
</form>

<?php if ($categories === []): ?>
    <p>No categories yet.</p>
<?php else: ?>
    <ul>
      <?php foreach ($categories as $category): ?>
      <li>
        <?= View::escape($category['name']) ?>
        <a href="/categories/edit?id=<?= (int) $category['id'] ?>">Rename</a>
      </li>
      <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p><a href="/">Back</a></p>
