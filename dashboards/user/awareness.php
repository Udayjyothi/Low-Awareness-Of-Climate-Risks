<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireRole('user');

$tips = getAwarenessTips($pdo);
?>
<?php include '../../includes/navbar.php'; ?>

<h1>Awareness Tips</h1>
<p>Learn how to contribute to climate action</p>

<div class="row">
    <?php foreach($tips as $tip): ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $tip['title']; ?></h5>
                    <p class="card-text"><?php echo $tip['description']; ?></p>
                    <p><strong>Category:</strong> <?php echo $tip['category']; ?></p>
                    <small class="text-muted">Posted: <?php echo date('F j, Y', strtotime($tip['created_at'])); ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../../includes/footer.php'; ?>