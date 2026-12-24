<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Ciao <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Abbiamo ricevuto una richiesta di ripristinare la password del tuo account.<br/>
Per cambiare la tua password, per piacere, clicca qui: <a target="_blank" href="<?php echo $this->email_var('forgot_link', '#'); ?>">Cambiare la password</a>
<br/>
o copia e incolla il seguente link sul tuo browser:<br/>
<br/>
<?php echo $this->email_var('forgot_link', '-'); ?><br/>
<br/>
Ti ricordi la tua password? <a href="<?php echo $this->email_var('login_link', '#'); ?>">Fai il login dal tuo account</a><br/>
Hai bisogno di aiuto? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contattaci!</a><br/>
<br/>
Cordiali saluti,<br/>
<?php echo $this->email_var('site_name', 'Our'); ?> team
