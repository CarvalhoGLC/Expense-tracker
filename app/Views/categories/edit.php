<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\View;

?>

<h1>Rename Category</h1>

<?php foreach ($errors as $error): ?>
    <p><?= View::escape($error) ?></p>
<?php endforeach; ?>

<form method="post" action="/categories/update">
  <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>"/>

  <input type="hidden" name="id" value="<?= (int) $category['id'] ?>"/>

  <label for="name">
    Name
    <input id="name" type="text" name="name" value="<?= View::escape($category['name']) ?>"/>
  </label>

  <button type="submit">Save</button>
</form>

<p><a href="/categories">Cancel</a></p>
