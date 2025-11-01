<?php
require('functions.php');
$page_header = getenv('PAGE_HEADER') ?: 'Guestbook';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_header); ?></title>
<link rel="stylesheet" href="/style.css">
<script src="/script.js" defer></script>
</head>
<body>
<div id="toast" class="toast" aria-live="polite" aria-atomic="true"></div>
<div class="container">
  <div class="header">
    <h1><?php echo htmlspecialchars($page_header); ?></h1>
    <p>Share your thoughts with us!</p>
  </div>

  <div class="card">
    <form method="post" action="/add.php">
      <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required>
      </div>

      <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="comment">Comment *</label>
        <textarea id="comment" name="comment" required></textarea>
      </div>

      <div class="button-group">
        <button type="submit">Submit Entry</button>
        <button type="reset">Clear Form</button>
      </div>
    </form>
  </div>

  <div class="entries-section">
    <h2 class="entries-header">Recent Entries</h2>
    <?php include('view.php'); ?>
  </div>
</div>
</body>
</html>