<?php
// api.php — handles all JSON AJAX requests (v2)
require_once 'auth.php';
require_once 'db.php';
require_once 'rewards.php';

header('Content-Type: application/json');

if (!isLoggedIn()) { echo json_encode(['error' => 'Unauthorized']); exit; }

$user = currentUser();
$uid  = $user['id'];
$db   = getDB();

$action = $_REQUEST['action'] ?? '';

// ─── TODOS ───────────────────────────────────────────────────
if ($action === 'get_todos') {
    $stmt = $db->prepare("SELECT * FROM todos WHERE user_id=? ORDER BY completed ASC, created_at DESC");
    $stmt->execute([$uid]);
    echo json_encode($stmt->fetchAll());

} elseif ($action === 'add_todo') {
    $title    = trim($_POST['title'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    if (!$title) { echo json_encode(['error' => 'Title required']); exit; }
    $stmt = $db->prepare("INSERT INTO todos (user_id, title, priority) VALUES (?,?,?)");
    $stmt->execute([$uid, $title, $priority]);
    echo json_encode(['id' => $db->lastInsertId(), 'title' => $title, 'priority' => $priority, 'completed' => 0]);

} elseif ($action === 'toggle_todo') {
    $id = (int)($_POST['id'] ?? 0);
    // get current state
    $s = $db->prepare("SELECT completed, priority FROM todos WHERE id=? AND user_id=?");
    $s->execute([$id, $uid]);
    $todo = $s->fetch();
    if (!$todo) { echo json_encode(['error' => 'Not found']); exit; }

    $newState = $todo['completed'] ? 0 : 1;
    $completedAt = $newState ? date('Y-m-d H:i:s') : null;
    $db->prepare("UPDATE todos SET completed=?, completed_at=? WHERE id=? AND user_id=?")
       ->execute([$newState, $completedAt, $id, $uid]);

    $newBadges = [];
    $pts = 0;
    if ($newState === 1) {
        // Award points based on priority
        $pts = POINTS['task_' . $todo['priority']];
        awardPoints($uid, $pts, "Completed task ({$todo['priority']} priority)");
        updateProductivityLog($uid);
        $newBadges = checkBadges($uid);
    } else {
        // Uncompleting — take points back
        $pts = -POINTS['task_' . $todo['priority']];
        awardPoints($uid, $pts, "Uncompleted task");
        updateProductivityLog($uid);
    }

    $userRow = $db->prepare("SELECT points, level FROM users WHERE id=?");
    $userRow->execute([$uid]);
    $u = $userRow->fetch();

    echo json_encode(['ok' => true, 'pts' => $pts, 'total_points' => $u['points'], 'level' => $u['level'], 'new_badges' => $newBadges]);

} elseif ($action === 'delete_todo') {
    $id = (int)($_POST['id'] ?? 0);
    $db->prepare("DELETE FROM todos WHERE id=? AND user_id=?")->execute([$id, $uid]);
    echo json_encode(['ok' => true]);

// ─── NOTES ───────────────────────────────────────────────────
} elseif ($action === 'get_notes') {
    $stmt = $db->prepare("SELECT * FROM notes WHERE user_id=? ORDER BY updated_at DESC");
    $stmt->execute([$uid]);
    echo json_encode($stmt->fetchAll());

} elseif ($action === 'save_note') {
    $id      = (int)($_POST['id'] ?? 0);
    $title   = trim($_POST['title'] ?? 'Untitled');
    $content = $_POST['content'] ?? '';
    if ($id) {
        $db->prepare("UPDATE notes SET title=?, content=? WHERE id=? AND user_id=?")->execute([$title, $content, $id, $uid]);
        echo json_encode(['id' => $id]);
    } else {
        $db->prepare("INSERT INTO notes (user_id, title, content) VALUES (?,?,?)")->execute([$uid, $title, $content]);
        echo json_encode(['id' => $db->lastInsertId()]);
    }

} elseif ($action === 'delete_note') {
    $id = (int)($_POST['id'] ?? 0);
    $db->prepare("DELETE FROM notes WHERE id=? AND user_id=?")->execute([$id, $uid]);
    echo json_encode(['ok' => true]);

// ─── HABITS ──────────────────────────────────────────────────
} elseif ($action === 'get_habits') {
    $stmt = $db->prepare("SELECT * FROM habits WHERE user_id=? ORDER BY created_at ASC");
    $stmt->execute([$uid]);
    $habits = $stmt->fetchAll();
    $today  = date('Y-m-d');

    foreach ($habits as &$h) {
        $s = $db->prepare("SELECT COUNT(*) FROM habit_logs WHERE habit_id=? AND log_date=?");
        $s->execute([$h['id'], $today]);
        $h['done_today'] = (bool)$s->fetchColumn();

        // Last 7 days
        $s = $db->prepare("SELECT log_date FROM habit_logs WHERE habit_id=? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) ORDER BY log_date ASC");
        $s->execute([$h['id']]);
        $h['recent_logs'] = array_column($s->fetchAll(), 'log_date');
    }
    echo json_encode($habits);

} elseif ($action === 'add_habit') {
    $name  = trim($_POST['name'] ?? '');
    $color = $_POST['color'] ?? '#c8f74a';
    if (!$name) { echo json_encode(['error' => 'Name required']); exit; }
    $db->prepare("INSERT INTO habits (user_id, name, color) VALUES (?,?,?)")->execute([$uid, $name, $color]);
    echo json_encode(['id' => $db->lastInsertId()]);

} elseif ($action === 'toggle_habit') {
    $id    = (int)($_POST['id'] ?? 0);
    $today = date('Y-m-d');
    $s = $db->prepare("SELECT id FROM habit_logs WHERE habit_id=? AND user_id=? AND log_date=?");
    $s->execute([$id, $uid, $today]);

    $newBadges = []; $pts = 0; $streakInfo = [];

    if ($s->fetch()) {
        // Un-log — remove
        $db->prepare("DELETE FROM habit_logs WHERE habit_id=? AND user_id=? AND log_date=?")->execute([$id, $uid, $today]);
        $streakInfo = recalcStreak($id, $uid);
        // Small penalty for un-doing
        awardPoints($uid, -POINTS['habit_done'], "Un-logged habit");
        $pts = -POINTS['habit_done'];
        updateProductivityLog($uid);
        echo json_encode(['done' => false, 'pts' => $pts, 'streak' => $streakInfo]);
    } else {
        // Log it
        $db->prepare("INSERT INTO habit_logs (habit_id, user_id, log_date) VALUES (?,?,?)")->execute([$id, $uid, $today]);
        $streakInfo = recalcStreak($id, $uid);

        // Base points
        $pts = POINTS['habit_done'];
        // Streak bonus
        $streakBonus = min($streakInfo['current'], 10) * POINTS['habit_streak'];
        $pts += $streakBonus;

        awardPoints($uid, $pts, "Logged habit (streak: {$streakInfo['current']})");
        updateProductivityLog($uid);
        $newBadges = checkBadges($uid);

        echo json_encode(['done' => true, 'pts' => $pts, 'streak' => $streakInfo, 'new_badges' => $newBadges]);
    }

} elseif ($action === 'delete_habit') {
    $id = (int)($_POST['id'] ?? 0);
    $db->prepare("DELETE FROM habits WHERE id=? AND user_id=?")->execute([$id, $uid]);
    echo json_encode(['ok' => true]);

// ─── STATS / GRAPHS ──────────────────────────────────────────
} elseif ($action === 'get_stats') {
    // User summary
    $s = $db->prepare("SELECT points, level FROM users WHERE id=?");
    $s->execute([$uid]);
    $u = $s->fetch();

    // Recent point log
    $s = $db->prepare("SELECT points, reason, created_at FROM point_log WHERE user_id=? ORDER BY created_at DESC LIMIT 10");
    $s->execute([$uid]);
    $recentLog = $s->fetchAll();

    // Badges earned
    $s = $db->prepare("SELECT badge_key, earned_at FROM badges WHERE user_id=? ORDER BY earned_at DESC");
    $s->execute([$uid]);
    $earnedBadges = $s->fetchAll();

    // Productivity score — last 14 days
    $s = $db->prepare("SELECT log_date, score, tasks_done, habits_done FROM productivity_log WHERE user_id=? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) ORDER BY log_date ASC");
    $s->execute([$uid]);
    $scoreHistory = $s->fetchAll();

    // Habit heatmap — last 12 weeks (84 days)
    $s = $db->prepare("SELECT log_date, COUNT(*) as count FROM habit_logs WHERE user_id=? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 83 DAY) GROUP BY log_date ORDER BY log_date ASC");
    $s->execute([$uid]);
    $heatmap = $s->fetchAll();

    // Streak table
    $s = $db->prepare("SELECT name, color, current_streak, longest_streak FROM habits WHERE user_id=? ORDER BY current_streak DESC");
    $s->execute([$uid]);
    $streaks = $s->fetchAll();

    // Level XP info
    $xpInfo = getNextLevelXP((int)$u['points']);

    echo json_encode([
        'points'       => (int)$u['points'],
        'level'        => (int)$u['level'],
        'xp_info'      => $xpInfo,
        'recent_log'   => $recentLog,
        'badges'       => $earnedBadges,
        'score_history'=> $scoreHistory,
        'heatmap'      => $heatmap,
        'streaks'      => $streaks,
    ]);

} else {
    echo json_encode(['error' => 'Unknown action']);
}
