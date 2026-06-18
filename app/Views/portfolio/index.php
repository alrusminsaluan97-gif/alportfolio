<h1>Project Gallery</h1>
<div class="grid">
    <?php foreach ($projects as $project): ?>
        <article class="card">
            <h3><?= e($project['title']) ?></h3>
            <p><?= e($project['description']) ?></p>
            <?php if (!empty($project['image'])): ?>
                <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" class="project-image">
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
