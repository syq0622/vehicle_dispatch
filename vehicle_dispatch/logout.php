<?php
/**
 * XX支队网上派车管理系统 - 用户注销
 */

session_start();

// 销毁所有会话数据
$_SESSION = array();

// 销毁会话
session_destroy();

// 重定向到首页
header("Location: index.php");
exit;
?>