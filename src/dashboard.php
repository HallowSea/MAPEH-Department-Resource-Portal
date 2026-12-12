<?php
$page_title = "Teacher Dashboard";
$user_type = "TEACHER"; // Either TEACHER or MASTER TEACHER

require __DIR__ . "/templates.php";

$navigation = [
    "MASTER TEACHER" => [
        'overview'  => 'Overview',
        'queue'     => 'Review Queue',
        'library'   => 'Approved Library',
        'history'   => 'Review History',
    ],
    "TEACHER" => [
        'overview'   => 'Overview',
        'materials'  => 'My Materials',
        'create'     => 'Create Material',
        'codes'      => 'Access Codes',
        'library'    => 'Approved Library',
    ],
];

$workspace_labels = [
    "MASTER TEACHER" => "Master Teachers Workspace",
    "TEACHER"        => "Teachers Workspace",
];

$default_views = [
    "MASTER TEACHER" => 'overview',
    "TEACHER"        => 'overview',
];

$menu = $navigation[$user_type] ?? [];
$current_view = $_GET['view'] ?? ($default_views[$user_type] ?? 'overview');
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
                <span class="icon"></span>
            </button>

            <button type="button" class="notif-btn" aria-label="Notifications">
                <span class="icon"></span>
                <span class="notif-dot"></span>
            </button>
        </div>
    </header>
    <aside class="sidebar">
        <div class="sidebar-top">
            <p class="sidebar-label"><?= htmlspecialchars($workspace_labels[$page_type] ?? '') ?></p>

            <nav class="sidebar-nav" aria-label="Dashboard navigation">
                <?php foreach ($menu as $key => $label): ?>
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

        if ($page_type === "TEACHER") {
                if ($current_view && is_file($current_view)) {
                    require $current_view;
                } else {
                    echo '<p>This page is not available yet.</p>';
                }
        } else if ($page_type === "MASTER TEACHER") {

        }
        ?>
        <?php pageFooter() ?> <!-- the page's footer-don't change anything anymore here !-->
    </main>
</body>
</html>