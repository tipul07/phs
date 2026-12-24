<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Ciao <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Recentemente la password del tuo account sulla piattaforma di <?php echo $this->email_var('site_name', 'our'); ?> è stata cambiata.<br/>
<br/>
Qui trovi i dettagli del tuo login:<br/>
Login: <?php echo $this->email_var('nick'); ?><br/>
Password: <?php echo $this->email_var('obfuscated_pass'); ?><br/>
<small>Per ragioni di sicurezza abbiamo nascosto la tua password.</small><br/>
<br/>
Hai bisogno di aiuto? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contattaci!</a><br/>
<br/>
Cordiali saluti,<br/>
<?php echo $this->email_var('site_name', 'Our'); ?> team
