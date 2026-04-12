<?php

function clean($data) {
    return htmlspecialchars(trim($data));
}

function get($key) {
    return isset($_GET[$key]) ? clean($_GET[$key]) : null;
}

function post($key) {
    return isset($_POST[$key]) ? clean($_POST[$key]) : null;
}