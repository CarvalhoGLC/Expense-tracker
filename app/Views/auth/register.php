<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\View;

?>

<h1>Create account</h1>

<?php foreach ($errors as $error): ?>
    <p><?= View::escape($error) ?></p>
<?php endforeach; ?>
     
<form method="post" action="/register">
    <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>"/>

    <label for="name">
      Name
      <input id="name" type="text" name="name"/>
    </label>

    <label for="email">
      Email
      <input id="email" type="email" name="email"/>
    </label>

    <label for="password">
      Password
      <input id="password" type="password" name="password"/>
    </label>

    <button type="submit">Register</button>
</form>

<p><a href="/login">Already have an account? Log in</a></p>
