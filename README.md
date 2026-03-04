 FocusFlow
A Web-Based Personal Productivity Management System

A fully offline, multi-user productivity web application built with pure HTML5, CSS3, PHP 8.0, vanilla JavaScript, and MySQL — no frameworks, no internet required.


📌 Overview
FocusFlow is a lightweight personal productivity system developed as a mini project for the Department of Computer Science at St. Xavier's College, Kathmandu, Nepal. It brings eight powerful productivity modules together in one clean, dark-themed interface — all running locally on your machine via XAMPP.

✨ Features
ModuleDescription✅ Task ManagerCreate, edit, complete, and delete tasks with priorities, categories, subtasks, due dates, and recurring schedules📅 CalendarMonthly calendar with per-day task assignment and completion tracking📝 NotesFreeform note-taking with automatic timestamping🔥 Habit TrackerDaily habit logging with streak tracking and 7-day visual history⏱️ Pomodoro TimerConfigurable 25/5/15 minute focus and break timer with browser notifications🎵 Focus MusicSix real-time ambient sounds generated via Web Audio API — no audio files needed🚫 Distraction BlockerFocus session countdown with hosts-file-based website blocking instructions🏆 Statistics & RewardsPoints, 10 levels, 10 badges, productivity charts, habit heatmap, and weekly review

🛠️ Tech Stack
TechnologyVersionPurposePHP8.0Server-side scripting and backend logicMySQL8.0Relational database managementHTML55Page structure and semanticsCSS33Styling, animations, dark themeJavaScriptES6+Client-side interactivity and AJAXXAMPP8.xLocal Apache + MySQL + PHP serverWeb Audio APINativeReal-time ambient sound synthesis

📁 Project Structure
htdocs/productivity_app/
│
├── schema.sql        # Full database schema (run once in phpMyAdmin)
├── db.php            # PDO database connection helper
├── auth.php          # Session management and login/logout helpers
├── rewards.php       # Points, badges, streak, and level logic
├── index.php         # Login and registration page
├── dashboard.php     # Main application (all 8 modules)
├── api.php           # JSON API endpoint for all AJAX requests
├── logout.php        # Session destroy and redirect
└── blocker.txt       # Hosts file entries for manual site blocking

⚙️ Installation and Setup
Prerequisites

XAMPP (version 8.x or higher)
A modern web browser (Chrome 90+, Firefox 88+, Edge 90+)

Steps
1. Clone the repository
bashgit clone https://github.com/your-username/focusflow.git
2. Move to XAMPP's htdocs folder
bash# Windows
mv focusflow C:/xampp/htdocs/productivity_app

# macOS / Linux
mv focusflow /opt/lampp/htdocs/productivity_app
```

**3. Start XAMPP**
- Open the XAMPP Control Panel
- Start **Apache** and **MySQL**

**4. Set up the database**
- Open your browser and go to `http://localhost/phpmyadmin`
- Create a new database named `productivity_app`
- Click **Import** and select `schema.sql`
- Click **Go**

**5. Run the application**
- Open your browser and go to:
```
http://localhost/productivity_app/

Register a new account and start using FocusFlow!


🔐 Security Features

🔒 bcrypt password hashing — passwords are never stored in plain text
🛡️ PDO prepared statements — full protection against SQL injection
🔑 Session-based authentication — every protected page checks for a valid login
🧹 XSS prevention — all user-generated content is escaped before rendering
👤 User data isolation — every query filters by user_id, preventing cross-account data access


🗄️ Database Schema
The application uses 12 normalised tables (3NF):
users · todos · subtasks · calendar_tasks · daily_goals · notes · habits · habit_logs · point_log · badges · productivity_log · focus_sessions

🏅 Gamification System
ElementDetailsPointsEarned by completing tasks, logging habits, and finishing focus sessionsLevels10 progression levels based on total points accumulatedBadges10 unique badges unlocked by specific achievementsPenaltiesPoints deducted for breaking habit streaks

📋 Requirements
Hardware

Processor: Intel Core i3 or equivalent
RAM: 2 GB minimum, 4 GB recommended
Storage: 100 MB for XAMPP and project files

Software

Windows 10/11, macOS 10.15+, or Ubuntu 20.04+
XAMPP 8.x
Chrome 90+, Firefox 88+, or Edge 90+


🚀 Future Improvements

 Mobile responsive design
 Email and SMS deadline reminders
 Drag-and-drop task reordering
 Progressive Web App (PWA) support
 CSV / PDF data export
 Dark / Light theme toggle
 Automated distraction blocking via desktop companion app
 Social leaderboard
 PHPUnit automated testing
 RESTful API refactoring


👨‍💻 Author
Prashanna Tiwari
Roll No. 931
Department of Computer Science
St. Xavier's College, Kathmandu, Nepal

👩‍🏫 Supervisor
Mrs. Jamuna Maharjan
Lecturer, Department of Computer Science
St. Xavier's College, Kathmandu, Nepal

📚 References

PHP Group — PHP 8.0 Manual
MySQL AB — MySQL 8.0 Reference Manual
Apache Friends — XAMPP
Mozilla Developer Network — MDN Web Docs
Mozilla Developer Network — Web Audio API
F. Cirillo — The Pomodoro Technique, Currency, 2018
OWASP Foundation — SQL Injection Prevention
OWASP Foundation — XSS Prevention


📄 License
This project was developed for academic purposes at St. Xavier's College, Kathmandu, Nepal. Not intended for commercial use.
