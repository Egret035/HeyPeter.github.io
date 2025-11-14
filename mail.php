<?php
// 如果表单通过 POST 提交
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];    // 获取 name 字段
    $email = $_POST['email'];  // 获取 email 字段
    $message = $_POST['message']; // 获取 message 字段

    // 邮件内容
    $to = "Egret035@gmail.com";
    $subject = "New Message from Website";
    $body = "Name: $name\nEmail: $email\nMessage:\n$message";

    // 发送邮件
    if (mail($to, $subject, $body)) {
        echo "Mail sent successfully!";
    } else {
        echo "Mail failed to send.";
    }
}
?>
