<?php
/** @var \phs\system\core\views\PHS_View $this */

use phs\PHS;
use phs\libraries\PHS_Hooks;
use phs\plugins\accounts\actions\PHS_Action_Forgot;

?>
<form id="forgot_form" name="forgot_form" action="<?php echo PHS::url(PHS_Action_Forgot::class); ?>" method="post">
    <input type="hidden" name="foobar" value="1" />

    <div class="form_container">

        <section class="heading-bordered">
            <h3><?php echo $this->_pt('Forgot password'); ?></h3>
        </section>

        <div class="row mb-2">
            <label for="email" class="col-sm-2 col-form-label"><?php echo $this->_pt('Email'); ?></label>
            <div class="col-sm-10"><input type="text" id="email" name="email" class="form-control" required="required"
                                          value="<?php echo form_str($this->view_var('email')); ?>" />
            <div class="form-text"><?php echo $this->_pt('Provide email address of your account'); ?></div>
            </div>
        </div>

        <?php
        $hook_params = [];
$hook_params['extra_img_style'] = 'padding:3px;border:1px solid black;margin-bottom:3px;';

if (($captcha_buf = PHS_Hooks::trigger_captcha_display($hook_params))) {
    ?>
            <div class="row mb-2">
                <label for="vcode" class="col-sm-2 col-form-label"><?php echo $this->_pt('Validation code'); ?></label>
                <div class="col-sm-10">
                <?php echo $captcha_buf; ?><br/>
                <input type="text" id="vcode" name="vcode" class="form-control" required="required" value="<?php echo form_str($this->view_var('vcode')); ?>" style="max-width: 160px;" />
                </div>
            </div>
            <?php
}
?>

        <div class="row mb-2">
            <div><?php echo $this->_pt('Once you submit this form you will receive an email with instructions.'); ?></div>
        </div>

        <div class="row mb-2">
            <div>
            <input type="submit" id="do_submit" name="do_submit"
                   class="btn btn-primary submit-protection ignore_hidden_required"
                   value="<?php echo $this->_pte('Submit'); ?>" />
            </div>
        </div>

    </div>
</form>
