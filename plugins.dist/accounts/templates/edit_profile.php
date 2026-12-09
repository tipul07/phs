<?php
/** @var \phs\system\core\views\PHS_View $this */

use phs\PHS;
use phs\plugins\accounts\actions\PHS_Action_Edit_profile;
use phs\plugins\accounts\actions\PHS_Action_Change_password;

$no_nickname_only_email = (bool)$this->view_var('no_nickname_only_email');
$limit_emails = (bool)$this->view_var('limit_emails');
?>
<form id="edit_profile_form" name="edit_profile_form" method="post"
      action="<?php echo PHS::url(PHS_Action_Edit_profile::class); ?>">
    <input type="hidden" name="foobar" value="1" />

    <div class="form_container responsive">

        <section class="heading-bordered">
            <h3><?php echo $this->_pt('Edit Profile'); ?></h3>
        </section>

        <?php
        if (!$no_nickname_only_email) {
            ?>
            <div class="mb-2 row">
                <label for="nick" class="col-sm-2 col-form-label"><?php echo $this->_pt('Username'); ?></label>
                <div class="col-sm-10"><?php echo form_str($this->view_var('nick')); ?></div>
            </div>
            <?php
        }
?>

        <div class="mb-2 row">
            <label for="email" class="col-sm-2 col-form-label"><?php echo $this->_pt('Email'); ?></label>
            <div class="col-sm-10"><?php
    if (!$no_nickname_only_email) {
        ?><input type="text" id="email" name="email" class="form-control" required="required"
                 value="<?php echo form_str($this->view_var('email')); ?>" /><?php
    } else {
        echo $this->view_var('email');
    }
?><br/><div class="form-text"><?php
if (!$this->view_var('email_verified')) {
    echo $this->_pt('Email is %s',
        '<span style="color: red;">'.$this->_pt('NOT VERIFIED')
        .'</span>. <a href="'.$this->view_var('verify_email_link').'">'.$this->_pt('Send verification email').'</a>');
} else {
    echo $this->_pt('Email is %s', '<span style="color: green;">'.$this->_pt('VERIFIED').'</span>.');
}
?></div>
            </div>
        </div>

        <div class="mb-2 row">
            <label for="title" class="col-sm-2 col-form-label"><?php echo $this->_pt('Title'); ?></label>
            <div class="col-sm-10"><input type="text" id="title" name="title" class="form-control"
                                          style="max-width: 60px;"
                                          value="<?php echo form_str($this->view_var('title')); ?>" />
            <div class="form-text"><?php echo $this->_pt('eg. Mr., Ms., Mrs., etc'); ?></div>
            </div>
        </div>

        <div class="mb-2 row">
            <label for="fname" class="col-sm-2 col-form-label"><?php echo $this->_pt('First Name'); ?></label>
            <div class="col-sm-10"><input type="text" id="fname" name="fname" class="form-control"
                                          value="<?php echo form_str($this->view_var('fname')); ?>" />
            </div>
        </div>

        <div class="mb-2 row">
            <label for="lname" class="col-sm-2 col-form-label"><?php echo $this->_pt('Last Name'); ?></label>
            <div class="col-sm-10"><input type="text" id="lname" name="lname" class="form-control"
                                          value="<?php echo form_str($this->view_var('lname')); ?>" />
            </div>
        </div>

        <div class="mb-2 row">
            <label for="phone" class="col-sm-2 col-form-label"><?php echo $this->_pt('Phone Number'); ?></label>
            <div class="col-sm-10"><input type="text" id="phone" name="phone" class="form-control"
                                          value="<?php echo form_str($this->view_var('phone')); ?>" />
            </div>
        </div>

        <div class="mb-2 row">
            <label for="company" class="col-sm-2 col-form-label"><?php echo $this->_pt('Company'); ?></label>
            <div class="col-sm-10"><input type="text" id="company" name="company" class="form-control"
                                          value="<?php echo form_str($this->view_var('company')); ?>" />
            </div>
        </div>

        <div class="col-12 mb-2">
            <div class='form-check'>
                <input class="form-check-input" type="checkbox" value="1" name="limit_emails" id="limit_emails"
                    <?php echo $limit_emails ? 'checked="checked"' : ''; ?> />
                <label class="form-check-label" for="limit_emails">
                    <?php echo $this->_pt('Limit emails received from platform'); ?>
                </label>
            </div>
            <div class="form-text"><?php echo $this->_pt('Platform will minimize emails sent to you, however functionality emails will still be send to your email address (e.g. forgot password emails, change password emails, etc)'); ?></div>
        </div>

        <div class="mb-2 row">
            <div>
            <input type="submit" id="do_submit" name="do_submit"
                   class="btn btn-primary submit-protection ignore_hidden_required"
                   value="<?php echo $this->_pte('Save Changes'); ?>" />
            </div>
        </div>

        <div class="mb-2 row">
            <div>
            <a href="<?php echo PHS::url(PHS_Action_Change_password::class); ?>"><?php echo $this->_pt('Change password'); ?></a>
            </div>
        </div>

    </div>
</form>
