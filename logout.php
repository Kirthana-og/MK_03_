<?php
require_once __DIR__ . '/session_guard.php';

destroy_user_session();
header('Location: login.php');
exit;