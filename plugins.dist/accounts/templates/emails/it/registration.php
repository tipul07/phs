<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Ciao <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Benvenuti sulla piattaforma di <?php echo $this->email_var('site_name'); ?>!<br/>
Sei quasi pronto, conferma la tua registrazione cliccando qui: <a target="_blank" href="<?php echo $this->email_var('activation_link', '#'); ?>">Conferma la tua registrazione</a>
<br/>
o copia e incolla il seguente link sul tuo browser:<br/>
<hr/>
<?php echo $this->email_var('activation_link', '-'); ?><br/>
<hr/>
<?php
    if ($this->email_var('pass_generated')) {
        ?>
        <br/>
        A breve ti verrà inviata una e-mail con la Password di attivazione per accedere al tuo conto.<br/><?php
    }
?>
Ricordati di attivare l’account!<br/>
<br/>
Hai bisogno di aiuto? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contattaci!</a><br/>
<br/>
Non vediamo l'ora di lavorare con te!<br/>
<br/>
Cordiali saluti,<br/>
<?php echo $this->email_var('site_name', 'Our'); ?> team
