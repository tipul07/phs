<?php
/** @var phs\system\core\views\PHS_View $this */
if (!($qr_code_url = $this->view_var('qr_code_url'))) {
    return $this->_pt('Error loading required resources.');
}
?>
<div class="form-group row">
    <div class="col-sm-12">
        <p>Per rafforzare la sicurezza del tuo account, ti consigliamo di configurare l'autenticazione a due fattori.</p>
        <p><a href="https://it.wikipedia.org/wiki/Autenticazione_a_due_fattori" target="_blank">Cosa si intende per autenticazione a due fattori (TFA)?</a></p>
    </div>
</div>

<div class="form-group row">
    <div class="col-sm-12">
        <h4>Passaggio 1</h4>
        <p>Installa l'app Google Authenticator sul tuo dispositivo:
            <a href="https://support.google.com/accounts/answer/1066447?hl=it"
               target="_blank">https://support.google.com/accounts/answer/1066447?hl=it</a>
        </p>

        <h4>Passaggio 2</h4>
        <p>Aggiungi un nuovo account nell'applicazione Google Authenticator scansionando il codice QR qui sotto per configurare il tuo account.</p>
        <p class="text-center"><img src="<?php echo $qr_code_url; ?>" alt="Codice QR" /></p>

        <h4>Passaggio 3</h4>
        <p>Una volta aggiunto l'account a Google Authenticator, inserisci nel campo sottostante il codice visualizzato per tale account.</p>
    </div>
</div>
