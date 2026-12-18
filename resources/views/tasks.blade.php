<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyDay | Günlük Planlayıcım</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="app-layout">

    <aside class="sidebar">
        <div class="brand">
            <span class="brand-icon">✳</span>
            <span>myday</span>
        </div>

        <div class="menu-label">WORKSPACE</div>

        <nav class="navigation">
            <a href="#" class="nav-item active">
                <span>◷</span> Bugün
            </a>
            <a href="#" class="nav-item">
                <span>▤</span> Tüm görevler
            </a>
            <a href="#" class="nav-item">
                <span>◎</span> Hedeflerim
            </a>
            <a href="#" class="nav-item">
                <span>▦</span> Projelerim
            </a>
            <a href="#" class="nav-item">
                <span>▣</span> Takvim
            </a>
            <a href="#" class="nav-item">
                <span>⌁</span> İstatistikler
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="quote-card">
                <span>✿</span>
                <p>Small steps every day lead to big changes.</p>
            </div>

            <div class="profile">
                <div class="avatar">M</div>
                <div>
                    <strong>My Workspace</strong>
                    <small>Personal account</small>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div class="breadcrumb">Workspace <span>/</span> Today</div>

            <div class="topbar-right">
                <span class="date-label">MY PERSONAL SPACE</span>
                <div class="avatar small">M</div>
            </div>
        </header>

        <section class="welcome">
            <div>
                <p class="eyebrow">YOUR DAY, YOUR PACE</p>
                <h1>Good morning, <em>beautiful.</em></h1>
                <p class="welcome-description">
                    A fresh start, a clear mind and little steps towards your goals.
                </p>
            </div>

            <div class="welcome-decoration">✳</div>
        </section>

        <section class="overview-grid">

            <div class="capacity-card">
                <div class="card-heading">
                    <div>
                        <span class="section-kicker">DAILY OVERVIEW</span>
                        <h2>Your daily capacity</h2>
                    </div>

                    <span class="round-icon">◷</span>
                </div>

                <div class="capacity-number">
                    <strong>3.0</strong>
                    <span> / 5 hours planned</span>
                </div>

                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>

                <div class="capacity-footer">
                    <span>60% of your daily capacity</span>
                    <span>2 hours left</span>
                </div>
            </div>

            <div class="progress-card">
                <span class="section-kicker">YOUR PROGRESS</span>
                <h2>You're doing great.</h2>

                <div class="progress-circle">
                    <div>
                        <strong>40%</strong>
                        <small>completed</small>
                    </div>
                </div>

                <p>2 of 5 tasks completed today</p>
            </div>

        </section>

        <section class="content-grid">

            <div class="tasks-panel">

                <div class="panel-heading">
                    <div>
                        <span class="section-kicker">YOUR FOCUS</span>
                        <h2>Today's priorities</h2>
                    </div>

                    <span class="task-count">{{ $tasks->count() }} TASKS</span>
                </div>

                @forelse ($tasks as $task)

                    <div class="task-row">

                        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="task-check {{ $task->is_completed ? 'completed' : '' }}">
                                {{ $task->is_completed ? '✓' : '' }}
                            </button>
                        </form>

                        <div class="task-details">
                            <strong class="{{ $task->is_completed ? 'completed-text' : '' }}">
                                {{ $task->title }}
                            </strong>

                            <small>
                                {{ ucfirst($task->priority) }}

                                @if ($task->estimated_minutes)
                                    · {{ $task->estimated_minutes }} min
                                @endif
                            </small>
                        </div>

                        <span class="priority {{ $task->priority }}">
                            {{ ucfirst($task->priority) }}
                        </span>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-button">×</button>
                        </form>

                    </div>

                @empty

                    <p class="empty-message">
                        Henüz görevin yok. İlk görevini ekleyebilirsin. 🌷
                    </p>

                @endforelse

                <form action="{{ route('tasks.store') }}" method="POST" class="task-form">
                    @csrf

                    <input
                        type="text"
                        name="title"
                        placeholder="Görev adı..."
                        required
                    >

                    <select name="priority">
                        <option value="high">Yüksek öncelik</option>
                        <option value="medium" selected>Orta öncelik</option>
                        <option value="low">Düşük öncelik</option>
                    </select>

                    <input
                        type="number"
                        name="estimated_minutes"
                        placeholder="Dakika"
                        min="1"
                    >

                    <button type="submit" class="add-task">
                        ＋ Add a new task
                    </button>
                </form>

            </div>

            <div class="side-panels">

                <div class="mini-panel">

                    <div class="mini-heading">
                        <span class="section-kicker">COMING UP</span>
                        <span>↗</span>
                    </div>

                    <h3>Upcoming tasks</h3>

                    <div class="upcoming-item">
                        <span class="upcoming-dot pink"></span>

                        <div>
                            <strong>Read a book</strong>
                            <small>Tomorrow · 30 min</small>
                        </div>
                    </div>

                    <div class="upcoming-item">
                        <span class="upcoming-dot gold"></span>

                        <div>
                            <strong>Work on my project</strong>
                            <small>Friday · 60 min</small>
                        </div>
                    </div>

                </div>

                <div class="mini-panel goal-panel">

                    <span class="section-kicker">MONTHLY GOAL</span>

                    <h3>Keep growing 🌱</h3>

                    <p>
                        Complete your learning goals this month.
                    </p>

                    <div class="goal-progress">
                        <div></div>
                    </div>

                    <small>3 of 8 milestones completed</small>

                </div>

            </div>

        </section>

        <footer class="footer">
            Made with care, one day at a time. <span>♡</span>
        </footer>

    </main>

</div>

</body>
</html>



