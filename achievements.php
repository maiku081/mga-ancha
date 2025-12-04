<?php
// Login check removed for testing
// session_start();
// if (!isset($_SESSION['user_name'])) {
//     header("Location: login.php");
//     exit();
// }
// $username = htmlspecialchars($_SESSION['user_name']);
$username = "Guest"; // Default username for testing
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PyQuest - Achievements</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ff00ff;
            --secondary: #00ffff;
            --accent: #ffff00;
            --bg: #000000;
            --screen: #1a1a2e;
            --pixel: 2px;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Press Start 2P', cursive;
            image-rendering: pixelated;
        }
        body {
            background: var(--bg);
            color: var(--primary);
            min-height: 100vh;
            background: 
                url('https://i.giphy.com/media/KAq5w47R9rmTuvtOYp3/giphy.gif') center/cover no-repeat fixed,
                radial-gradient(circle at center, rgba(26, 26, 46, 0.9) 0%, rgba(0, 0, 0, 0.95) 100%),
                repeating-linear-gradient(
                    0deg,
                    rgba(255, 0, 255, 0.1) 0px,
                    rgba(255, 0, 255, 0.1) 1px,
                    transparent 1px,
                    transparent 2px
                );
            background-blend-mode: overlay, normal, normal;
            font-size: 16px;
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
            padding: 2rem;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg, 
                rgba(0, 0, 0, 0.8) 0%, 
                rgba(26, 26, 46, 0.7) 100%
            );
            z-index: -1;
            pointer-events: none;
        }
        .screen {
            position: relative;
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            background: var(--screen);
            border: 4px solid var(--primary);
            transform-style: preserve-3d;
            box-shadow: 
                20px 20px 0 rgba(255, 0, 255, 0.2),
                40px 40px 0 rgba(0, 255, 255, 0.1);
        }
        h1, h2, h3 {
            color: var(--accent);
            text-shadow: 
                3px 3px 0 var(--primary),
                6px 6px 0 var(--secondary);
            margin: 1rem 0;
            line-height: 1.3;
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            margin-left: 1rem;
            font-size: 0.7rem;
            border-radius: 4px;
        }
        .beginner { background: #4CAF50; color: #000; }
        .intermediate { background: #2196F3; color: #000; }
        .advanced { background: #f44336; color: #000; }
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
            margin: 2rem auto 0;
            align-items: stretch;
            width: 100%;
            max-width: 1200px;
            padding: 0 1rem;
        }
        .taskbar {
            position: fixed; top: 0; left: 0; width: 100%; height: 80px;
            background: rgba(0, 0, 0, 0.9); border-bottom: 3px solid var(--primary);
            z-index: 1000; padding: 1.2rem 3rem;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 15px rgba(255, 0, 255, 0.4);
        }
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background: rgba(0, 0, 0, 0.95);
            min-width: 220px;
            border: 1px solid var(--primary);
            border-radius: 4px;
            z-index: 1001;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
            padding: 0.5rem 0;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-top: 2px solid var(--accent);
            transform-origin: top right;
            animation: dropdownFadeIn 0.2s ease-out;
        }
        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dropdown-content a {
            color: var(--primary);
            padding: 12px 20px;
            text-decoration: none;
            display: block;
            font-family: 'Press Start 2P', cursive;
            font-size: 0.7rem;
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(255, 0, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        .dropdown-content a:last-child { border-bottom: none; }
        .dropdown-content a:hover {
            background: rgba(255, 0, 255, 0.1);
            color: var(--accent);
            padding-left: 25px;
        }
        .dropdown:hover .dropdown-content { display: block; animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        /* Card styles */
        .achievement-card {
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid var(--secondary);
            padding: 1.5rem;
            margin: 1rem 0;
            transition: all 0.3s;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .achievement-card:hover {
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0 var(--primary);
            border-color: var(--primary);
        }
        .locked { opacity: 0.6; pointer-events: none; }
        .achievement-card.locked::after {
            content: '🔒';
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.4rem;
            text-shadow: 0 0 6px rgba(0, 0, 0, 0.6);
        }
        .achievement-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        .achievement-card .achievement-desc, .achievement-card p {
            color: #f5f5f5;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: center;
            }
            .achievement-card {
                width: 100%;
                max-width: 100%;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Taskbar -->
    <div class="taskbar">
        <div class="taskbar-left" style="display: flex; align-items: center; gap: 1.5rem;">
            <div class="logo" style="display: flex; align-items: center; gap: 1rem; margin: 0; padding: 0;">
                <img src="PyQuest2.png" alt="PyQuest Logo" style="width: 40px; height: 40px; object-fit: contain;">
                <a href="index.php" style="color: var(--accent); text-decoration: none; font-size: 1.1rem; text-shadow: 0 0 5px var(--accent);">
                    PyQuest
                </a>
            </div>
        </div>
        <div class="taskbar-right" style="display: flex; gap: 1.5rem; align-items: center; margin-left: auto; margin-right: 2rem; position: relative;">
            <!-- Profile Dropdown -->
            <div class="dropdown" style="position: relative; display: inline-block;">
                <button class="dropbtn" style="
                    padding: 0.7rem 1.5rem;
                    background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(0, 20, 30, 0.9));
                    border: 2px solid var(--primary);
                    color: var(--accent);
                    font-family: 'Press Start 2P', cursive;
                    font-size: 0.8rem;
                    cursor: pointer;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    position: relative;
                    overflow: hidden;
                    z-index: 1;
                    box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    border-radius: 6px;
                    text-shadow: 0 0 8px rgba(0, 255, 255, 0.5);
                ">
                    <span style="position: relative; z-index: 2; filter: drop-shadow(0 0 3px var(--accent));">👤</span>
                    <span style="position: relative; z-index: 2;"><?php echo strtoupper($username); ?></span>
                    <span style="position: relative; z-index: 2; margin-left: 0.25rem; font-size: 0.6em; transition: transform 0.3s ease;">▼</span>
                </button>
                <div class="dropdown-content" style="
                    display: none;
                    position: absolute;
                    right: 0;
                    top: calc(100% + 5px);
                    background: rgba(5, 10, 20, 0.98);
                    min-width: 250px;
                    border: 2px solid var(--primary);
                    border-radius: 8px;
                    z-index: 1001;
                    box-shadow: 0 5px 25px rgba(0, 255, 255, 0.2);
                    padding: 0.75rem 0;
                    backdrop-filter: blur(12px);
                    -webkit-backdrop-filter: blur(12px);
                    border-top: 3px solid var(--accent);
                    transform-origin: top right;
                    animation: dropdownFadeIn 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                    overflow: hidden;
                ">
                    <a href="index.php" class="dropdown-item">🏠 HOME</a>
                    <a href="user.php" class="dropdown-item">🏆 ACHIEVEMENTS</a>
                    <a href="task.php" class="dropdown-item">🎮 TASKS</a>
                    <a href="leaderboard.php" class="dropdown-item">📊 LEADERBOARD</a>
                    <a href="logout.php" class="dropdown-item" style="color: #ff4444;">🚪 LOGOUT</a>
                </div>
            </div>
        </div>
    </div>
    <div class="screen" style="margin-top: 100px;">
        <h1 style="text-align:center;">Achievements</h1>
        <p style="text-align: center; color: var(--secondary); margin-bottom: 2rem;">Complete challenges and earn achievements to showcase your coding skills!</p>
        <div class="container">
            <div style="flex: 1 1 100%;">
                <!-- Single Player - Quiz -->
                <h2 style="color:var(--accent); margin-bottom:1rem; text-align:left;">Single Player - Quiz</h2>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">🎯</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Accuracy Starter</h3>
                    <p>Get 5 consecutive correct answers (Quiz)</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">⏱️</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Fast Learner</h3>
                    <p>Complete a level with time left (Quiz)</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">⚡</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Speed Coder</h3>
                    <p>Finish a level under 20 seconds (Quiz)</p>
                </div>
                <div class="achievement-card intermediate locked">
                    <span class="achievement-icon">🧠</span>
                    <span class="badge intermediate">INTERMEDIATE</span>
                    <h3>Sharp Mind</h3>
                    <p>Get 10 correct answers in a row (Quiz)</p>
                </div>
                <div class="achievement-card intermediate locked">
                    <span class="achievement-icon">📚</span>
                    <span class="badge intermediate">INTERMEDIATE</span>
                    <h3>Code Comprehender</h3>
                    <p>Finish all 6 levels in Easy difficulty (Quiz)</p>
                </div>
                <div class="achievement-card intermediate locked">
                    <span class="achievement-icon">🔍</span>
                    <span class="badge intermediate">INTERMEDIATE</span>
                    <h3>Logic Loader</h3>
                    <p>Finish all 6 levels in Medium difficulty (Quiz)</p>
                </div>
                <div class="achievement-card advanced locked">
                    <span class="achievement-icon">😎</span>
                    <span class="badge advanced">ADVANCED</span>
                    <h3>No Fear!</h3>
                    <p>Finish a Hard level without skipping. (Quiz)</p>
                </div>
                <div class="achievement-card advanced locked">
                    <span class="achievement-icon">🏆</span>
                    <span class="badge advanced">ADVANCED</span>
                    <h3>Accuracy Guru</h3>
                    <p>Perfect score in Hard mode. (Quiz)</p>
                </div>
                <div class="achievement-card advanced locked">
                    <span class="achievement-icon">👑</span>
                    <span class="badge advanced">ADVANCED</span>
                    <h3>Quiz Mastery</h3>
                    <p>Finish all 6 levels in every difficulty (Quiz)</p>
                </div>
                <!-- Single Player - Debugging -->
                <h2 style="color:var(--accent); margin:2rem 0 1rem; text-align:left;">Single Player - Debugging</h2>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">🐞</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Bug Beginner</h3>
                    <p>Fix your first bug.</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">✅</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>No Typo Left Behind</h3>
                    <p>Finish an Easy level with no mistakes.</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">🧹</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Syntax Sweeper</h3>
                    <p>Fix 6 Easy-mode bugs.</p>
                </div>
                <!-- Endless Quiz -->
                <h2 style="color:var(--accent); margin:2rem 0 1rem; text-align:left;">Endless Quiz</h2>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">⏳</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Time Magician</h3>
                    <p>Gain +30 bonus seconds from consecutive correct answers</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">📝</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Question Collector</h3>
                    <p>Answer 50 questions in a single session</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">📖</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Speed Reader</h3>
                    <p>Answer 20 questions under 30 seconds total</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">🏃</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Score Sprinter</h3>
                    <p>Score 200 points in a single session</p>
                </div>
                <div class="achievement-card intermediate locked">
                    <span class="achievement-icon">🔥</span>
                    <span class="badge intermediate">INTERMEDIATE</span>
                    <h3>Endless Streaker</h3>
                    <p>Reach 50 consecutive correct answers in Endless Quiz</p>
                </div>
                <div class="achievement-card advanced locked">
                    <span class="achievement-icon">🎓</span>
                    <span class="badge advanced">ADVANCED</span>
                    <h3>Master of Questions</h3>
                    <p>Answer 100 questions correctly across multiple sessions</p>
                </div>
                <!-- Endless Debugging -->
                <h2 style="color:var(--accent); margin:2rem 0 1rem; text-align:left;">Endless Debugging</h2>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">🐛</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Bug Buster</h3>
                    <p>Fix 15 bugs in one session</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">❤️</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Heart Keeper</h3>
                    <p>Complete 10 bugs without losing any hearts</p>
                </div>
                <div class="achievement-card beginner locked">
                    <span class="achievement-icon">⚡</span>
                    <span class="badge beginner">BEGINNER</span>
                    <h3>Rapid Repair</h3>
                    <p>Fix 5 bugs in under 30 seconds</p>
                </div>
                <div class="achievement-card intermediate locked">
                    <span class="achievement-icon">🙈</span>
                    <span class="badge intermediate">INTERMEDIATE</span>
                    <h3>Hint Dodger</h3>
                    <p>Solve 5 bugs in a row without using any hints</p>
                </div>
                <div class="achievement-card intermediate locked">
                    <span class="achievement-icon">⏱️</span>
                    <span class="badge intermediate">INTERMEDIATE</span>
                    <h3>Time Extender</h3>
                    <p>Add 60 seconds through correct fixes in one session</p>
                </div>
                <div class="achievement-card advanced locked">
                    <span class="achievement-icon">🏆</span>
                    <span class="badge advanced">ADVANCED</span>
                    <h3>Endless Debug Champion</h3>
                    <p>Complete a session fixing at least 20 bugs with 2+ hearts remaining</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dropdown show/hide logic
            document.querySelectorAll('.dropdown').forEach(function(dropdown) {
                var button = dropdown.querySelector('.dropbtn');
                var content = dropdown.querySelector('.dropdown-content');
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var isVisible = content.style.display === 'block';
                    document.querySelectorAll('.dropdown-content').forEach(function(c) { c.style.display = 'none'; });
                    content.style.display = isVisible ? 'none' : 'block';
                });
                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target)) {
                        content.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>