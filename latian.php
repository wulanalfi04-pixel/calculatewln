<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=S, initial-scale=1.0">
    <title>calculator</title>
</head>
<body>

    <form action="" method="POST">
      angka 1 <input type="text" name="angka1"> <br>
      angka 2 <input type="text" name="angka2"> <br>
      operator<select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">-</option>
      </select>
      <button type="submit" name="hitung"> hitung</button>
   </form>

   <?php 
    if(isset($_POST['hitung'])){
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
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
                $hasil = "Error (Div/0)";
            }
        }
    }
     echo "<h3>Hasil: $hasil</h3>";
   ?>
  
</body>
</html>