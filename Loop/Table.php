<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Multiplication Tables</title>

      <style>
      body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 20px;
      }

      h2 {
            text-align: center;
            color: #1e293b;
      }

      .container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1100px;
            margin: auto;
      }

      .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }

      .card h3 {
            background: #2563eb;
            color: white;
            text-align: center;
            padding: 15px;
            margin: 0;
      }

      table {
            width: 100%;
            border-collapse: collapse;
      }

      th,
      td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
      }

      th {
            background: #dbeafe;
      }

      tr:nth-child(even) {
            background: #f8fafc;
      }

      tr:hover {
            background: #bfdbfe;
      }

      @media (max-width: 768px) {
            .container {
                  grid-template-columns: repeat(2, 1fr);
            }
      }

      @media (max-width: 480px) {
            .container {
                  grid-template-columns: 1fr;
            }
      }
      </style>
</head>

<body>

      <h2>Multiplication Tables 2 to 10</h2>

      <div class="container">

            <?php

            for ($num = 2; $num <= 10; $num++) {

                  echo "<div class='card'>";

                  echo "<h3>Multiplication Table of $num</h3>";

                  echo "<table>";

                  echo "<tr>
            <th>Number</th>
            <th>Result</th>
          </tr>";

                  for ($i = 1; $i <= 10; $i++) {

                        $result = $num * $i;

                        echo "<tr>
                <td>$num x $i</td>
                <td>$result</td>
              </tr>";
                  }

                  echo "</table>";
                  echo "</div>";
            }

            ?>

      </div>

</body>

</html>