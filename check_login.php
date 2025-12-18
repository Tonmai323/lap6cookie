<?php
    
session_start();
if (!isset($_SESSION['username'])) {
   echo"ยินดีต้อนรับ";
} else {
    echo "ยินดีต้อนรับ " . $_SESSION['username'];
}
?>