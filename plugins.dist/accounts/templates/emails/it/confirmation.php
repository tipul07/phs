<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Ciao <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Benvenuto sulla piattaforma di <?php echo $this->email_var('site_name'); ?>!<br/>
La password dell'account è stata generata automaticamente.<br/>
Al fine di poter accedere al tuo conto ti forniamo la password dell'account qui di seguito.<br/>
Per motivi di sicurezza ti preghiamo di cambiare la password il prima possibile.<br/>
<br/>
<hr/>
Ecco i tuoi dati d'accesso:<br/>
Login: <?php echo $this->email_var('nick'); ?><br/>
Password: <?php echo $this->email_var('clean_pass'); ?><br/>
<hr/><br/>
<br/>
Vai alla pagina login: <a href="<?php echo $this->email_var('login_link', '#'); ?>">Pagina di Login</a><br/>
Hai bisogno di aiuto? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contattaci!</a><br/>
<br/>
Non vediamo l'ora di lavorare con te!<br/>
<br/>
Cordiali saluti,<br/>
<?php echo $this->email_var('site_name', 'Our'); ?> team
