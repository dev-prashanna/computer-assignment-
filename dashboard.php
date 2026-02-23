<?php
require_once 'auth.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FocusFlow — Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
<style>
/* ── Reset & Root ─────────────────────────────────────── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0d0d0f;--surface:#16161a;--surface2:#1e1e24;--border:#2a2a30;
  --accent:#c8f74a;--accent-dim:rgba(200,247,74,0.10);
  --blue:#4a8cf7;--purple:#9b6ef7;--pink:#f74ac8;
  --text:#e8e8f0;--muted:#6b6b80;--danger:#ff5f5f;--green:#4af7a0;
}
body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;min-height:100vh;display:flex}

/* ── Sidebar ──────────────────────────────────────────── */
.sidebar{width:220px;min-height:100vh;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;padding:24px 0;flex-shrink:0;position:fixed;top:0;left:0;height:100vh;z-index:100;overflow-y:auto}
.sidebar-logo{padding:0 20px 20px;border-bottom:1px solid var(--border);margin-bottom:16px}
.sidebar-logo h1{font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:800;letter-spacing:-.04em}
.sidebar-logo h1 span{color:var(--accent)}
.sidebar-logo p{font-size:.78rem;color:var(--muted);margin-top:2px}

/* XP bar in sidebar */
.xp-bar-wrap{padding:12px 20px;border-bottom:1px solid var(--border);margin-bottom:12px}
.xp-label{font-size:.72rem;color:var(--muted);display:flex;justify-content:space-between;margin-bottom:5px}
.xp-label strong{color:var(--accent)}
.xp-bar{height:5px;background:var(--border);border-radius:10px;overflow:hidden}
.xp-fill{height:100%;background:var(--accent);border-radius:10px;transition:width .6s ease}
.points-display{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:var(--accent);margin-top:6px}
.points-display span{font-size:.72rem;color:var(--muted);font-family:'DM Sans',sans-serif;font-weight:400}

.nav-item{display:flex;align-items:center;gap:10px;padding:10px 20px;cursor:pointer;font-size:.9rem;font-weight:500;color:var(--muted);border-left:3px solid transparent;transition:all .2s;user-select:none}
.nav-item:hover{color:var(--text);background:var(--surface2)}
.nav-item.active{color:var(--accent);border-left-color:var(--accent);background:var(--accent-dim)}
.nav-icon{font-size:1.1rem;width:20px;text-align:center}

.sidebar-bottom{margin-top:auto;padding:16px 20px;border-top:1px solid var(--border)}
.user-info{font-size:.82rem;color:var(--muted);margin-bottom:10px}
.user-info strong{color:var(--text);display:block;font-weight:500}
.logout-btn{display:block;text-align:center;padding:8px;background:transparent;border:1px solid var(--border);border-radius:8px;color:var(--muted);font-size:.83rem;font-family:'DM Sans',sans-serif;cursor:pointer;text-decoration:none;transition:all .2s}
.logout-btn:hover{border-color:var(--danger);color:var(--danger)}

/* ── Main ────────────────────────────────────────────── */
.main{margin-left:220px;flex:1;padding:32px;min-height:100vh}
.page-header{margin-bottom:24px}
.page-header h2{font-family:'Syne',sans-serif;font-size:1.7rem;font-weight:800;letter-spacing:-.03em}
.page-header p{color:var(--muted);font-size:.88rem;margin-top:4px}

.tab-panel{display:none;animation:fadeIn .3s ease}
.tab-panel.active{display:block}
@keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}

/* ── Cards ───────────────────────────────────────────── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px}
.card-title{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;margin-bottom:14px;color:var(--muted);text-transform:uppercase;letter-spacing:.06em}

/* ── Inputs ──────────────────────────────────────────── */
input[type=text],input[type=email],textarea,select{background:var(--bg);border:1px solid var(--border);border-radius:9px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:.92rem;padding:10px 14px;outline:none;transition:border-color .2s;width:100%}
input:focus,textarea:focus,select:focus{border-color:var(--accent)}
textarea{resize:vertical;min-height:100px}
select option{background:var(--surface)}

/* ── Buttons ─────────────────────────────────────────── */
.btn{padding:9px 18px;border:none;border-radius:9px;font-family:'Syne',sans-serif;font-size:.85rem;font-weight:700;cursor:pointer;transition:opacity .2s,transform .1s;letter-spacing:.02em}
.btn:active{transform:scale(.97)}
.btn-accent{background:var(--accent);color:#0d0d0f}
.btn-accent:hover{opacity:.85}
.btn-ghost{background:var(--surface2);color:var(--text);border:1px solid var(--border)}
.btn-ghost:hover{border-color:var(--accent);color:var(--accent)}
.btn-danger{background:rgba(255,95,95,.1);color:var(--danger);border:1px solid rgba(255,95,95,.25)}
.btn-danger:hover{background:rgba(255,95,95,.2)}
.btn-sm{padding:5px 11px;font-size:.77rem}

/* ── TODO ────────────────────────────────────────────── */
.add-row{display:flex;gap:10px;margin-bottom:20px}
.add-row input{flex:1}
.add-row select{width:120px}
.todo-list{display:flex;flex-direction:column;gap:8px}
.todo-item{display:flex;align-items:center;gap:12px;background:var(--surface2);border:1px solid var(--border);border-radius:11px;padding:12px 14px;transition:opacity .2s}
.todo-item.done{opacity:.45}
.todo-item.done .todo-title{text-decoration:line-through}
.todo-check{width:20px;height:20px;border:2px solid var(--border);border-radius:6px;cursor:pointer;flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:all .2s;font-size:.75rem}
.todo-check.checked{background:var(--accent);border-color:var(--accent);color:#0d0d0f}
.todo-title{flex:1;font-size:.92rem}
.priority-badge{font-size:.7rem;padding:2px 7px;border-radius:20px;font-weight:600;font-family:'Syne',sans-serif;text-transform:uppercase;letter-spacing:.05em}
.priority-high{background:rgba(255,95,95,.12);color:var(--danger)}
.priority-medium{background:rgba(74,140,247,.12);color:var(--blue)}
.priority-low{background:rgba(74,247,160,.12);color:var(--green)}

/* ── NOTES ───────────────────────────────────────────── */
.notes-layout{display:grid;grid-template-columns:240px 1fr;gap:16px;height:560px}
.notes-list{overflow-y:auto;display:flex;flex-direction:column;gap:6px}
.note-item{padding:11px 14px;border-radius:10px;cursor:pointer;border:1px solid transparent;transition:all .2s}
.note-item:hover{background:var(--surface2);border-color:var(--border)}
.note-item.active{background:var(--accent-dim);border-color:rgba(200,247,74,.35)}
.note-item-title{font-size:.88rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.note-item-date{font-size:.73rem;color:var(--muted);margin-top:2px}
.new-note-btn{margin-bottom:10px;width:100%}
.note-editor{display:flex;flex-direction:column;gap:10px}
.note-editor input[type=text]{font-family:'Syne',sans-serif;font-size:1.05rem;font-weight:600}
.note-editor textarea{flex:1;min-height:440px}
.editor-actions{display:flex;gap:8px}

/* ── HABITS ──────────────────────────────────────────── */
.add-habit-row{display:flex;gap:10px;margin-bottom:20px;align-items:center}
.add-habit-row input{flex:1}
.add-habit-row input[type=color]{width:44px;height:40px;padding:3px;cursor:pointer;border-radius:9px;border:1px solid var(--border);background:var(--bg)}
.habits-grid{display:flex;flex-direction:column;gap:12px}
.habit-card{background:var(--surface2);border:1px solid var(--border);border-radius:13px;padding:14px 16px;display:flex;align-items:center;gap:14px}
.habit-dot{width:12px;height:12px;border-radius:50%;flex-shrink:0}
.habit-name{flex:1;font-size:.92rem;font-weight:500}
.habit-streak-badge{font-size:.75rem;color:var(--accent);font-weight:600;font-family:'Syne',sans-serif;margin-right:4px}
.week-dots{display:flex;gap:5px;margin-right:10px}
.week-dot{width:10px;height:10px;border-radius:3px;background:var(--border)}
.week-dot.filled{background:var(--accent)}
.habit-check{width:32px;height:32px;border-radius:9px;border:2px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.9rem;transition:all .2s;background:transparent}
.habit-check.done{background:var(--accent);border-color:var(--accent);color:#0d0d0f}

/* ── POMODORO ────────────────────────────────────────── */
.pomodoro-wrap{max-width:420px;margin:0 auto;text-align:center}
.pomo-tabs{display:flex;gap:8px;justify-content:center;margin-bottom:32px}
.pomo-tab{padding:7px 18px;border-radius:20px;border:1px solid var(--border);background:transparent;color:var(--muted);font-family:'DM Sans',sans-serif;font-size:.85rem;cursor:pointer;transition:all .2s}
.pomo-tab.active{background:var(--accent);border-color:var(--accent);color:#0d0d0f;font-weight:600}
.timer-ring-wrap{position:relative;width:240px;height:240px;margin:0 auto 28px}
.timer-ring-wrap svg{position:absolute;inset:0;transform:rotate(-90deg)}
.timer-track{fill:none;stroke:var(--surface2);stroke-width:8}
.timer-progress{fill:none;stroke:var(--accent);stroke-width:8;stroke-linecap:round;transition:stroke-dashoffset 1s linear}
.timer-display{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center}
.timer-time{font-family:'Syne',sans-serif;font-size:3rem;font-weight:800;letter-spacing:-.04em;line-height:1}
.timer-label{font-size:.8rem;color:var(--muted);margin-top:4px}
.pomo-controls{display:flex;gap:12px;justify-content:center;margin-bottom:20px}
.pomo-controls .btn{min-width:90px}
.pomo-session{font-size:.85rem;color:var(--muted)}
.pomo-session strong{color:var(--text)}

/* ── STATS / GRAPHS ──────────────────────────────────── */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px;text-align:center}
.stat-val{font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--accent)}
.stat-label{font-size:.78rem;color:var(--muted);margin-top:4px;text-transform:uppercase;letter-spacing:.06em}

.charts-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px}
.chart-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px}

/* Score chart */
.score-bars{display:flex;align-items:flex-end;gap:6px;height:120px;margin-top:12px}
.score-bar-wrap{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px}
.score-bar{width:100%;background:var(--accent);border-radius:4px 4px 0 0;min-height:3px;transition:height .5s ease}
.score-bar-label{font-size:.62rem;color:var(--muted)}

/* Heatmap */
.heatmap-grid{display:flex;gap:4px;flex-wrap:wrap;margin-top:12px}
.hm-week{display:flex;flex-direction:column;gap:4px}
.hm-cell{width:14px;height:14px;border-radius:3px;background:var(--surface2);transition:background .3s}
.hm-cell[data-level="1"]{background:rgba(200,247,74,.25)}
.hm-cell[data-level="2"]{background:rgba(200,247,74,.5)}
.hm-cell[data-level="3"]{background:rgba(200,247,74,.75)}
.hm-cell[data-level="4"]{background:#c8f74a}

/* Badges */
.badges-section{margin-bottom:24px}
.badges-grid{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
.badge-item{background:var(--surface2);border:1px solid var(--border);border-radius:12px;padding:10px 14px;display:flex;align-items:center;gap:10px;transition:all .2s}
.badge-item.locked{opacity:.3;filter:grayscale(1)}
.badge-icon{font-size:1.4rem}
.badge-name{font-size:.83rem;font-weight:600;font-family:'Syne',sans-serif}
.badge-desc{font-size:.72rem;color:var(--muted)}

/* Streak table */
.streak-table{width:100%;border-collapse:collapse;margin-top:12px}
.streak-table th{text-align:left;font-size:.72rem;color:var(--muted);padding:6px 10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border)}
.streak-table td{padding:10px;border-bottom:1px solid var(--border);font-size:.88rem}
.streak-table tr:last-child td{border-bottom:none}
.streak-num{font-family:'Syne',sans-serif;font-weight:700;color:var(--accent)}

/* Recent log */
.point-log-list{display:flex;flex-direction:column;gap:6px;margin-top:12px;max-height:200px;overflow-y:auto}
.log-item{display:flex;justify-content:space-between;align-items:center;padding:8px 12px;background:var(--surface2);border-radius:8px;font-size:.82rem}
.log-pts.pos{color:var(--green)}
.log-pts.neg{color:var(--danger)}

/* ── Toast ───────────────────────────────────────────── */
.toast-container{position:fixed;bottom:24px;right:24px;z-index:999;display:flex;flex-direction:column;gap:8px}
.toast{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:12px 16px;font-size:.88rem;animation:slideToast .3s ease;max-width:280px;box-shadow:0 8px 32px rgba(0,0,0,.4)}
.toast.success{border-color:rgba(200,247,74,.4);color:var(--accent)}
.toast.badge{border-color:rgba(155,110,247,.4);color:var(--purple)}
.toast.penalty{border-color:rgba(255,95,95,.3);color:var(--danger)}
@keyframes slideToast{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:none}}

/* ── Empty ───────────────────────────────────────────── */
.empty{text-align:center;padding:40px 20px;color:var(--muted)}
.empty-icon{font-size:2.5rem;margin-bottom:10px;opacity:.5}
.empty p{font-size:.88rem}

::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:10px}

@media(max-width:700px){.sidebar{display:none}.main{margin-left:0;padding:16px}.notes-layout,.charts-row{grid-template-columns:1fr;height:auto}}
</style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <h1>Focus<span>Flow</span></h1>
    <p>Stay productive 🚀</p>
  </div>

  <div class="xp-bar-wrap">
    <div class="xp-label">
      <span>Level <strong id="sb-level">1</strong></span>
      <span id="sb-xp-text">0 / 50 XP</span>
    </div>
    <div class="xp-bar"><div class="xp-fill" id="sb-xp-fill" style="width:0%"></div></div>
    <div class="points-display" id="sb-points">0 <span>pts</span></div>
  </div>

  <nav>
    <div class="nav-item active" data-tab="todo"><span class="nav-icon">✅</span> Tasks</div>
    <div class="nav-item" data-tab="notes"><span class="nav-icon">📝</span> Notes</div>
    <div class="nav-item" data-tab="habits"><span class="nav-icon">🔥</span> Habits</div>
    <div class="nav-item" data-tab="pomodoro"><span class="nav-icon">⏱️</span> Pomodoro</div>
    <div class="nav-item" data-tab="stats"><span class="nav-icon">📊</span> Stats</div>
  </nav>

  <div class="sidebar-bottom">
    <div class="user-info">
      <strong><?= htmlspecialchars($user['username']) ?></strong>
      Signed in
    </div>
    <a href="logout.php" class="logout-btn">Sign Out</a>
  </div>
</aside>

<!-- Toast container -->
<div class="toast-container" id="toast-container"></div>

<main class="main">

  <!-- ══ TODO ═══════════════════════════════════════════ -->
  <div id="todo-panel" class="tab-panel active">
    <div class="page-header"><h2>Tasks</h2><p>+5/10/20 pts per task • Stay on top of what matters</p></div>
    <div class="card">
      <div class="add-row">
        <input type="text" id="todo-input" placeholder="Add a new task…">
        <select id="todo-priority">
          <option value="medium">Medium (+10)</option>
          <option value="high">High (+20)</option>
          <option value="low">Low (+5)</option>
        </select>
        <button class="btn btn-accent" onclick="addTodo()">Add</button>
      </div>
      <div class="todo-list" id="todo-list">
        <div class="empty"><div class="empty-icon">✅</div><p>No tasks yet!</p></div>
      </div>
    </div>
  </div>

  <!-- ══ NOTES ══════════════════════════════════════════ -->
  <div id="notes-panel" class="tab-panel">
    <div class="page-header"><h2>Notes</h2><p>Capture your thoughts</p></div>
    <div class="card">
      <div class="notes-layout">
        <div>
          <button class="btn btn-accent new-note-btn" onclick="newNote()">+ New Note</button>
          <div class="notes-list" id="notes-list"><div class="empty"><p>No notes yet</p></div></div>
        </div>
        <div class="note-editor" id="note-editor" style="display:none">
          <input type="text" id="note-title" placeholder="Note title…">
          <textarea id="note-content" placeholder="Start writing…"></textarea>
          <div class="editor-actions">
            <button class="btn btn-accent" onclick="saveNote()">Save</button>
            <button class="btn btn-danger btn-sm" onclick="deleteNote()">Delete</button>
          </div>
        </div>
        <div id="note-placeholder" style="display:flex;align-items:center;justify-content:center;height:100%">
          <div class="empty"><div class="empty-icon">📝</div><p>Select or create a note</p></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ HABITS ═════════════════════════════════════════ -->
  <div id="habits-panel" class="tab-panel">
    <div class="page-header"><h2>Habit Tracker</h2><p>+15 pts base • streak bonus up to +50 • −20 pts penalty for breaking</p></div>
    <div class="card">
      <div class="add-habit-row">
        <input type="text" id="habit-input" placeholder="New habit (e.g. Drink water)">
        <input type="color" id="habit-color" value="#c8f74a" title="Pick a color">
        <button class="btn btn-accent" onclick="addHabit()">Add</button>
      </div>
      <div class="habits-grid" id="habits-list">
        <div class="empty"><div class="empty-icon">🔥</div><p>No habits yet!</p></div>
      </div>
    </div>
  </div>

  <!-- ══ POMODORO ════════════════════════════════════════ -->
  <div id="pomodoro-panel" class="tab-panel">
    <div class="page-header"><h2>Pomodoro Timer</h2><p>Focus in sprints, rest between rounds</p></div>
    <div class="card">
      <div class="pomodoro-wrap">
        <div class="pomo-tabs">
          <button class="pomo-tab active" data-mode="work"  data-mins="25">Work 25m</button>
          <button class="pomo-tab" data-mode="short" data-mins="5">Break 5m</button>
          <button class="pomo-tab" data-mode="long"  data-mins="15">Long Break 15m</button>
        </div>
        <div class="timer-ring-wrap">
          <svg viewBox="0 0 240 240" width="240" height="240">
            <circle class="timer-track"    cx="120" cy="120" r="108"/>
            <circle class="timer-progress" id="timer-ring" cx="120" cy="120" r="108"
              stroke-dasharray="678.6" stroke-dashoffset="0"/>
          </svg>
          <div class="timer-display">
            <div class="timer-time"  id="timer-display">25:00</div>
            <div class="timer-label" id="timer-mode-label">Focus Time</div>
          </div>
        </div>
        <div class="pomo-controls">
          <button class="btn btn-accent" id="pomo-start" onclick="pomodoroToggle()">Start</button>
          <button class="btn btn-ghost"  onclick="pomodoroReset()">Reset</button>
        </div>
        <div class="pomo-session">Session <strong id="pomo-session-count">1</strong> &nbsp;•&nbsp; Completed today: <strong id="pomo-done-count">0</strong></div>
      </div>
    </div>
  </div>

  <!-- ══ STATS ═══════════════════════════════════════════ -->
  <div id="stats-panel" class="tab-panel">
    <div class="page-header"><h2>Stats & Rewards</h2><p>Your productivity at a glance</p></div>

    <!-- Summary cards -->
    <div class="stats-grid" id="stats-summary">
      <div class="stat-card"><div class="stat-val" id="st-points">—</div><div class="stat-label">Total Points</div></div>
      <div class="stat-card"><div class="stat-val" id="st-level">—</div><div class="stat-label">Level</div></div>
      <div class="stat-card"><div class="stat-val" id="st-badges">—</div><div class="stat-label">Badges Earned</div></div>
      <div class="stat-card"><div class="stat-val" id="st-streak">—</div><div class="stat-label">Best Streak</div></div>
    </div>

    <!-- Charts row -->
    <div class="charts-row">
      <!-- Productivity score trend -->
      <div class="chart-card">
        <div class="card-title">📈 Productivity Score — 14 days</div>
        <div class="score-bars" id="score-chart"></div>
      </div>
      <!-- Habit heatmap -->
      <div class="chart-card">
        <div class="card-title">📅 Habit Heatmap — 12 weeks</div>
        <div class="heatmap-grid" id="heatmap-grid"></div>
        <div style="display:flex;gap:6px;align-items:center;margin-top:10px;font-size:.72rem;color:var(--muted)">
          Less
          <div style="width:12px;height:12px;border-radius:3px;background:var(--surface2)"></div>
          <div style="width:12px;height:12px;border-radius:3px;" data-level="1" class="hm-cell"></div>
          <div style="width:12px;height:12px;border-radius:3px;" data-level="2" class="hm-cell"></div>
          <div style="width:12px;height:12px;border-radius:3px;" data-level="3" class="hm-cell"></div>
          <div style="width:12px;height:12px;border-radius:3px;" data-level="4" class="hm-cell"></div>
          More
        </div>
      </div>
    </div>

    <!-- Streaks & Badges row -->
    <div class="charts-row">
      <!-- Streak table -->
      <div class="chart-card">
        <div class="card-title">🔥 Habit Streaks</div>
        <table class="streak-table" id="streak-table">
          <thead><tr><th>Habit</th><th>Current</th><th>Best</th></tr></thead>
          <tbody id="streak-body"><tr><td colspan="3" style="padding:20px;text-align:center;color:var(--muted)">No habits yet</td></tr></tbody>
        </table>
      </div>
      <!-- Recent point log -->
      <div class="chart-card">
        <div class="card-title">💫 Recent Activity</div>
        <div class="point-log-list" id="point-log"></div>
      </div>
    </div>

    <!-- Badges -->
    <div class="chart-card badges-section">
      <div class="card-title">🏅 Badges</div>
      <div class="badges-grid" id="badges-grid"></div>
    </div>
  </div>

</main>

<script>
// ── All badge definitions (mirrored from PHP) ─────────────
const ALL_BADGES = {
  first_task:  {name:'First Step',     icon:'🎯', desc:'Complete your first task'},
  task_10:     {name:'Task Master',    icon:'✅', desc:'Complete 10 tasks'},
  task_50:     {name:'Hustler',        icon:'💪', desc:'Complete 50 tasks'},
  streak_3:    {name:'On a Roll',      icon:'🔥', desc:'3-day habit streak'},
  streak_7:    {name:'Week Warrior',   icon:'⚡', desc:'7-day habit streak'},
  streak_30:   {name:'Iron Will',      icon:'🏆', desc:'30-day habit streak'},
  points_100:  {name:'Century',        icon:'💯', desc:'Earn 100 points'},
  points_500:  {name:'High Achiever',  icon:'🌟', desc:'Earn 500 points'},
  points_1000: {name:'Legendary',      icon:'👑', desc:'Earn 1000 points'},
  comeback:    {name:'Comeback Kid',   icon:'🔄', desc:'Return after a penalty'},
};

// ── Nav ───────────────────────────────────────────────────
document.querySelectorAll('.nav-item').forEach(item => {
  item.addEventListener('click', () => {
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    item.classList.add('active');
    const panel = document.getElementById(item.dataset.tab + '-panel');
    panel.classList.add('active');
    if (item.dataset.tab === 'stats') loadStats();
  });
});

// ── API helper ────────────────────────────────────────────
async function api(action, data = {}) {
  const body = new FormData();
  body.append('action', action);
  Object.entries(data).forEach(([k,v]) => body.append(k, v));
  const res = await fetch('api.php', {method:'POST', body});
  return res.json();
}

// ── Toast ─────────────────────────────────────────────────
function toast(msg, type='success', duration=3000) {
  const el = document.createElement('div');
  el.className = `toast ${type}`;
  el.textContent = msg;
  document.getElementById('toast-container').appendChild(el);
  setTimeout(() => el.remove(), duration);
}

// ── Sidebar XP update ─────────────────────────────────────
function updateSidebarXP(points, level, xpInfo) {
  document.getElementById('sb-points').innerHTML = `${points} <span>pts</span>`;
  document.getElementById('sb-level').textContent = level;
  document.getElementById('sb-xp-fill').style.width = xpInfo ? xpInfo.progress + '%' : '0%';
  document.getElementById('sb-xp-text').textContent =
    xpInfo ? `${points} / ${xpInfo.next} XP` : '';
}

// ── Load user info on boot ────────────────────────────────
async function loadUserInfo() {
  const data = await api('get_stats');
  updateSidebarXP(data.points, data.level, data.xp_info);
}

// ══ TODOS ═════════════════════════════════════════════════
let todos = [];
async function loadTodos() {
  todos = await api('get_todos');
  renderTodos();
}
function renderTodos() {
  const list = document.getElementById('todo-list');
  if (!todos.length) { list.innerHTML = '<div class="empty"><div class="empty-icon">✅</div><p>No tasks yet!</p></div>'; return; }
  list.innerHTML = todos.map(t => `
    <div class="todo-item ${t.completed==1?'done':''}" id="todo-${t.id}">
      <div class="todo-check ${t.completed==1?'checked':''}" onclick="toggleTodo(${t.id})">${t.completed==1?'✓':''}</div>
      <span class="todo-title">${esc(t.title)}</span>
      <span class="priority-badge priority-${t.priority}">${t.priority}</span>
      <button class="btn btn-danger btn-sm" onclick="deleteTodo(${t.id})">✕</button>
    </div>`).join('');
}
async function addTodo() {
  const input = document.getElementById('todo-input');
  const priority = document.getElementById('todo-priority').value;
  const title = input.value.trim();
  if (!title) return;
  await api('add_todo', {title, priority});
  input.value = '';
  loadTodos();
}
document.getElementById('todo-input').addEventListener('keydown', e => { if (e.key==='Enter') addTodo(); });
async function toggleTodo(id) {
  const res = await api('toggle_todo', {id});
  if (res.pts > 0) toast(`+${res.pts} pts! Task complete 🎯`, 'success');
  else if (res.pts < 0) toast(`${res.pts} pts — task uncompleted`, 'penalty');
  if (res.new_badges && res.new_badges.length) {
    res.new_badges.forEach(key => { const b = ALL_BADGES[key]; if (b) toast(`${b.icon} Badge unlocked: ${b.name}!`, 'badge', 5000); });
  }
  updateSidebarXP(res.total_points, res.level, null);
  loadTodos();
}
async function deleteTodo(id) {
  await api('delete_todo', {id}); loadTodos();
}

// ══ NOTES ═════════════════════════════════════════════════
let notes = [], activeNoteId = null;
async function loadNotes() { notes = await api('get_notes'); renderNotesList(); }
function renderNotesList() {
  const list = document.getElementById('notes-list');
  if (!notes.length) { list.innerHTML = '<div class="empty"><p>No notes yet</p></div>'; return; }
  list.innerHTML = notes.map(n => `
    <div class="note-item ${n.id==activeNoteId?'active':''}" onclick="openNote(${n.id})">
      <div class="note-item-title">${esc(n.title)}</div>
      <div class="note-item-date">${new Date(n.updated_at).toLocaleDateString()}</div>
    </div>`).join('');
}
function openNote(id) {
  const note = notes.find(n => n.id==id); if (!note) return;
  activeNoteId = id;
  document.getElementById('note-title').value = note.title;
  document.getElementById('note-content').value = note.content || '';
  document.getElementById('note-editor').style.display = 'flex';
  document.getElementById('note-placeholder').style.display = 'none';
  renderNotesList();
}
function newNote() {
  activeNoteId = null;
  document.getElementById('note-title').value = '';
  document.getElementById('note-content').value = '';
  document.getElementById('note-editor').style.display = 'flex';
  document.getElementById('note-placeholder').style.display = 'none';
  document.getElementById('note-title').focus();
  renderNotesList();
}
async function saveNote() {
  const title = document.getElementById('note-title').value.trim() || 'Untitled';
  const content = document.getElementById('note-content').value;
  const res = await api('save_note', {id: activeNoteId||0, title, content});
  activeNoteId = res.id;
  toast('Note saved ✓', 'success');
  loadNotes();
}
async function deleteNote() {
  if (!activeNoteId || !confirm('Delete this note?')) return;
  await api('delete_note', {id: activeNoteId});
  activeNoteId = null;
  document.getElementById('note-editor').style.display = 'none';
  document.getElementById('note-placeholder').style.display = 'flex';
  loadNotes();
}

// ══ HABITS ════════════════════════════════════════════════
let habits = [];
async function loadHabits() { habits = await api('get_habits'); renderHabits(); }
function renderHabits() {
  const list = document.getElementById('habits-list');
  if (!habits.length) { list.innerHTML = '<div class="empty"><div class="empty-icon">🔥</div><p>No habits yet!</p></div>'; return; }
  const last7 = [];
  for (let i=6;i>=0;i--) { const d=new Date(); d.setDate(d.getDate()-i); last7.push(d.toISOString().split('T')[0]); }
  list.innerHTML = habits.map(h => {
    const dots = last7.map(day=>`<div class="week-dot ${h.recent_logs.includes(day)?'filled':''}" title="${day}"></div>`).join('');
    return `<div class="habit-card">
      <div class="habit-dot" style="background:${h.color}"></div>
      <span class="habit-name">${esc(h.name)}</span>
      <span class="habit-streak-badge">🔥${h.current_streak}</span>
      <div class="week-dots">${dots}</div>
      <div class="habit-check ${h.done_today?'done':''}" onclick="toggleHabit(${h.id})">${h.done_today?'✓':''}</div>
      <button class="btn btn-danger btn-sm" onclick="deleteHabit(${h.id})" style="margin-left:6px">✕</button>
    </div>`;
  }).join('');
}
async function addHabit() {
  const name = document.getElementById('habit-input').value.trim();
  const color = document.getElementById('habit-color').value;
  if (!name) return;
  await api('add_habit', {name, color});
  document.getElementById('habit-input').value = '';
  loadHabits();
}
document.getElementById('habit-input').addEventListener('keydown', e => { if (e.key==='Enter') addHabit(); });
async function toggleHabit(id) {
  const res = await api('toggle_habit', {id});
  if (res.done) {
    const streak = res.streak?.current || 0;
    toast(`+${res.pts} pts! Habit logged 🔥 Streak: ${streak}`, 'success');
  } else {
    toast(`${res.pts} pts — habit unlogged`, 'penalty');
  }
  if (res.new_badges && res.new_badges.length) {
    res.new_badges.forEach(key => { const b=ALL_BADGES[key]; if(b) toast(`${b.icon} Badge unlocked: ${b.name}!`,'badge',5000); });
  }
  loadHabits();
  loadUserInfo();
}
async function deleteHabit(id) { await api('delete_habit', {id}); loadHabits(); }

// ══ POMODORO ══════════════════════════════════════════════
const CIRC = 678.6;
let pomoTotal=25*60, pomoLeft=25*60, pomoRunning=false, pomoTimer=null, pomoDone=0;
const modeLabelMap = {work:'Focus Time', short:'Short Break', long:'Long Break'};
document.querySelectorAll('.pomo-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    if (pomoRunning) return;
    document.querySelectorAll('.pomo-tab').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
    pomoTotal = parseInt(tab.dataset.mins)*60;
    pomoLeft  = pomoTotal;
    updateTimerDisplay();
    document.getElementById('timer-mode-label').textContent = modeLabelMap[tab.dataset.mode];
  });
});
function updateTimerDisplay() {
  const m=String(Math.floor(pomoLeft/60)).padStart(2,'0'), s=String(pomoLeft%60).padStart(2,'0');
  document.getElementById('timer-display').textContent = `${m}:${s}`;
  document.getElementById('timer-ring').style.strokeDashoffset = CIRC*(1-pomoLeft/pomoTotal);
}
function pomodoroToggle() {
  if (pomoRunning) {
    clearInterval(pomoTimer); pomoRunning=false;
    document.getElementById('pomo-start').textContent='Resume';
  } else {
    pomoRunning=true;
    document.getElementById('pomo-start').textContent='Pause';
    pomoTimer=setInterval(()=>{
      if (pomoLeft<=0) {
        clearInterval(pomoTimer); pomoRunning=false;
        document.getElementById('pomo-start').textContent='Start';
        const mode=document.querySelector('.pomo-tab.active').dataset.mode;
        if (mode==='work') { pomoDone++; document.getElementById('pomo-done-count').textContent=pomoDone; }
        toast('⏰ Timer finished! Take a break.','success',5000);
        return;
      }
      pomoLeft--; updateTimerDisplay();
    },1000);
  }
}
function pomodoroReset() {
  clearInterval(pomoTimer); pomoRunning=false; pomoLeft=pomoTotal;
  document.getElementById('pomo-start').textContent='Start';
  updateTimerDisplay();
}

// ══ STATS ═════════════════════════════════════════════════
async function loadStats() {
  const data = await api('get_stats');

  // Summary cards
  document.getElementById('st-points').textContent = data.points;
  document.getElementById('st-level').textContent  = 'Lvl ' + data.level;
  document.getElementById('st-badges').textContent = data.badges.length;
  const maxStreak = data.streaks.length ? Math.max(...data.streaks.map(s=>s.longest_streak)) : 0;
  document.getElementById('st-streak').textContent = maxStreak + ' days';

  // Update sidebar
  updateSidebarXP(data.points, data.level, data.xp_info);

  // Score chart
  renderScoreChart(data.score_history);

  // Heatmap
  renderHeatmap(data.heatmap);

  // Streaks
  const tbody = document.getElementById('streak-body');
  if (data.streaks.length) {
    tbody.innerHTML = data.streaks.map(s=>`
      <tr>
        <td><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:${s.color};margin-right:8px"></span>${esc(s.name)}</td>
        <td><span class="streak-num">🔥${s.current_streak}</span></td>
        <td><span class="streak-num">⚡${s.longest_streak}</span></td>
      </tr>`).join('');
  } else {
    tbody.innerHTML = '<tr><td colspan="3" style="padding:20px;text-align:center;color:var(--muted)">No habits yet</td></tr>';
  }

  // Point log
  const logEl = document.getElementById('point-log');
  if (data.recent_log.length) {
    logEl.innerHTML = data.recent_log.map(l=>`
      <div class="log-item">
        <span>${esc(l.reason)}</span>
        <span class="log-pts ${l.points>0?'pos':'neg'}">${l.points>0?'+':''}${l.points}</span>
      </div>`).join('');
  } else {
    logEl.innerHTML = '<div class="empty"><p>No activity yet</p></div>';
  }

  // Badges
  const earnedKeys = data.badges.map(b=>b.badge_key);
  document.getElementById('badges-grid').innerHTML =
    Object.entries(ALL_BADGES).map(([key,b])=>`
      <div class="badge-item ${earnedKeys.includes(key)?'':'locked'}" title="${earnedKeys.includes(key)?'Earned!':'Locked'}">
        <div class="badge-icon">${b.icon}</div>
        <div>
          <div class="badge-name">${b.name}</div>
          <div class="badge-desc">${b.desc}</div>
        </div>
      </div>`).join('');
}

function renderScoreChart(history) {
  const container = document.getElementById('score-chart');
  if (!history.length) { container.innerHTML='<div class="empty" style="width:100%"><p>No data yet</p></div>'; return; }
  const max = Math.max(...history.map(d=>d.score), 1);
  // Fill last 14 days
  const days = {};
  for (let i=13;i>=0;i--) { const d=new Date(); d.setDate(d.getDate()-i); days[d.toISOString().split('T')[0]]=0; }
  history.forEach(d=>{ if(days[d.log_date]!==undefined) days[d.log_date]=d.score; });
  container.innerHTML = Object.entries(days).map(([date,score])=>{
    const h = Math.max((score/max)*100, score>0?5:0);
    const label = new Date(date+'T12:00:00').toLocaleDateString('en',{month:'numeric',day:'numeric'});
    return `<div class="score-bar-wrap">
      <div class="score-bar" style="height:${h}%" title="${score} pts on ${date}"></div>
      <div class="score-bar-label">${label}</div>
    </div>`;
  }).join('');
}

function renderHeatmap(heatmapData) {
  const container = document.getElementById('heatmap-grid');
  const dateMap = {};
  heatmapData.forEach(d=>dateMap[d.log_date]=parseInt(d.count));

  // Build 12 full weeks (84 days), starting from sunday
  const today = new Date();
  const end = new Date(today);
  const startDay = new Date(today);
  startDay.setDate(today.getDate() - 83);

  // Pad to start of week (Sunday)
  const dayOfWeek = startDay.getDay();
  startDay.setDate(startDay.getDate() - dayOfWeek);

  const weeks = [];
  let current = new Date(startDay);
  while (current <= end || weeks.length < 12) {
    const week = [];
    for (let d=0;d<7;d++) {
      const dateStr = current.toISOString().split('T')[0];
      const count = dateMap[dateStr] || 0;
      const level = count===0?0:count===1?1:count<=2?2:count<=3?3:4;
      const isFuture = current > today;
      week.push({dateStr, level, count, isFuture});
      current.setDate(current.getDate()+1);
    }
    weeks.push(week);
    if (weeks.length >= 13) break;
  }

  container.innerHTML = weeks.map(week=>`
    <div class="hm-week">${week.map(cell=>`
      <div class="hm-cell" data-level="${cell.isFuture?0:cell.level}"
        title="${cell.dateStr}: ${cell.count} habits" style="${cell.isFuture?'opacity:.2':''}"></div>
    `).join('')}</div>`).join('');
}

// ── Utility ───────────────────────────────────────────────
function esc(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Init ──────────────────────────────────────────────────
updateTimerDisplay();
loadTodos();
loadNotes();
loadHabits();
loadUserInfo();
</script>
</body>
</html>
