<?php
/** @var phs\system\core\views\PHS_View_email $this */
$email_content = $this->view_var('email_content') ?: '';
$email_subject = $this->_email_subject() ?: '';
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0" name="viewport">
    <meta content="telephone=no" name="format-detection">
    <title><?php echo $email_subject; ?></title>
</head>
<body style="margin:0; padding: 10px;">
<h2><?php echo $email_subject; ?></h2>
<div style="clear: both;"></div>
<?php echo $email_content; ?>
</body>
</html>
