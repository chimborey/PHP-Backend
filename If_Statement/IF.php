<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Controll Statement</title>
</head>

<body>
      <?php
      $html = 90;
      $css = 80;
      $mysql = 50;
      $php = 60;
      $total = $html + $css + $mysql + $php;
      $average = $total / 5;
      echo "The total: <b>$total</b><br/> ";
      echo "The average: <b>$average</b><br/> ";
      if ($average < 69) {
            $result = "Fail";
      } else {
            $result = "Pass";
      }
      echo "The result: <b>$total</b><br/> ";
      if ($average < 60) {
            $result = "F";
      } elseif ($average < 70) {
            $result = "E";
      } elseif ($average < 80) {
            $result = "D";
      } elseif ($average < 90) {
            $result = "C";
      } elseif ($average < 95) {
            $result = "B";
      } else {
            $result = "A";
      }

      ?>
</body>

</html>