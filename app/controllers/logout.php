<?php
require_once __DIR__ . '/../../config/session.php';

session_unset();
session_destroy();

header("Location: index.php?page=auth&action=login");
exit;
// NORA