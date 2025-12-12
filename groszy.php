<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Groszy</title>
</head>
<body>

    <h1>Twój potfel</h1>
    <form method="post">
        <label for="groszy">Ile masz grosz?</label>
        <input type="number" name="grosz">
        <input type="submit" name="sumbit">
    </form>
<style>

    body{
        text-align: center;
        font-size: 36px;
        font-family: Georgia, 'Times New Roman', Times, serif;
        background-color: antiquewhite;
    }
    form{
        border: 1px solid black;
        padding: 20px 20px 20px 20px;
        background-color: aliceblue;
        display: flex;
        gap: 20px;
        justify-content: center;
        border-radius: 10px;    
    }
    input{
        padding: 10px 50px 10px 50px;
        border-radius: 10px;
    }
</style>

<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $grosz = $_POST["grosz"];
        if($grosz < 100){
            while($grosz < 100){
                $grosz++;
                echo"<p>Hura mam $grosz groszy</p>";
                if($grosz == 100){
                    echo "<p>Jestem bogady</p>";
                }
            }
        }else{
            echo"Jestem bogaty";
        }
    }
?>

</body>
</html>

<!-- It was my php test in school, and i got 95% of 100% so I start learning php, and it`s my first php progekt -->
<!-- I used html, css and php-->