<?php

declare(strict_types=1);

use App\Core\Csrf;

?>

<h1>Welcome!</h1>

<form method="post" action="/logout">
    <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>"/>

    <button type="submit">Log out</button>
</form>

<p><a href="/categories">Categories</a></p>
