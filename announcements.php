<?php
require_once __DIR__.'/../includes/auth.php';

head('Announcements');

$stmt = $pdo->query("
    SELECT 
        a.*,
        u.name AS author
    FROM announcements a
    LEFT JOIN users u ON u.id = a.created_by
    WHERE a.published = 1
    ORDER BY a.created_at DESC
");

$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="kicker">Community bulletin</div>
<h1 class="h2">Announcements</h1>

<div class="row g-3 mt-2">

    <?php if (empty($announcements)): ?>

        <div class="col-12">
            <div class="surface p-4 text-center">
                <h5>No Announcements Yet</h5>
                <p class="muted mb-0">
                    There are currently no published community announcements.
                </p>
            </div>
        </div>

    <?php else: ?>

        <?php foreach ($announcements as $a): ?>

            <div class="col-md-6">
                <article class="surface h-100 p-3">

                    <small class="muted">
                        <?= date('F j, Y', strtotime($a['created_at'])) ?>
                    </small>

                    <h4 class="h5 mt-2">
                        <?= e($a['title']) ?>
                    </h4>

                    <p>
                        <?= nl2br(e($a['body'])) ?>
                    </p>

                    <small class="muted">
                        Posted by <?= e($a['author'] ?? 'Administrator') ?>
                    </small>

                </article>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php foot(); ?>
