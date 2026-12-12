```php
<?php
declare(strict_types=1);

// =====================================
// HTML SECURITY
// =====================================

function e(?string $value): string {
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// =====================================
// REDIRECT FUNCTION
// =====================================

function redirect(string $path): never {

    if (headers_sent($file, $line)) {
        error_log(
            "Redirect failed. Output started in $file on line $line"
        );

        exit('Page output started before redirect. Please check PHP files.');
    }

    header('Location: ' . $path);
    exit;
}

// =====================================
// LOGIN CHECK
// =====================================

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

// =====================================
// REQUIRE LOGIN
// =====================================

function require_login(): void {

    if (!is_logged_in()) {

        set_flash('Please log in first.', 'error');

        redirect('login.php');
    }
}

// =====================================
// ADMIN CHECK
// =====================================

function is_admin(): bool {

    return is_logged_in()
        && ($_SESSION['role'] ?? '') === 'admin';
}

// =====================================
// REQUIRE ADMIN
// =====================================

function require_admin(): void {

    require_login();

    if (!is_admin()) {

        http_response_code(403);

        exit('Access denied. Admin permission required.');
    }
}

// =====================================
// FLASH MESSAGE
// =====================================

function set_flash(
    string $message,
    string $type = 'success'
): void {

    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

// =====================================
// GET FLASH MESSAGE
// =====================================

function get_flash(): ?array {

    $flash = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $flash;
}

// =====================================
// CSRF TOKEN
// =====================================

function csrf_token(): string {

    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

// =====================================
// VERIFY CSRF
// =====================================

function verify_csrf(): void {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(
            $_SESSION['csrf_token'] ?? '',
            $token
        )
    ) {

        http_response_code(419);

        exit(
            'Invalid form token. Go back, refresh the page and try again.'
        );
    }
}

// =====================================
// CURRENT USER ID
// =====================================

function current_user_id(): int {

    return (int)($_SESSION['user_id'] ?? 0);
}
```
