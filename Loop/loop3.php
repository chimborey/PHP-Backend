<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>

<body>
      <h3>1. While Loop</h3>
      <?php
      $i = 1;
      while ($i <= 10) {
            echo $i . " ";
            $i++;
      }

      ?>

      <hr>

      <h3>2. Do While Loop</h3>
      <?php
      $i = 1;
      do {
            echo $i . " ";
            $i++;
      } while ($i <= 10);
      ?>

      <hr>

      <h3>3. For Loop</h3>
      <?php
      for ($i = 1; $i <= 10; $i++) {
            echo $i . " ";
      }

      ?>

      <hr>

      <h3>3. For Loop</h3>
      <?php
      for ($i = 0; $i <= 20; $i += 2) {
            echo $i . " ";
      }

      ?>

      <h3>3. For Loop</h3>
      <?php
      for ($i = 0; $i <= 20; $i += 5) {
            echo $i . " ";
      }

      ?>
      <!-- 4. Sum of Number -->
      <hr>
      <h3>4. Sum of Number</h3>
      <?php
      $sum = 0;
      for ($i = 1; $i <= 10; $i++) {
            echo $i . " + " . $sum . "=";
            $sum += $i;
            echo $sum . "<br/>";
      }
      echo "Sum of Total: = $sum";
      ?>
      <!-- 5. Factorial -->
      <hr>
      <h3>5. Factorial</h3>
      <?php
      $factorial = 0;
      for ($i = 1; $i <= 10; $i++) {
            $factorial += $i;
      }
      echo "Sum of Total: = $factorial";
      ?>
      <!-- 6. Mulitplication -->
      <hr>
      <h5>6. Mulitplication</h5>
      <?php
      $mulit = 2;
      for ($i = 1; $i <= 10; $i++) {
            $total = $mulit * $i;
            echo "$mulit * $i = $total <br/>";
      }
      ?>
      <hr>
      <h7>7 Multiplication Table 2 to 10</h7>
      <?php

        for ($num = 2; $num <= 10; $num++) {
            echo "<h4>Multiplication Table of $num</h4>";
            for ($i = 1; $i <= 10; $i++) {
                $result = $num * $i;
                echo "$num x $i = $result <br>";
            }
            echo "<hr>";
        }
        ?>
      <hr>
      <h7>8 Continue Statment</h7>
      <?php

        for ($num = 1; $num <= 10; $num++) {
            if($i == 5){
                  continue;
            }
            echo $i. " ";
        }
        ?>
      <h7>8 Break Statement</h7>
      <?php

        for ($num = 1; $num <= 10; $num++) {
            if($i == 5){
                  break;
            }
            echo $i. " ";
        }
        ?>
</body>

</html>