<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Ciao <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Abbiamo avuto una richiesta per la verifica di questo indirizzo email (<?php echo $this->email_var('site_name', 'our platform'); ?>).<br/>
<br/>
Per la conferma dell'indirizzo email puoi cliccare qui: <a target="_blank" href="<?php echo $this->email_var('activation_link', '#'); ?>">Conferma indirizzo Email</a><br/>
<br/>
o copia e incolla il seguente link sul tuo browser:<br/>
<?php echo $this->email_var('activation_link', '-'); ?><br/>
<br/>
Hai bisogno di aiuto? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contattaci!</a><br/>
<br/>
Cordiali saluti,<br/>
<?php echo $this->email_var('site_name', 'Our'); ?> team
