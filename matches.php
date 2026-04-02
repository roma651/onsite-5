<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $t1 = $_POST['team1_id'];
    $t2 = $_POST['team2_id'];
    $g1 = $_POST['team1_goals'];
    $g2 = $_POST['team2_goals'];

    $stmt = $pdo->prepare("INSERT INTO matches (team1_id, team2_id, team1_goals, team2_goals, match_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$t1, $t2, $g1, $g2]);

   
    $pdo->prepare("UPDATE teams SET goals_scored = goals_scored + ?, goals_conceded = goals_conceded + ? WHERE id = ?")->execute([$g1, $g2, $t1]);
    $pdo->prepare("UPDATE teams SET goals_scored = goals_scored + ?, goals_conceded = goals_conceded + ? WHERE id = ?")->execute([$g2, $g1, $t2]);

    if ($g1 > $g2) {
        $pdo->prepare("UPDATE teams SET points = points + 3 WHERE id = ?")->execute([$t1]);
    } elseif ($g1 < $g2) {
        $pdo->prepare("UPDATE teams SET points = points + 3 WHERE id = ?")->execute([$t2]);
    } else {
        $pdo->prepare("UPDATE teams SET points = points + 1 WHERE id = ?")->execute([$t1]);
        $pdo->prepare("UPDATE teams SET points = points + 1 WHERE id = ?")->execute([$t2]);
    }
}
?>