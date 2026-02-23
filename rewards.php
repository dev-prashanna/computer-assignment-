<?php
// rewards.php — Points, badges, streaks, productivity log helpers
require_once 'db.php';

// ── Badge definitions ────────────────────────────────────────
const BADGES = [
    'first_task'      => ['name' => 'First Step',      'icon' => '🎯', 'desc' => 'Complete your first task'],
    'task_10'         => ['name' => 'Task Master',     'icon' => '✅', 'desc' => 'Complete 10 tasks'],
    'task_50'         => ['name' => 'Hustler',         'icon' => '💪', 'desc' => 'Complete 50 tasks'],
    'streak_3'        => ['name' => 'On a Roll',       'icon' => '🔥', 'desc' => '3-day habit streak'],
    'streak_7'        => ['name' => 'Week Warrior',    'icon' => '⚡', 'desc' => '7-day habit streak'],
    'streak_30'       => ['name' => 'Iron Will',       'icon' => '🏆', 'desc' => '30-day habit streak'],
    'points_100'      => ['name' => 'Century',         'icon' => '💯', 'desc' => 'Earn 100 points'],
    'points_500'      => ['name' => 'High Achiever',   'icon' => '🌟', 'desc' => 'Earn 500 points'],
    'points_1000'     => ['name' => 'Legendary',       'icon' => '👑', 'desc' => 'Earn 1000 points'],
    'comeback'        => ['name' => 'Comeback Kid',    'icon' => '🔄', 'desc' => 'Return after a penalty'],
];

// Points per action
const POINTS = [
    'task_low'      =>  5,
    'task_medium'   => 10,
    'task_high'     => 20,
    'habit_streak'  =>  5,   // per day of streak (bonus)
    'habit_done'    => 15,
    'streak_broken' => -20,  // penalty
];

// Level thresholds
function getLevel(int $points): int {
    $thresholds = [0, 50, 150, 300, 500, 750, 1100, 1500, 2100, 3000];
    $level = 1;
    foreach ($thresholds as $i => $t) {
        if ($points >= $t) $level = $i + 1;
    }
    return min($level, 10);
}

function getNextLevelXP(int $points): array {
    $thresholds = [50, 150, 300, 500, 750, 1100, 1500, 2100, 3000, 9999];
    $level = getLevel($points);
    $next = $thresholds[$level - 1];
    $prev = $level > 1 ? $thresholds[$level - 2] : 0;
    return [
        'next'     => $next,
        'prev'     => $prev,
        'progress' => $next === 9999 ? 100 : round(($points - $prev) / ($next - $prev) * 100),
    ];
}

// ── Award points ─────────────────────────────────────────────
function awardPoints(int $userId, int $pts, string $reason): void {
    $db = getDB();
    $db->prepare("INSERT INTO point_log (user_id, points, reason) VALUES (?,?,?)")
       ->execute([$userId, $pts, $reason]);
    $db->prepare("UPDATE users SET points = GREATEST(0, points + ?), level = ? WHERE id = ?")
       ->execute([$pts, getLevel(getUserPoints($userId) + $pts), $userId]);
}

function getUserPoints(int $userId): int {
    $db = getDB();
    $s = $db->prepare("SELECT points FROM users WHERE id=?");
    $s->execute([$userId]);
    return (int)($s->fetchColumn() ?? 0);
}

// ── Award badge (idempotent) ──────────────────────────────────
function awardBadge(int $userId, string $key): bool {
    if (!isset(BADGES[$key])) return false;
    $db = getDB();
    try {
        $db->prepare("INSERT IGNORE INTO badges (user_id, badge_key) VALUES (?,?)")
           ->execute([$userId, $key]);
        return $db->rowCount() > 0; // true = newly earned
    } catch (\Exception $e) { return false; }
}

// ── Check and award all applicable badges ────────────────────
function checkBadges(int $userId): array {
    $db = getDB();
    $newBadges = [];

    $points = getUserPoints($userId);

    // Task-based
    $s = $db->prepare("SELECT COUNT(*) FROM todos WHERE user_id=? AND completed=1");
    $s->execute([$userId]); $tasksDone = (int)$s->fetchColumn();

    if ($tasksDone >= 1  && awardBadge($userId, 'first_task')) $newBadges[] = 'first_task';
    if ($tasksDone >= 10 && awardBadge($userId, 'task_10'))    $newBadges[] = 'task_10';
    if ($tasksDone >= 50 && awardBadge($userId, 'task_50'))    $newBadges[] = 'task_50';

    // Points-based
    if ($points >= 100  && awardBadge($userId, 'points_100'))  $newBadges[] = 'points_100';
    if ($points >= 500  && awardBadge($userId, 'points_500'))  $newBadges[] = 'points_500';
    if ($points >= 1000 && awardBadge($userId, 'points_1000')) $newBadges[] = 'points_1000';

    // Streak-based (check longest streak across all habits)
    $s = $db->prepare("SELECT MAX(longest_streak) FROM habits WHERE user_id=?");
    $s->execute([$userId]); $maxStreak = (int)$s->fetchColumn();

    if ($maxStreak >= 3  && awardBadge($userId, 'streak_3'))  $newBadges[] = 'streak_3';
    if ($maxStreak >= 7  && awardBadge($userId, 'streak_7'))  $newBadges[] = 'streak_7';
    if ($maxStreak >= 30 && awardBadge($userId, 'streak_30')) $newBadges[] = 'streak_30';

    return $newBadges;
}

// ── Recalculate habit streak ──────────────────────────────────
function recalcStreak(int $habitId, int $userId): array {
    $db = getDB();
    $s = $db->prepare("SELECT log_date FROM habit_logs WHERE habit_id=? ORDER BY log_date DESC");
    $s->execute([$habitId]);
    $dates = array_column($s->fetchAll(), 'log_date');

    if (empty($dates)) {
        $db->prepare("UPDATE habits SET current_streak=0 WHERE id=?")->execute([$habitId]);
        return ['current' => 0, 'broken' => false];
    }

    $streak = 1;
    $broken = false;
    $today  = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    // If last log isn't today or yesterday, streak is broken
    if ($dates[0] !== $today && $dates[0] !== $yesterday) {
        $broken = true;
        $streak = 0;
    } else {
        for ($i = 1; $i < count($dates); $i++) {
            $expected = date('Y-m-d', strtotime($dates[$i-1] . ' -1 day'));
            if ($dates[$i] === $expected) { $streak++; }
            else break;
        }
    }

    $s = $db->prepare("SELECT longest_streak FROM habits WHERE id=?");
    $s->execute([$habitId]);
    $longest = max((int)$s->fetchColumn(), $streak);

    $db->prepare("UPDATE habits SET current_streak=?, longest_streak=? WHERE id=?")
       ->execute([$streak, $longest, $habitId]);

    return ['current' => $streak, 'broken' => $broken, 'longest' => $longest];
}

// ── Update daily productivity log ─────────────────────────────
function updateProductivityLog(int $userId): void {
    $db  = getDB();
    $today = date('Y-m-d');

    $s = $db->prepare("SELECT COUNT(*) FROM todos WHERE user_id=? AND DATE(completed_at)=?");
    $s->execute([$userId, $today]); $tasksDone = (int)$s->fetchColumn();

    $s = $db->prepare("SELECT COUNT(*) FROM habit_logs WHERE user_id=? AND log_date=?");
    $s->execute([$userId, $today]); $habitsDone = (int)$s->fetchColumn();

    $score = ($tasksDone * 10) + ($habitsDone * 15);

    $db->prepare("INSERT INTO productivity_log (user_id, log_date, tasks_done, habits_done, score)
                  VALUES (?,?,?,?,?)
                  ON DUPLICATE KEY UPDATE tasks_done=?, habits_done=?, score=?")
       ->execute([$userId, $today, $tasksDone, $habitsDone, $score, $tasksDone, $habitsDone, $score]);
}
