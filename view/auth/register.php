<?php
$pageTitle = 'Register';
$hideSearch = true;
$authPage = 'register';
$section = null;

$errors = $errors ?? [];

require BASE_PATH . '/view/layout/header.php';
?>

<div class="section page auth-page">
    <div class="wrapper">
        <div class="auth-card">

            <h1 class="auth-title">Create your account</h1>

            <p class="auth-subtitle">
                Join the library to save and organize your collection.
            </p>

            <form class="auth-form"
                method="POST"
                action="<?= BASE_URL ?>/Public/index.php?page=register-submit">

                <div class="form-group">

                    <label>Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Your name"
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                    >

                    <?php if (!empty($errors['name'])): ?>
                        <small style="color:red">
                            <?= htmlspecialchars($errors['name']) ?>
                        </small>
                    <?php endif; ?>

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    >

                    <?php if (!empty($errors['email'])): ?>
                        <small style="color:red">
                            <?= htmlspecialchars($errors['email']) ?>
                        </small>
                    <?php endif; ?>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Choose a strong password"
                    >

                    <?php if (!empty($errors['password'])): ?>
                        <small style="color:red">
                            <?= htmlspecialchars($errors['password']) ?>
                        </small>
                    <?php endif; ?>

                </div>

                <button type="submit" class="btn btn-auth-submit">
                    Create account
                </button>

            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="<?= BASE_URL ?>/Public/index.php?page=login">
                    Sign in
                </a>
            </p>

        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>