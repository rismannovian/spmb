<?php

// ==========================
// AUTH
// ==========================
function isLogin()
{
    return isset($_SESSION['user']);
}

function user()
{
    return $_SESSION['user'] ?? null;
}

function checkRole($role)
{
    if (!isset($_SESSION['user'])) {

        header('Location: index.php?url=auth');

        exit;
    }

    if ($_SESSION['user']['role'] !== $role) {

        header('Location: index.php?url=auth/logout');

        exit;
    }
}

// ==========================
// REDIRECT
// ==========================
function redirect($url)
{
    header("Location: index.php?url=$url");

    exit;
}

// ==========================
// FLASH MESSAGE
// ==========================
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

function flash()
{
    if (isset($_SESSION['flash'])) {

        $flash = $_SESSION['flash'];

        echo '
        <div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show">
            ' . $flash['message'] . '
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
        ';

        unset($_SESSION['flash']);
    }
}

// ==========================
// SIDEBAR ACTIVE
// ==========================
function activeMenu($url)
{
    $current = $_GET['url'] ?? '';

    return strpos($current, $url) !== false
        ? 'active'
        : '';
}

// ==========================
// PAGE TITLE
// ==========================
function pageTitle($title = '')
{
    return !empty($title)
        ? $title . ' - Web SPMB'
        : 'Web SPMB';
}