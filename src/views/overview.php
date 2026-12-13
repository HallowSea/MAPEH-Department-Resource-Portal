<?php
$review_scope = ['department' => 'MAPEH Department', 'grade' => 'Grade 7'];

$guidelines = [
    ['title' => 'Curriculum Aligned',   'text' => 'Ensure that learning materials follow the required competencies and grade-level standards.'],
    ['title' => 'Accurate & Relevant',  'text' => 'Check the accuracy, clarity, and relevance of the submitted learning materials.'],
    ['title' => 'Meaningful Feedback',  'text' => 'Provide helpful suggestions to guide teachers in improving their work.'],
];

$stats = [
    ['label' => 'Waiting Review',        'count' => 1],
    ['label' => 'Approved Materials',    'count' => 4],
    ['label' => 'Returned to teachers',  'count' => 2],
    ['label' => 'Contributing Teachers', 'count' => 3],
];
?>

<section class="overview-view">
    <div class="overview-top">
        <div class="overview-intro">
            <h1 class="overview-title">Your guidance makes learning better.</h1>
            <p class="overview-subtitle">Make every learning resource clear, relevant, and ready for learners.</p>

            <div class="scope-card">
                <p class="scope-label">Your review scope</p>
                <h2 class="scope-title">
                    <?= htmlspecialchars($review_scope['department']) ?> &bull; <?= htmlspecialchars($review_scope['grade']) ?>
                </h2>
                <p>Review submissions for your assigned department and grade levels.</p>
            </div>
        </div>

        <aside class="quality-card">
            <p class="quality-label">Quality Review</p>
            <h2 class="quality-title">Making every resource count.</h2>

            <ul class="quality-list">
                <?php foreach ($guidelines as $item): ?>
                    <li>
                        <span class="icon quality-icon"></span>
                        <div>
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <p><?= htmlspecialchars($item['text']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>
    </div>

    <div class="kpi-row">
        <?php foreach ($stats as $stat): ?>
            <article class="kpi-card">
                <h2 class="kpi-label"><?= htmlspecialchars($stat['label']) ?></h2>
                <p class="kpi-count"><?= (int) $stat['count'] ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>