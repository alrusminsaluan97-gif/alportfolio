<section class="card">
    <h1>Hero Section</h1>
    <p>Welcome to my portfolio website.</p>
</section>

<section>
    <h2>Featured Projects</h2>
    <div class="grid">
        <?php foreach ($projects as $project): ?>
            <article class="card">
                <h3><?= e($project['title']) ?></h3>
                <p><?= e($project['description']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
