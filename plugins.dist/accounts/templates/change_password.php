<?php
/** @var \phs\system\core\views\PHS_View $this */

use phs\PHS;
use phs\plugins\accounts\actions\PHS_Action_Edit_profile;
use phs\plugins\accounts\actions\PHS_Action_Change_password;

$current_user = PHS::user_logged_in();

$accounts_settings = $this->view_var('accounts_settings') ?: [];
$no_nickname_only_email = (bool)$this->view_var('no_nickname_only_email');
$incoming_parameter_invalid = (bool)$this->view_var('incoming_parameter_invalid');
if (!($url_extra_args = $this->view_var('url_extra_args'))
    || !is_array($url_extra_args)) {
    $url_extra_args = null;
}
?>
<div style="max-width:1000px;margin: 0 auto;">
    <form id="change_password_form" name="change_password_form" method='post'
          action="<?php echo PHS::url(PHS_Action_Change_password::class, $url_extra_args); ?>">
        <input type="hidden" name="foobar" value="1" />

        <div class="form_container responsive">

            <section class="heading-bordered">
                <h3><?php echo $this->_pt('Change Password'); ?></h3>
            </section>

<?php
if ($incoming_parameter_invalid) {
    ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $this->_pt('Request token is invalid or expired. Do not refresh this page. Please try again.'); ?>
    </div>
    <?php
} else {
    if ($current_user) {
        ?>
                <div class="mb-2 row">
                    <label for="nick" class="col-sm-2 col-form-label"><?php echo empty($no_nickname_only_email) ? $this->_pt('Username') : $this->_pt('Email'); ?></label>
                    <div class="col-sm-10">
                    <?php echo form_str($this->view_var('nick')); ?>
                    </div>
                </div>

                <div class="mb-2 row">
                    <label for="pass" class="col-sm-2 col-form-label"><?php echo $this->_pt('Current Password'); ?></label>
                    <div class="col-sm-10">
                    <input type="password" id="pass" name="pass" class="form-control" value="<?php echo form_str($this->view_var('pass')); ?>" required="required" />
                    </div>
                </div>
                <?php
    }
    ?>

            <div class="mb-2 row">
                <label for="pass1" class="col-sm-2 col-form-label"><?php echo $this->_pt('New Password'); ?></label>
                <div class="col-sm-10"><input type="password" id="pass1" name="pass1" class="form-control"
                                              value="<?php echo form_str($this->view_var('pass1')); ?>" required="required" />
                <div class="form-text"><?php

        echo $this->_pt('Password should be at least %s characters.', $this->view_var('min_password_length'));

    $pass_regexp = $this->view_var('password_regexp');
    if (!empty($accounts_settings['password_regexp_explanation'])) {
        echo ' '.$this->_pt($accounts_settings['password_regexp_explanation']);
    } elseif (!empty($pass_regexp)) {
        echo '<br/>'.$this->_pt('Password should pass regular expresion: ');

        if (($regexp_parts = explode('/', $pass_regexp))
        && !empty($regexp_parts[1])) {
            if (empty($regexp_parts[2])) {
                $regexp_parts[2] = '';
            }

            ?><a href="https://regex101.com/?regex=<?php echo rawurlencode($regexp_parts[1]); ?>&options=<?php echo $regexp_parts[2]; ?>" title="Click for details" target="_blank"><?php echo $pass_regexp; ?></a><?php
        } else {
            echo $this->_pt('Password should pass regular expresion: %s.', $pass_regexp);
        }
    }

    ?></div>
                </div>
            </div>

            <div class="mb-2 row">
                <label for="pass2" class="col-sm-2 col-form-label"><?php echo $this->_pt('Confirm Password'); ?></label>
                <div class="col-sm-10"><input type="password" id="pass2" name="pass2" class="form-control"
                                              value="<?php echo form_str($this->view_var('pass2')); ?>" required="required" />
                </div>
            </div>

            <div class="mb-2 row">
                <div>
                <input type="submit" id="do_submit" name="do_submit"
                       class="btn btn-primary submit-protection ignore_hidden_required"
                       value="<?php echo $this->_pte('Change password'); ?>" />
                </div>
            </div>

            <?php
                if ($current_user) {
                    ?>
                <div class='mb-2 row'>
                    <div>
                        <a href="<?php echo PHS::url(PHS_Action_Edit_profile::class); ?>"><?php echo $this->_pt('Edit Profile'); ?></a>
                    </div>
                </div>
                <?php
                }
}
?>

        </div>
    </form>
</div>
