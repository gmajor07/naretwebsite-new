<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';

trackVisitor();

function nw_asset(string $path): string
{
    if ($path === '') {
        return '';
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    return '../' . ltrim($path, '/');
}

function nw_excerpt(string $text, int $length = 150): string
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($text)));

    if (strlen($text) <= $length) {
        return $text;
    }

    return rtrim(substr($text, 0, $length - 3)) . '...';
}

function nw_is_active(string $page, string $activePage): string
{
    return $page === $activePage ? 'active' : '';
}

function nw_contact_details(): array
{
    return [
        'phone_primary' => '+255 753 995 084',
        'phone_secondary' => '+255 754 689 775',
        'email' => 'naretfumigation@gmail.com',
        'address' => 'Dar es Salaam, Tanzania P.o.Box 6230, Kurasini shimo la udongo road opposite of Gates5 stand',
        'hours' => 'Sun - Fri (8AM - 5PM)',
    ];
}

function nw_handle_public_forms(mysqli $conn): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (isset($_POST['subscribe_newsletter'])) {
        $email = trim($_POST['newsletter_email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['form_message'] = 'Please enter a valid email address.';
            return;
        }

        $check = $conn->prepare('SELECT id FROM newsletter WHERE email = ?');
        $check->bind_param('s', $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $_SESSION['form_message'] = 'This email is already subscribed.';
            return;
        }

        $stmt = $conn->prepare('INSERT INTO newsletter (email) VALUES (?)');
        $stmt->bind_param('s', $email);

        if ($stmt->execute()) {
            $_SESSION['form_success'] = 'Newsletter subscription saved successfully.';
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit();
        }

        $_SESSION['form_message'] = 'Error subscribing.';
        return;
    }

    if (isset($_POST['register_customer'])) {
        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['customer_phone'] ?? '');

        if ($name === '' || $phone === '') {
            $_SESSION['form_message'] = 'Please fill in all fields.';
            return;
        }

        $check = $conn->prepare('SELECT id FROM customers WHERE phone = ?');
        $check->bind_param('s', $phone);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $_SESSION['form_message'] = 'This phone number is already registered.';
            return;
        }

        $stmt = $conn->prepare('INSERT INTO customers (name, phone) VALUES (?, ?)');
        $stmt->bind_param('ss', $name, $phone);

        if ($stmt->execute()) {
            $_SESSION['form_success'] = 'Customer registration saved successfully.';
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit();
        }

        $_SESSION['form_message'] = 'Error registering customer.';
    }
}

nw_handle_public_forms($conn);
