<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Data Type : Operator || PHP 8</title>
</head>

<body>
      <h3>Arithmetic | Assignment</h3>
      <?php
      $x = 10;
      $y = $x  + 100;
      $z = $x + $y;
      echo $z;
      ?>

      <hr>

      <h3>Comparison</h3>
      <?php
      $x = 5;
      $y = 10;
      if ($x == 5) {
            echo "$x is equal to 5";
      }
      ?>

      <hr>

      <h3>Logical</h3>
      <?php
      $x = 20;
      $y = 30;
      $z = $x + $y;
      if ($x == 20 && $y == 30) {
            echo "Both conditions are true";
      }
      ?>

      <hr>

      <h3>Conditional</h3>
      <?php
      $x = 50;
      $y = $x >= 50 ? "Pass" : "Fail";
      echo "You get ". $y;
      ?>
</body>

</html>