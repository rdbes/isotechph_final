<?php
require_once __DIR__ . '/partials/session.php';
cms_session_start();
cms_clear_auth_cookie();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
