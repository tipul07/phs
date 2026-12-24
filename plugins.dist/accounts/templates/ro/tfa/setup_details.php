<?php
/** @var phs\system\core\views\PHS_View $this */
if (!($qr_code_url = $this->view_var('qr_code_url'))) {
    return $this->_pt('Error loading required resources.');
}
?>
<div class="form-group row">
    <div class="col-sm-12">
        <p>Pentru a consolida securitatea contului, se recomandă configurarea autentificării în doi pași.</p>
        <p><a href="https://ro.wikipedia.org/wiki/Autentificare_multifactor" target="_blank">Ce înseamnă autentificarea în doi pași (TFA)?</a></p>
    </div>
</div>

<div class="form-group row">
    <div class="col-sm-12">
        <h4>Pasul 1</h4>
        <p>Instalează aplicația Google Authenticator pe dispozitivul tău:
            <a href="https://support.google.com/accounts/answer/1066447?hl=ro"
               target="_blank">https://support.google.com/accounts/answer/1066447?hl=ro</a>
        </p>

        <h4>Pasul 2</h4>
        <p>Adaugă un cont nou în aplicația Google Authenticator scanând codul QR de mai jos pentru a-ți configura contul.</p>
        <p class="text-center"><img src="<?php echo $qr_code_url; ?>" alt="Cod QR" /></p>

        <h4>Pasul 3</h4>
        <p>După ce contul a fost adăugat în Google Authenticator, introdu codul afișat pentru acest cont în câmpul de mai jos.</p>
    </div>
</div>
