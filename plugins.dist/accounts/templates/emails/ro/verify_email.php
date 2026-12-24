<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Bună, <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Recent, a fost făcută o solicitare pe <?php echo $this->email_var('site_name', 'platforma noastră'); ?> pentru verificarea acestei adrese de e-mail.<br/>
<br/>
Pentru a confirma această adresă de e-mail, poți da clic aici: <a target="_blank" href="<?php echo $this->email_var('activation_link', '#'); ?>">Confirmă adresa de e-mail</a><br/>
<br/>
sau poți copia și lipi linkul de mai jos în browserul tău:<br/>
<?php echo $this->email_var('activation_link', '-'); ?><br/>
<br/>
Ai nevoie de ajutor? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Te rugăm să ne contactezi!</a><br/>
<br/>
Toate cele bune,<br/>
Echipa <?php echo $this->email_var('site_name', 'noastră'); ?>

