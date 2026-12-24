<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Salut <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Bun venit pe platforma <?php echo $this->email_var('site_name'); ?>!<br/>
Mai ai puțin; confirmă-ți înregistrarea dând clic aici: <a target="_blank" href="<?php echo $this->email_var('activation_link', '#'); ?>">Confirmă înregistrarea</a>
<br/>
sau copiază și lipește linkul de mai jos în browserul tău:<br/>
<hr/>
<?php echo $this->email_var('activation_link', '-'); ?><br/>
<hr/>
<?php
if ($this->email_var('pass_generated')) {
    ?>
<br/>
Deoarece parola ți-a fost generată automat, vei primi un e-mail care o conține, imediat după activare.<br/><?php
}
?>
<br/>
Ai nevoie de ajutor? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contactează-ne!</a><br/>
<br/>
Așteptăm cu nerăbdare să colaborăm!<br/>
<br/>
Toate cele bune,<br/>
Echipa <?php echo $this->email_var('site_name', 'noastră'); ?>

