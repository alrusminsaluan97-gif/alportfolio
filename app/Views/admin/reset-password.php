<section class="card admin-box">
    <h1>Reset Password</h1>
    <form method="post" action="#">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>New Password</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
        <button type="submit">Reset Password</button>
    </form>
</section>
