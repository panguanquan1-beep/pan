<?php
$bagSearchKeyword = '';
if (isset($_POST['submit1'])) {
    $bagSearchKeyword = isset($_POST['wjtoke']) ? trim($_POST['wjtoke']) : '';
}
?>