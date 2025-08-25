<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bag of Words</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #222;
        }

        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 25px;
            color: #333;
        }

        form {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }

        input[type="text"] {
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 8px 0 0 8px;
            width: 300px;
            font-size: 14px;
            outline: none;
            transition: border 0.3s;
        }

        input[type="text"]:focus {
            border-color: #4A90E2;
        }

        button {
            background: #4A90E2;
            border: none;
            color: white;
            font-size: 14px;
            padding: 10px 16px;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #357ABD;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 13px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        thead {
            background: #4A90E2;
            color: white;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: center;
            white-space: nowrap;
        }

        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        tbody tr:hover {
            background: #eef4fb;
        }

        h3 {
            margin-top: 25px;
            text-align: center;
            color: #444;
        }

        em {
            color: #4A90E2;
        }
    </style>
</head>

<body>
    <h1>Проверка схожести текста</h1>

    <!-- форма -->
    <form method="post">
        <input type="text" name="user_input" placeholder="Введите текст..." required>
        <button type="submit">Проверить</button>
    </form>


    <?php

    use Knyaz\BagOfWords\InputSimilarity;
    use Knyaz\BagOfWords\Matrix;

    require __DIR__ . '/vendor/autoload.php';

    $data = [
        "Hello world! This is a simple bag of words example.",
        "Bag of words is a common common technique in NLP.",
        "Это частая практика, очень крутая штука, правда!!!",
        "Это частая практика, очень крутая штука, правда правда!!!",
        "Bag of words can be used for text classification.",
        "Это частая практика, очень крутая штука, правда!!!",
        "Bag of words is often used in machine learning.",
        "Что это такое? Bag of words? Это интересно. Что же.",
    ];

    $bag = (new Matrix($data))->matrix();

    echo "<table>";
    echo "<thead><tr>";
    echo "<th>IDX</th>";
    foreach ($bag as $word => $vectors) {
        echo "<th>$word</th>";
    }
    echo "</tr></thead>";

    echo "<tbody>";
    foreach ($data as $idx => $line) {
        echo "<tr>";
        $i = ($idx + 1);
        echo "<td>($i) $line</td>";
        foreach ($bag as $word => $vectors) {
            $count = $vectors[$idx] ?? 0;
            echo "<td>$count</td>";
        }
        echo "</tr>";
    }
    echo "</tbody></table>";

    if (!empty($_POST['user_input'])) {
        $input = $_POST['user_input'];

        echo "<h3>Ввод: <em>" . htmlspecialchars($input) . "</em></h3>";

        $similarity = (new InputSimilarity($input))->similarity($bag);
        asort($similarity, SORT_NUMERIC);
        $similarity = array_reverse($similarity, true);
        echo "<table>";
        echo "<thead><tr><th>#</th><th>Cosine Similarity</th></tr></thead><tbody>";

        foreach ($similarity as $key => $value) {
            $k = $key + 1;
            echo "<tr><td>$k</td><td>" . number_format($value, 2) . "</td></tr>";
        }

        echo "</tbody></table>";
        unset($_POST['user_input']);
    }
    ?>
</body>

</html>