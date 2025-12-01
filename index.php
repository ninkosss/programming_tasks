<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
    <form method="GET" action="">
        <input type="text" name="first" placeholder="GET First">
        <input type="text" name="second" placeholder="GET Second">
        <button type="submit">Submit GET</button>
    </form> 
    <hr>  
    <?php
        $get_first = htmlspecialchars($_GET['first'] ?? '');
        $get_second = htmlspecialchars($_GET['second'] ?? '');
        echo "<h4>GET Parameters (з першої форми)</h4>";
        echo "First: " . $get_first . "<br>";
        echo "Second: " . $get_second . "<br>";
    ?> 
    <hr>     
    <form method="POST">
        <input type="text" name="first" placeholder="POST First" value="<?php 
            // Зберігаємо значення POST['first'] після відправки форми
            echo htmlspecialchars($_POST['first'] ?? '', ENT_QUOTES);
        ?>"><br>
        <button type="submit">Submit POST</button>
    </form>   
    <?php
        // Обробка даних POST (які відправлені другою формою)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post_first = htmlspecialchars($_POST['first'] ?? '');
            echo "<h4>POST Parameters (з другої форми)</h4>";
            echo "First: " . $post_first . "<br>";
        }
    ?>
</body>
</html>