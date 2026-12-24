<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Salut <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Am primit o solicitare pentru crearea unui cont pe platforma noastră, <?php echo $this->email_var('site_name'); ?>.<br/>
Pentru a finaliza înregistrarea contului, trebuie să setezi o parolă. Te rugăm să dai clic aici: <a target="_blank" href="<?php echo $this->email_var('setup_link', '#'); ?>">Setează o parolă</a>
<br/>
sau copiază și lipește linkul de mai jos în browserul tău:<br/>
<br/>
<?php echo $this->email_var('setup_link', '{LINK_NOT_AVAILABLE}'); ?><br/>
<br/>
Ai nevoie de ajutor? <a href="<?php echo $this->email_var('contact_us_link'); ?>">Contactează-ne!</a><br/>
<br/>
Toate cele bune,<br/>
Echipa <?php echo $this->email_var('site_name', 'noastră'); ?>

