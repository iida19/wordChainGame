<?php

    $writeData = "（システム）,しりとり,";

    $fp = fopen("../history.csv", "w");
    if (flock($fp, LOCK_EX)) {
        fwrite($fp, $writeData . "\n");
        flock($fp, LOCK_UN);
    }
    fclose($fp);

    header("Location: gamepage.php");
    exit;

?>