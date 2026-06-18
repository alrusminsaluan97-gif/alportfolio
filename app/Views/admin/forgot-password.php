<section class="card admin-box">
    <h1>Forgot Password</h1>
    <p>Submit your email to receive a reset link.</p>
    <form method="post" action="#">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email</label>
        <input type="email" name="email" required>
        <button type="submit">Send Reset Link</button>
    </form>
</section>
