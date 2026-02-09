<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculator</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(to bottom, #ffe6f7, #e6f7ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(255, 182, 193, 0.5);
            width: 320px;
            text-align: center;
            border: 3px solid #ffb6c1;
        }
        .calculator h1 {
            margin-bottom: 20px;
            color: #ff69b4;
            font-size: 24px;
            text-shadow: 1px 1px 2px #ffb6c1;
        }
        .calculator form {
            display: flex;
            flex-direction: column;
        }
        .calculator input, .calculator select {
            margin-bottom: 15px;
            padding: 12px;
            border: 2px solid #ffb6c1;
            border-radius: 15px;
            font-size: 16px;
            background-color: #fff0f5;
            outline: none;
        }
        .calculator input:focus, .calculator select:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 5px rgba(255, 105, 180, 0.5);
        }
        .calculator button {
            padding: 12px;
            background-color: #ff69b4;
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Comic Sans MS', cursive;
        }
        .calculator button:hover {
            background-color: #ffb6c1;
            transform: scale(1.05);
        }
        .result {
            margin-top: 20px;
            font-size: 20px;
            color: #ff69b4;
            background-color: #fff0f5;
            padding: 10px;
            border-radius: 15px;
            border: 2px solid #ffb6c1;
        }
        .emoji {
            font-size: 30px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <div class="emoji">🧮</div>
        <h1>Calculator</h1>
        <form action="" method="POST">
            angka 1 <input type="number" name="angka1" required> <br>
            angka 2 <input type="number" name="angka2" required> <br>
            operator <select name="operator">
                <option value="+">➕</option>
                <option value="-">➖</option>
                <option value="*">✖️</option>
                <option value="/">➗</option>
            </select>
            <button type="submit" name="hitung"> hitung</button>
        </form>

        <?php 
        if(isset($_POST['hitung'])){
            $angka1 = floatval($_POST['angka1']);
            $angka2 = floatval($_POST['angka2']);
            $operator = $_POST['operator'];
            $hasil = 0;

            if ($operator == "+"){
                $hasil = $angka1 + $angka2;         
            } elseif ($operator == "-"){
                $hasil = $angka1 - $angka2;       
            } elseif ($operator == "*"){
                $hasil = $angka1 * $angka2;         
            } elseif ($operator == "/"){
                if($angka2 != 0){
                    $hasil = $angka1 / $angka2;
                } else {
                    $hasil = "Error (Div/0) 😵";
                }
            }
            echo "<div class='result'><h3>Hasil: $hasil 🎉</h3></div>";
        }
        ?>
    </div>
</body>
</html>