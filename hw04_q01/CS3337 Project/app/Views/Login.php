<?php

$is_invalid = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $mysqli = require __DIR__ . "/database.php";

    $sql = sprintf("SELECT * FROM users WHERE email = '%s'", $mysqli->real_escape_string($_POST["email"]));

    $result = $mysqli->query($sql);

    $user = $result->fetch_assoc();

    if ($user) {
        if (password_verify($_POST["password"], $user["password_hash"])) {
            header("Location: HomePage.html");
            exit;
        }
    }

    $is_invalid = true;

}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, intial-scale=1.0">
        <title>Login</title>
    </head>

    <body>
        <h1>Login</h1>

        <?php if ($is_invalid): ?>
            <em>Invalid login</em>
        <?php endif; ?>

        <form method="post">
            <div>
                <input type="email" id="email" name="email" placeholder="Email Address" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
            </div>

            <div>
                <input type="password" id="password" name="password" placeholder="Password">
            </div>

            <div>
                <button>Login</button>
            </div>
        </form>

        <form action="Register.html" method="get">
            <div>
                <button>Sign Up</button>
            </div>
        </form>

    </body>
</html>