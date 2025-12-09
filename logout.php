<?php
// logout.php
require_once 'config_client.php';

session_unset();
session_destroy();

header("Location: login.php");
exit;
