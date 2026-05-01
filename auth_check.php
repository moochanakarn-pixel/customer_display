<?php
// customer_display — public display screen, ไม่ต้องการ login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['kds_staff_id']   = $_SESSION['kds_staff_id']   ?? 0;
$_SESSION['kds_staff_name'] = $_SESSION['kds_staff_name'] ?? 'Display';
$_SESSION['kds_staff_code'] = $_SESSION['kds_staff_code'] ?? '';
