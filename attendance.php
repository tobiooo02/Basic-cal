<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>attendance</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Condition and Computation</h5>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="mb-3">
              <label for="num1" class="form-label">Enter First Number</label>
              <input type="number" class="form-control" name="num1" id="num1" required>
            </div>
            <div class="mb-3">
              <label for="num2" class="form-label">Enter Second Number</label>
              <input type="number" class="form-control" name="num2" id="num2" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Calculate</button>
          </form>

          <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php
              $num1 = floatval($_POST["num1"]);
              $num2 = floatval($_POST["num2"]);

              $sum = $num1 + $num2;
              $diff = $num1 - $num2;
              $prod = $num1 * $num2;
              $quot = $num2 != 0 ? round($num1 / $num2, 2) : "Undefined (division by zero)";
            ?>

            <div class="mt-4">
              <h6>Results:</h6>
              <ul class="list-group">
                <li class="list-group-item">Sum: <?= $sum ?></li>
                <li class="list-group-item">Difference: <?= $diff ?></li>
                <li class="list-group-item">Product: <?= $prod ?></li>
                <li class="list-group-item">Quotient: <?= $quot ?></li>
              </ul>
            </div>
          <?php endif; ?>
          
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>

