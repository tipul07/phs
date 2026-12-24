<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Bună, <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Am primit o solicitare de resetare a parolei contului tău.<br/>
Pentru a-ți schimba parola, te rugăm să dai clic aici: <a target="_blank" href="<?php echo $this->email_var('forgot_link', '#'); ?>">Resetează parola</a>
<br/>
sau copiază și lipește linkul de mai jos în browserul tău:<br/>
<br/>
<?php echo $this->email_var('forgot_link', '-'); ?><br/>
<br/>
Ți-ai amintit parola? <a href="<?php echo $this->email_var('login_link', '#'); ?>">Conectează-te la contul tău</a><br/>
Ai nevoie de ajutor? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contactează-ne!</a><br/>
<br/>
Cu bine,<br/>
Echipa <?php echo $this->email_var('site_name', 'noastră'); ?>
