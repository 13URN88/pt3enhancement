<script src="https://challenges.cloudflare.com/turnstile/v0/api.js"
        async defer></script>

<h1>Staff Login</h1>

<?php if (!empty($error)): ?>
    <p role="alert"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>authcontroller/login">
    <label for="staff_num">Username (Staff ID)</label>
    <input id="staff_num" name="staff_num" autocomplete="username" required>

    <label for="password">Password</label>
    <input id="password" name="password" type="password"
           autocomplete="current-password" required>

    <div class="cf-turnstile"
         data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>"
         data-action="login"></div>

    <button type="submit">Log in</button>
</form>