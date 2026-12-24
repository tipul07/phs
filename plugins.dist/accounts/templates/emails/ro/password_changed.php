<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Bună, <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Recent, parola contului tău de pe platforma <?php echo $this->email_var('site_name', 'noastră'); ?> a fost modificată.<br/>
<br/>
Iată datele tale de autentificare:<br/>
Utilizator: <?php echo $this->email_var('nick'); ?><br/>
Parolă: <?php echo $this->email_var('obfuscated_pass'); ?><br/>
<small>Din motive de securitate, parola a fost parțial mascată.</small><br/>
<br/>
Ai nevoie de ajutor? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Te rugăm să ne contactezi!</a><br/>
<br/>
Cu bine,<br/>
Echipa <?php echo $this->email_var('site_name', 'noastră'); ?>
