<!-- FILE: /app/views/auth/login.php -->
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="POST" action="/login" class="auth-form">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autofocus>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </div>

    <div class="form-footer">
        <a href="/forgot-password">Forgot password?</a>
    </div>
</form>

<div class="demo-credentials">
    <h4>Demo Credentials:</h4>
    <p><strong>Platform Admin:</strong> admin@splashutm.test / admin123</p>
    <p><strong>Tenant Admin:</strong> demo-admin@example.com / password123</p>
    <p><strong>Marketer:</strong> demo-marketer@example.com / password123</p>
</div>
