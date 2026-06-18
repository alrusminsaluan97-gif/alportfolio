<section class="card">
    <h1>Contact</h1>
    <p>Email: your@email.com</p>
    <p>Mobile: +000 0000 0000</p>
</section>

<section class="card">
    <h2>Feedback Form</h2>
    <form method="post" action="#">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Message</label>
        <textarea name="message" rows="4" required></textarea>
        <button type="submit">Send</button>
    </form>
</section>
