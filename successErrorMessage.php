<?php
$flashMessage = $_SESSION['flash_message'] ?? null;

unset($_SESSION['flash_message']);
$Success = ($flashMessage === 'success') ? '':'hidden';
$Error = ($flashMessage === 'error') ? '':'hidden';