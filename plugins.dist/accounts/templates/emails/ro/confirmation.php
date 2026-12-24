<?php
/** @var phs\system\core\views\PHS_View_email $this */
?>
Salut <?php echo $this->email_var('nick'); ?>,<br/>
<br/>
Bun venit pe platforma <?php echo $this->email_var('site_name'); ?>!<br/>
Parola contului tău a fost generată automat. Pentru a putea accesa contul, îți punem la dispoziție parola mai jos.<br/>
Din motive de securitate, te rugăm să îți schimbi parola cât mai curând posibil.<br/>
<br/>
<hr/>
Iată datele tale de autentificare:<br/>
Utilizator: <?php echo $this->email_var('nick'); ?><br/>
Parolă: <?php echo $this->email_var('clean_pass'); ?><br/>
<hr/><br/>
<br/>
Mergi la pagina de autentificare: <a href="<?php echo $this->email_var('login_link', '#'); ?>">Pagina de autentificare</a><br/>
Ai nevoie de ajutor? <a href="<?php echo $this->email_var('contact_us_link', '#'); ?>">Contactează-ne!</a><br/>
<br/>
Așteptăm cu nerăbdare să colaborăm!<br/>
<br/>
Toate cele bune,<br/>
Echipa <?php echo $this->email_var('site_name', 'noastră'); ?>

