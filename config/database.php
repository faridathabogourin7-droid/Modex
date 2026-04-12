<?php
$mysqli = new mysqli("localhost", "root", "", "modex");

if ($mysqli->connect_error) {
    die("Erreur connexion : " . $mysqli->connect_error);
}