<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Hi <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
We received a request to setup an account on our platform <?php echo $this->email_var('site_name'); ?>.<br/>
In order to complete account registration, you must setup a password. Please click here: <a target="_blank" href="<?php echo $this->email_var('setup_link', '#'); ?>">Setup a password</a>
<br/>
or copy and paste the link below in your browser:<br/>
<br/>
<?php echo $this->email_var('setup_link', '{LINK_NOT_AVAILABLE}'); ?><br/>
<br/>
Need help? <a href="<?php echo $this->email_var('contact_us_link'); ?>">Please contact us!</a><br/>
<br/>
Best wishes,<br/>
<?php echo $this->email_var('site_name', 'Our'); ?> team
