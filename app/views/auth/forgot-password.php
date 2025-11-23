<!-- FILE: /app/views/auth/forgot-password.php -->
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="POST" action="/forgot-password" class="auth-form">
    <?php echo CSRF::field(); ?>

    <p class="text-muted">Enter your email address and we'll send you a password reset link.</p>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autofocus>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
    </div>

    <div class="form-footer">
        <a href="/login">Back to login</a>
    </div>
</form>
