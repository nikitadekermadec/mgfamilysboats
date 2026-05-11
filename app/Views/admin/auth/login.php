<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Connexion admin | <?= e((string) config('app.name')); ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')); ?>">
</head>
<body style="display: grid; place-items: center; min-height: 100vh; background: #f1f5f9;">
    <section style="width: min(420px, 92%); background: #fff; border: 1px solid #e2e8f0; border-radius: 0.6rem; padding: 1.2rem;">
        <h1>Connexion admin</h1>

        <?php $error = flash('error'); ?>
        <?php if ($error): ?><?php $message = $error; $type = 'error'; require VIEW_PATH . '/components/alert.php'; ?><?php endif; ?>

        <form method="post" action="/admin/login" style="display: grid; gap: 0.8rem;">
            <?= csrf_field(); ?>
            <div>
                <label for="email">Email</label><br>
                <input type="email" id="email" name="email" value="<?= e((string) old('email', '')); ?>" required>
            </div>
            <div>
                <label for="password">Mot de passe</label><br>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
    </section>
</body>
</html>
