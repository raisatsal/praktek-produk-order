<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = htmlspecialchars($_POST['title']);
  $description = htmlspecialchars($_POST['description']);
  $account_number = htmlspecialchars($_POST['account_number']);
  $bank = htmlspecialchars($_POST['bank']);
  $account_holder = htmlspecialchars($_POST['account_holder']);
  $transaction = isset($_POST['transaction']) ? htmlspecialchars($_POST['transaction']) : '';
  $send_phone = isset($_POST['send_phone']) ? "Yes" : "No";
  $send_email = isset($_POST['send_email']) ? "Yes" : "No";
  $phone = htmlspecialchars($_POST['phone']);
  $email = htmlspecialchars($_POST['email']);
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Output Transaksi</title>
  <link rel="stylesheet" href="assets/css/output.css">
</head>
<body>
  <header>
    <nav>
      <a href="#">Home</a>
      <a href="#">Register</a>
      <a href="#">Policy</a>
      <a href="#">About</a>
    </nav>
  </header>

  <main class="container">
    <div class="output-box">
      <div class="image-placeholder">
        <p>📷</p>
      </div>

      <div class="transaction-details">
        <p><strong>Title Here:</strong> <?= $title ?></p>
        <p><strong>Description:</strong> <?= nl2br($description) ?></p>
        <p><strong>Total Amount:</strong> £800</p>
        <p><strong>Pay to:</strong> <?= $account_number ?></p>
        <p><strong>Payment Type:</strong> <?= $bank ?></p>
        <p><strong>Account Holder:</strong> <?= $account_holder ?></p>
        <p><strong>Account No:</strong> <?= $account_number ?></p>

        <div class="checkbox">
          <input type="checkbox" <?= $send_phone === "Yes" ? "checked" : "" ?>> Send to Mobile Phone<br>
          <input type="checkbox" <?= $send_email === "Yes" ? "checked" : "" ?>> Email me copy of transaction
        </div>

        <p><strong>Send to Mobile Phone:</strong> <?= $phone ?></p>
        <p><strong>Send to Email:</strong> <?= $email ?></p>

        <button class="pay-btn">Pay using QuidLink</button>
      </div>
    </div>
  </main>
</body>
</html>