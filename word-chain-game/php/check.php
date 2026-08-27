<?php

    $smallKana = [
        "ぁ" => "あ",
        "ぃ" => "い",
        "ぅ" => "う",
        "ぇ" => "え",
        "ぉ" => "お",
        "っ" => "つ",
        "ゃ" => "や",
        "ゅ" => "ゆ",
        "ょ" => "よ",
        "ゎ" => "わ"
    ];

    session_start();

    $name = trim($_POST["name"] ?? "");
    $word = trim($_POST["word"] ?? "");

    if (!empty($name)) {
        if (empty($_SESSION["name"]) || $name != ($_SESSION["name"])) {
            $_SESSION["name"] = $name;
        }
    }

    if (empty($name) || empty($word)) {
        header("Location: gamepage.php?error=empty");
        exit;
    }

    if (!preg_match('/^[ぁ-んー]+$/u', $word)) {
        header("Location: gamepage.php?error=notHiragana");
        exit;
    }

    if (str_contains($word, "ーー")) {
        header("Location: gamepage.php?error=illegalWord");
        exit;
    }

    $file = "../history.csv";
    if (file_exists($file)) {
        $fp = fopen($file, "a+");
        if (flock($fp, LOCK_EX)) {

            rewind($fp);
            $history = [];
            $isFirst = true;
            while (($line = fgetcsv($fp)) !== false) {
                if ($isFirst) {
                    $line[0] = preg_replace('/^\xEF\xBB\xBF/', '', $line[0]);
                    $isFirst = false;
                }
                $line[0] = trim($line[0]);
                $line[1] = trim($line[1]);

                if ($word === $line[1]) {
                    flock($fp, LOCK_UN);
                    fclose($fp);

                    header("Location: gamepage.php?error=usedWord");
                    exit;
                }

                $history[] = $line;
            }

            $lastHistory = end($history);
            $lastWord = $lastHistory[1];
            $lastChar = mb_substr($lastWord, -1);

            if ("ー" === $lastChar) {
                $lastChar = mb_substr($lastWord, -2, 1);
            }
            if (array_key_exists($lastChar, $smallKana)) {
                $lastChar = $smallKana[$lastChar];
            }

            $firstChar = mb_substr($word, 0, 1);

            if ($lastChar === $firstChar) {

                $word_LastChar = mb_substr($word, -1);
                if ("ん" === $word_LastChar) {
                    fputcsv($fp, [$name, $word]);
                    flock($fp, LOCK_UN);
                    fclose($fp);

                    header("Location: gameover.php");
                    exit;

                } else {
                    fputcsv($fp, [$name, $word]);
                    flock($fp, LOCK_UN);
                    fclose($fp);

                    header("Location: gamepage.php");
                    exit;
                }

            } else {
                flock($fp, LOCK_UN);
                fclose($fp);

                header("Location: gamepage.php?error=notChained");
                exit;

            }
        }
    }

?>