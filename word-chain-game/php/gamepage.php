<?php

    session_start();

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

    $message = "";
    if (($_GET["error"] ?? "") === "empty") {
        $message = "入力もれがあります！";
    } elseif (($_GET["error"] ?? "") === "notHiragana") {
        $message = "ひらがな以外はダメです！";
    } elseif (($_GET["error"] ?? "") === "illegalWord") {
        $message = "のばし棒が多いです！";
    } elseif (($_GET["error"] ?? "") === "usedWord") {
        $message = "もう出てきた言葉です！";
    } elseif (($_GET["error"] ?? "") === "notChained") {
        $message = "言葉がつながってません！";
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

                    </table>

                </div>

            </div>

            <div class="right-area">

                <div class="input-area">

                    <form action="check.php" method="post">
                        <div class="input-form">名前：<input type="text" name="name" id="name" value="<?php echo $_SESSION["name"] ?? ""; ?>"></div>
                        <div class="input-form">単語：<input type="text" name="word" id="word"></div>
                        <button type="submit">送信</button>
                    </form>

                </div>

                <div class="message-area"><?php echo $message ?></div>

            </div>

            <img src="../img/rabbit-girl.png" class="rabbit-girl">

        </div>

    </body>

    <script>

        const list = document.getElementById("wordChainList");
        list.scrollTop = list.scrollHeight;

        const name = document.getElementById("name");
        const word = document.getElementById("word");

        if (name.value === "") {
            name.focus();
        } else {
            word.focus();
        }

    </script>

</html>