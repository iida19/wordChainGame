<?php

    session_start();

    $name = trim($_SESSION["name"] ?? "");

    $file = "../history.csv";
    if (file_exists($file)) {
        $fp = fopen($file, "r");
        $isFirst = true;
        while (($line = fgetcsv($fp)) !== false) {
            if ($isFirst) {
                $line[0] = preg_replace('/^\xEF\xBB\xBF/', '', $line[0]);
                $isFirst = false;
            }
            $line[0] = trim($line[0]);
            $line[1] = trim($line[1]);
            $history[] = $line;
        }
        fclose($fp);
    }

?>

<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
		<link href="../style.css" rel="stylesheet" type="text/css">
    </head>

    <body>

        <div class="game-area">

            <div class="page-header">
                <img src="../img/dot-rabbit.png" class="page-icon-rabbit">
                <div class="page-title">ゲームページ</div>
                <img src="../img/form-close-svgrepo-com.svg" class="close-button">
            </div>

            <div class="word-chain-area">

                <div class="game-header">
                    <img src="../img/dot-rabbit.png" class="game-icon-rabbit">
                    <div class="game-title">しりとり一覧</div>
                </div>

                <div class="word-chain-list" id="wordChainList">

                    <table class="word-chain-table">

                        <?php
                            foreach ($history as $his) {
                        ?>
                                <tr>
                                    <td><?php echo $his[0] ?></td>
                                    <td><?php echo $his[1] ?></td>
                                </tr>
                        <?php
                            }
                        ?>

                        <tr>
                            <td class="endMessage" colspan="2">ざんねん！<br>「ん」がついちゃった！</td>
                        </tr>

                    </table>

                </div>

            </div>

            <div class="reset-area">

                <form action="reset.php" method="post">
                    <button type="submit">もういっかい！</button>
                </form>

            </div>

            <img src="../img/rabbit-girl-crying.png" class="rabbit-girl-crying">

        </div>

    </body>

    <script>
        const list = document.getElementById("wordChainList");
        list.scrollTop = list.scrollHeight;
    </script>

</html>