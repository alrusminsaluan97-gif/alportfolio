<section class="card">
    <h1>Admin Dashboard</h1>
    <p>Manage projects, comments, and feedback from this area.</p>
    <form method="post" action="/admin/logout">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <button type="submit">Logout</button>
    </form>
</section>
