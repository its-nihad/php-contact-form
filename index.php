<?php
session_start();

// One CSRF token per session, checked in process.php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Read and clear the result of the last submission
$flash  = $_SESSION['flash']  ?? null;
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old']    ?? [];
unset($_SESSION['flash'], $_SESSION['errors'], $_SESSION['old']);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function old(array $old, string $key): string
{
    return e($old[$key] ?? '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="contact">
        <section class="contact-info">
            <h1>Send us a message</h1>
            <p>Tell us what you need and we'll reply by email, usually within one business day.</p>

            <dl>
                <dt>Email</dt>
                <dd>hello@example.com</dd>
                <dt>Hours</dt>
                <dd>Monday to Friday, 9:00 to 17:00</dd>
            </dl>
        </section>

        <section class="contact-form">
            <?php if ($flash): ?>
                <div class="notice notice-<?= e($flash['type']) ?>" role="status">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="process.php" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <!-- Honeypot: real visitors never see or fill this -->
                <div class="hp" aria-hidden="true">
                    <label for="website">Leave this empty</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?= old($old, 'name') ?>"
                           autocomplete="name" required maxlength="100"
                           <?php if (isset($errors['name'])): ?>aria-invalid="true" aria-describedby="name-error"<?php endif; ?>>
                    <?php if (isset($errors['name'])): ?>
                        <p class="error" id="name-error"><?= e($errors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= old($old, 'email') ?>"
                           autocomplete="email" required maxlength="254"
                           <?php if (isset($errors['email'])): ?>aria-invalid="true" aria-describedby="email-error"<?php endif; ?>>
                    <?php if (isset($errors['email'])): ?>
                        <p class="error" id="email-error"><?= e($errors['email']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="subject">Subject <span class="optional">(optional)</span></label>
                    <input type="text" id="subject" name="subject" value="<?= old($old, 'subject') ?>"
                           maxlength="150"
                           <?php if (isset($errors['subject'])): ?>aria-invalid="true" aria-describedby="subject-error"<?php endif; ?>>
                    <?php if (isset($errors['subject'])): ?>
                        <p class="error" id="subject-error"><?= e($errors['subject']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="6" required maxlength="5000"
                              <?php if (isset($errors['message'])): ?>aria-invalid="true" aria-describedby="message-error"<?php endif; ?>><?= old($old, 'message') ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <p class="error" id="message-error"><?= e($errors['message']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit">Send message</button>
            </form>
        </section>
    </main>
</body>
</html>