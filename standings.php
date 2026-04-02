<?php
include 'db.php';
$stmt = $pdo->query("SELECT *, (goals_scored - goals_conceded) AS goal_diff FROM teams ORDER BY points DESC, goal_diff DESC");
$teams = $stmt->fetchAll();
?>

<table class="table">
    <thead>
        <tr>
            <th>sequence</th>
            <th>team</th>
            <th>points</th>
            <th>whith</th>
            <th>aginest</th>
            <th>deffirnce</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($teams as $index => $team): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars($team['class_name']) ?></td>
            <td><?= $team['points'] ?></td>
            <td><?= $team['goals_scored'] ?></td>
            <td><?= $team['goals_conceded'] ?></td>
            <td><?= $team['goal_diff'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>