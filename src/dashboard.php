<?php
$page_title = "Teacher Dashboard";
$user_type = "TEACHER"; // Either TEACHER or MASTER TEACHER

require __DIR__ . "/templates.php";

$navigation = [
    "MASTER TEACHER" => [
        'overview' => ['Overview', 'views/overview.php'],
        'queue'    => ['Review Queue', 'views/master/review_queue.php'],
        'library'  => ['Approved Library', 'views/approved_library.php'],
        'history'  => ['Review History', 'views/master/review_history.php'],
    ],
    "TEACHER" => [
        'overview'  => ['Overview', 'views/overview.php'],
        'materials' => ['My Materials', 'views/teacher/my_materials.php'],
        'create'    => ['Create Material', 'views/teacher/create_material.php'],
        'codes'     => ['Access Codes', 'views/teacher/access_codes.php'],
        'library'   => ['Approved Library', 'views/approved_library.php'],
    ],
];

$workspace_labels = [
    "MASTER TEACHER" => "Master Teachers Workspace",
    "TEACHER"        => "Teachers Workspace",
];

$menu = $navigation[$user_type] ?? [];
$current_view = $_GET['view'] ?? 'overview';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/page.css">
</head>
<body class="dashboard-page">
    <header class="dashboard-header">
        <div class="header-left">
            <a href="dashboard.php" class="brand">
                <span class="icon-25 brand-icon"></span>
                <span class="brand-name">LagroSource</span>
                <span class="brand-tagline">Learning Resource Portal</span>
            </a>
            <p class="header-dept">MAPEH DEPARTMENT</p>
        </div>

        <div class="header-right">
            <button type="button" class="user-chip" aria-haspopup="menu" aria-expanded="false">
                <span class="avatar">MS</span>
                <span class="user-info">
                    <span class="user-name">Maria Santos</span>
                    <span class="user-role">Master Teacher &bull; Grade 7</span>
                </span>
                <span class="dropdown-icon"></span>
            </button>

            <button type="button" class="notif-btn" aria-label="Notifications">
                <span class="notification-icon"></span>
                <span class="notif-dot"></span>
            </button>
        </div>
    </header>
    <aside class="sidebar">
        <div class="sidebar-top">
            <p class="sidebar-label"><?= htmlspecialchars($workspace_labels[$user_type] ?? '') ?></p>

            <nav class="sidebar-nav" aria-label="Dashboard navigation">
                <?php foreach ($menu as $key => [$label, $filePath]): ?>
                    <a href="?view=<?= urlencode($key) ?>"
                    class="sidebar-link<?= $current_view === $key ? ' active' : '' ?>"
                    <?= $current_view === $key ? 'aria-current="page"' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="sidebar-bottom">
            <a href="user-guide.php" class="sidebar-link plain">User Guide</a>
            <form action="logout.php" method="post">
                <button type="submit" class="sidebar-link plain">Sign Out</button>
            </form>
        </div>
    </aside>
    <main>
        <?php
            if ($current_view && is_file($menu[$current_view][1])) {
                require $menu[$current_view][1]; 
                // from menu check what the user type is, from that what navigation was clicked,
                // (for example overview) then select the file path by selecting the 2nd in the table (1)
            } else {
                ?>
                <section class="page-unavailable">
                    <p>This page is not available yet.</p>
                </section>
                <?php
            }
        ?>
        <?php pageFooter() ?>
    </main>
</body>
</html>