<!-- FILE: /app/views/layouts/auth.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : ''; ?>SplashUTM</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>SplashUTM</h1>
                <p>URL Shortener & UTM Manager</p>
            </div>
            <?php echo $content; ?>
        </div>
    </div>
</body>
</html>
