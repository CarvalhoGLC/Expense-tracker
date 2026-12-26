<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\View;

?>

<h1>Log in</h1>

<?php foreach ($errors as $error): ?>
    <p><?= View::escape($error) ?></p>
<?php endforeach; ?>
     
<form method="post" action="/login">
    <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>"/>

    <label for="email">
      Email
      <input id="email" type="email" name="email"/>
    </label>

    <label for="password">
      Password
      <input id="password" type="password" name="password"/>
    </label>

    <button type="submit">Log in</button>
</form>

<p><a href="/register">Don't have an account? Register</a></p>
