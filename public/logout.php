<?php
require_once dirname(__DIR__) . '/config/config.php';
logout_all();
redirect(APP_URL . '/public/index.php');
