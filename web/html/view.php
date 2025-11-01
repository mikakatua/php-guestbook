<?php
require('db_connect.php'); 

$sql = "SELECT * FROM $tbl_name ORDER BY id DESC LIMIT 10";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
?>
<div class="entry">
  <div class="entry-header">
    <span class="entry-name"><?php echo htmlspecialchars($row['name']); ?></span>
    <span class="entry-id">#<?php echo htmlspecialchars($row['id']); ?></span>
  </div>
  <div class="entry-email"><?php echo htmlspecialchars($row['email']); ?></div>
  <div class="entry-comment"><?php echo nl2br(htmlspecialchars($row['comment'])); ?></div>
  <div class="entry-date"><?php echo tz_date($row['datetime'], 'UTC', 'F j, Y \a\t g:i A'); ?></div>
</div>
<?php
  }
} else {
?>
<div class="no-entries">
  <p>No entries yet. Be the first to sign our guestbook!</p>
</div>
<?php
}

$conn->close();
?>