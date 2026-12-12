<?php
$kpis = [
    ['label' => 'Approved materials', 'count' => 6, 'note' => 'Ready to share with learners'],
    ['label' => 'Pending review',     'count' => 1, 'note' => 'With your master teacher'],
    ['label' => 'Drafts',             'count' => 1, 'note' => 'Continue where you left off'],
    ['label' => 'Needs revision',     'count' => 1, 'note' => 'Review feedback and resubmit'],
];

$recent_materials = [
    ['id' => 1, 'title' => 'Food Safety and Kitchen Hygiene', 'meta' => 'PDF · Home Economics · v1',     'grade' => 'Grade 7', 'status' => 'Approved',       'updated' => '2026-12-10'],
    ['id' => 2, 'title' => 'Basic Sewing Techniques',         'meta' => 'Video · Home Economics · v2',   'grade' => 'Grade 8', 'status' => 'Pending review', 'updated' => '2026-12-09'],
    ['id' => 3, 'title' => 'Plant Propagation Guide',         'meta' => 'Presentation · Agri-Fishery · v1', 'grade' => 'Grade 7', 'status' => 'Draft',          'updated' => '2026-12-08'],
];

$status_classes = [
    'Draft'          => 'badge-draft',
    'Pending review' => 'badge-pending',
    'Approved'       => 'badge-approved',
];
?>

<section class="overview-view">
    <div class="kpi-row">
        <?php foreach ($kpis as $kpi): ?>
            <article class="kpi-card">
                <h2 class="kpi-label"><?= htmlspecialchars($kpi['label']) ?></h2>
                <p class="kpi-count"><?= (int) $kpi['count'] ?></p>
                <p class="kpi-note"><?= htmlspecialchars($kpi['note']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <section class="table-card">
        <header class="table-card-header">
            <div>
                <h2 class="table-card-title">Your recent materials</h2>
                <p class="table-card-subtitle">Track your latest uploads and submissions.</p>
            </div>
            <a href="?view=materials" class="view-all-link">View all materials</a>
        </header>

        <table class="materials-table">
            <thead>
                <tr>
                    <th scope="col">Learning material</th>
                    <th scope="col">Grade</th>
                    <th scope="col">Status</th>
                    <th scope="col">Updated</th>
                    <th scope="col"><span class="visually-hidden">Action</span></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_materials)): ?>
                    <tr>
                        <td colspan="5" class="table-empty">No materials yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recent_materials as $material): ?>
                        <tr>
                            <td>
                                <span class="material-title"><?= htmlspecialchars($material['title']) ?></span>
                                <span class="material-meta"><?= htmlspecialchars($material['meta']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($material['grade']) ?></td>
                            <td>
                                <span class="badge <?= $status_classes[$material['status']] ?? 'badge-draft' ?>">
                                    <?= htmlspecialchars($material['status']) ?>
                                </span>
                            </td>
                            <td><?= date('M j, Y', strtotime($material['updated'])) ?></td>
                            <td><a href="material.php?id=<?= (int) $material['id'] ?>" class="row-link">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</section>