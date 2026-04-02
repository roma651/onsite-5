<?php
include 'db.php';
$query = "SELECT m.*, t1.class_name as team1, t2.class_name as team2 
          FROM matches m 
          JOIN teams t1 ON m.team1_id = t1.id 
          JOIN teams t2 ON m.team2_id = t2.id 
          ORDER BY m.match_date DESC";
$matches = $pdo->query($query)->fetchAll();
?>

<div class="list-group">
    <?php foreach ($matches as $match): ?>
    <div class="list-group-item">
        <strong><?= $match['team1'] ?></strong> 
        <span class="badge bg-primary"><?= $match['team1_goals'] ?></span>
        -
        <span class="badge bg-primary"><?= $match['team2_goals'] ?></span>
        <strong><?= $match['team2'] ?></strong>
        <br><small><?= $match['match_date'] ?></small>
    </div>
    <?php endforeach; ?>
</div>