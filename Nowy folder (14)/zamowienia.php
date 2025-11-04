<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info</title>
  <style>
    body {
      background-color: #ca9f55;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh; 
      margin: 0;
    }
    #a {
      background-color: #c79b50;
      -webkit-box-shadow: -3px -9px 5px -12px rgba(42, 42, 64, 1);
-moz-box-shadow: -3px -9px 5px -12px rgba(42, 42, 64, 1);
box-shadow: -3px -9px 5px -12px rgba(42, 42, 64, 1);
      width: 1700px;
      height: 550px;
      border-radius: 10px;
    }
    ul {
      list-style: none;
    }
  </style>
</head>
<body>
  <div id="a" style="text-align: center;">
    <form method="post">
     <input type="text" placeholder="adres" name="adres">
     <label for="kolor">Kolor:</label>
     <select id="kolor" name="kolor">
  
  <option value="czarny">Czarny</option>
  <option value="brazowy">Brazowy</option>
  <option value="zloty">Złoty</option>
  <option value="srebrny">Srebrny</option>
  <option value="niebieski">Niebieski</option>
   
</select>
<input type="number" placeholder="rozmiar" name="rozmiar">
<input type="email" placeholder="mail" name="mail">
    <button type="submit">Wyslij</button>

    </form>
    <ul>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $adres = $_POST['adres'];
 $kolor = $_POST['kolor'];
 $rozmiar = $_POST['rozmiar'];
 $mail = $_POST['mail'];
 echo("<li>$adres</li>");
 echo("<li>$kolor</li>");
 echo("<li>$rozmiar</li>");
 echo("<li>$mail</li>");
 }  
 ?>
 
 </ul>
  </div>
 
</body>
</html>