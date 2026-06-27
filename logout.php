<?php
require_once 'config/session.php';
logout();
header('Location: index.php');
exit;
