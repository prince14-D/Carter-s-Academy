<?php require_once __DIR__ . '/includes/header.php'; ?>

    <section class="container page">
        <h1>Contact Us</h1>

        <?php
        $sent = false;
        $errors = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $name = trim($_POST['name'] ?? '');
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $message = trim($_POST['message'] ?? '');
            if(!$name) $errors[] = 'Please enter your name.';
            if(!$email) $errors[] = 'Please enter a valid email address.';
            if(!$message) $errors[] = 'Please enter a message.';
            if(empty($errors)){
                $to = 'info@example.com'; // replace with real recipient
                $subject = 'Website contact: ' . $name;
                $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
                $headers = "From: $name <$email>" . "\r\n";
                // Attempt to send mail; if not available, write to a log file
                if(function_exists('mail') && @mail($to,$subject,$body,$headers)){
                    $sent = true;
                } else {
                    $log = __DIR__ . '/contact_log.txt';
                    file_put_contents($log, "-----\n".date('c')."\n".$body."\n", FILE_APPEND);
                    $sent = true;
                }
            }
        }
        ?>

        <?php if($sent): ?>
            <div class="notice success">Thank you — your message has been received. We'll be in touch soon.</div>
        <?php else: ?>
            <?php if($errors): ?>
                <div class="notice error"><?php echo implode('<br>', array_map('htmlspecialchars',$errors)); ?></div>
            <?php endif; ?>

            <form method="post" class="contact-form">
                <label>Name <input type="text" name="name" required></label>
                <label>Email <input type="email" name="email" required></label>
                <label>Message <textarea name="message" rows="6" required></textarea></label>
                <button class="btn btn-care" type="submit">Send Message</button>
            </form>
        <?php endif; ?>

        <h3>Visit</h3>
        <p>Address: CARE Academy, Monrovia, Liberia (example). Phone: +231-000-0000</p>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
