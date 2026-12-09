<?php
/** @var \phs\system\core\views\PHS_View $this */

use phs\PHS;
use phs\plugins\accounts\actions\PHS_Action_Login;

?>
<div style="max-width:800px;margin: 0 auto;">

    <div class="form_container responsive">

        <section class="heading-bordered">
            <h3><?php echo $this->_pt('Confirmation action failed'); ?></h3>
        </section>

        <div class="row mb-2">
            <?php
            if (!($nick = $this->view_var('nick'))) {
                $nick = $this->_pt('there');
            }
?>
            <p><?php echo $this->_pt('Hello %s.', '<strong>'.$nick.'</strong>'); ?></p>
            <p><?php echo $this->_pt('Action required for confirmation failed. This might happen because confirmation link expired. Please try again.'); ?></p>
        </div>

        <div class="row mb-2">
            <a href="<?php echo PHS::url(PHS_Action_Login::class, ['nick' => $this->view_var('nick')]); ?>"><?php echo $this->_pt('Go to login page'); ?></a>
        </div>

    </div>
</div>
