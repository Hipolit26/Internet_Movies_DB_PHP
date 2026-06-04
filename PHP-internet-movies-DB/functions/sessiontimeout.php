<?php

$timeoutduration = 600;
function timeout($timeoutduration)
{

    if (isset($_SESSION["last_activity"])) {
        $timer = time() - $_SESSION["last_activity"];

        if ($timer >= $timeoutduration) {
            session_unset();
            session_destroy();
            header("Location: login.php?reason=timeout");
            exit;
        }
    }
    $_SESSION["last_activity"] = time();
    return $timeoutduration - (time() - $_SESSION["last_activity"]);
}
?>