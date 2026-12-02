<?php

use phs\PHS;
use phs\PHS_Ajax;
use phs\libraries\PHS_Roles;
use phs\libraries\PHS_Utils;
use phs\system\core\views\PHS_View;
use phs\plugins\admin\actions\users\PHS_Action_Edit;
use phs\system\core\events\accounts\PHS_Event_Accounts_info_template;

/** @var PHS_View $this */

/** @var \phs\plugins\accounts\models\PHS_Model_Accounts $accounts_model */
/** @var \phs\plugins\accounts\PHS_Plugin_Accounts $accounts_plugin */
/** @var \phs\plugins\admin\PHS_Plugin_Admin $admin_plugin */
/** @var \phs\plugins\accounts\models\PHS_Model_Accounts_tfa $accounts_tfa_model */
if (!($accounts_model = $this->view_var('accounts_model'))
    || !($accounts_plugin = $this->view_var('accounts_plugin'))
    || !($admin_plugin = $this->view_var('admin_plugin'))
    || !($accounts_tfa_model = $this->view_var('accounts_tfa_model'))) {
    return $this->_pt('Error loading required resources.');
}

$account_arr = $this->view_var('account_data') ?: [];
$account_levels = $this->view_var('account_levels') ?: [];
$account_statuses = $this->view_var('account_statuses') ?: [];
$all_tenants_arr = $this->view_var('all_tenants_arr') ?: [];
$db_account_tenants = $this->view_var('db_account_tenants') ?: [];

$can_manage_tfa = $admin_plugin->can_admin_manage_tfa();
?>
<div class="">
<a href="javascript:void(0)"></a>

    <section class="heading-bordered">
        <h3><?php echo $this->_pt('Account Details'); ?></h3>
    </section>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('ID'); ?></label>
        <div class="col-sm-9"><?php echo $account_arr['id'] ?? 'N/A'; ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Username'); ?></label>
        <div class="col-sm-9"><?php echo $account_arr['nick'] ?? 'N/A'; ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Created'); ?></label>
        <div class="col-sm-9"><?php
            echo !empty($account_arr['cdate']) ? PHS_Utils::pretty_date_html($account_arr['cdate']) : $this->_pt('N/A');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Created by'); ?></label>
        <div class="col-sm-9"><?php
if (empty($account_arr['added_by'])) {
    echo $this->_pt('System');
} else {
    echo '#'.$account_arr['added_by'];

    if (($added_by_account = $accounts_model->get_details($account_arr['added_by'], ['table_name' => 'users']))) {
        echo ' - '.$added_by_account['nick'] ?? $this->_pt('N/A');
    }
}
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Email'); ?></label>
        <div class="col-sm-9"><?php echo $account_arr['email'] ?? 'N/A'; ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Level'); ?></label>
        <div class="col-sm-9"><?php echo $account_levels[$account_arr['level']] ?? 'N/A'; ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Status'); ?></label>
        <div class="col-sm-9"><?php
echo ($account_statuses[$account_arr['status']] ?? 'N/A')
     .(!empty($account_arr['status_date']) ? ' - '.PHS_Utils::pretty_date_html($account_arr['status_date']) : '');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Last login'); ?></label>
        <div class="col-sm-9"><?php
    echo (!empty($account_arr['lastlog']) ? PHS_Utils::pretty_date_html($account_arr['lastlog']) : $this->_pt('N/A'))
    .(!empty($account_arr['lastip']) ? ' - '.$this->_pt('from IP %s', $account_arr['lastip']) : '');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Password changed'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($account_arr['last_pass_change']) ? PHS_Utils::pretty_date_html($account_arr['last_pass_change']) : $this->_pt('N/A');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Selected language'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($account_arr['language']) ? ($this::get_defined_language($account_arr['language'])['title'] ?? $this->_pt('N/A')) : $this->_pt('N/A');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Email verified'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($account_arr['email_verified']) ? $this->_pt('Yes') : $this->_pt('No');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Password generated'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($account_arr['pass_generated']) ? $this->_pt('Yes') : $this->_pt('No');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Locked'); ?></label>
        <div class="col-sm-9"><?php
    echo (empty($account_arr['locked_date'])
        ? $this->_pt('No')
        : ($accounts_model->is_locked($account_arr)
            ? '<span class="text-danger font-weight-bold">'.$this->_pt('YES').'</span>'
            : $this->_pt('No')
        ).(!empty($account_arr['locked_date']) ? ' - '.PHS_Utils::pretty_date_html($account_arr['locked_date']) : ''))
          .' ('.$this->_pt('%s failures', $account_arr['failed_logins'] ?? 0).')'; ?></div>
    </div>

    <section class="heading-bordered">
        <h3><?php echo $this->_pt('Multi-tenancy'); ?></h3>
    </section>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Multi-tenancy enabled'); ?></label>
        <div class="col-sm-9"><?php
            echo PHS::is_multi_tenant() ? $this->_pt('Yes') : $this->_pt('No');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Multi-tenant account'); ?></label>
        <div class="col-sm-9"><?php
echo !empty($account_arr['is_multitenant']) ? $this->_pt('Yes') : $this->_pt('No');
?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Account tenants'); ?></label>
        <div class="col-sm-9"><?php
if (!empty($account_arr['is_multitenant'])) {
    echo $this->_pt('ALL');
} else {
    $user_tenants = array_map(function($tenant_id) use ($all_tenants_arr) {
        return ($all_tenants_arr[$tenant_id]['name'] ?? $this->_pt('Unknown tenant')).' (ID: '.$tenant_id.')';
    }, $db_account_tenants) ?: [];

    if (!$user_tenants) {
        echo $this->_pt('N/A');
    } else {
        echo implode(', ', $user_tenants);
    }
}
?></div>
    </div>
    <?php
if ($admin_plugin->can_admin_list_tfa()) {
    $tfa_data = $accounts_tfa_model->get_tfa_data_for_account($account_arr)['tfa_data'] ?? null;
    ?>
    <section class="heading-bordered">
        <h3><?php echo $this->_pt('Two Factor Authentication'); ?></h3>
    </section>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('TFA Policy'); ?></label>
        <div class="col-sm-9"><?php
            echo $accounts_plugin->get_tfa_policies()[$accounts_plugin->tfa_policy()] ?? $this->_pt('N/A');
    ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('TFA Created'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($tfa_data['cdate']) ? PHS_Utils::pretty_date_html($tfa_data['cdate']) : $this->_pt('N/A');
    ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('TFA Setup Finished'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($tfa_data['setup']) ? PHS_Utils::pretty_date_html($tfa_data['setup']) : $this->_pt('N/A');
    ?></div>
    </div>

    <div class="row mb-2">
        <label class="col-sm-3 col-form-label"><?php echo $this->_pt('TFA Recovery Downloaded'); ?></label>
        <div class="col-sm-9"><?php
    echo !empty($tfa_data['recovery_downloaded']) ? PHS_Utils::pretty_date_html($tfa_data['recovery_downloaded']) : $this->_pt('N/A');
    ?></div>
    </div>
<?php
    if ($can_manage_tfa) {
        ?>
        <div class="row mb-2">
            <label class="col-sm-3 col-form-label"><?php echo $this->_pt('Recovery Codes'); ?></label>
            <div class="col-sm-9">
                <div class="row col-12 col-sm-12">
                    <a href="javascript:void(0);"
                       class="btn btn-small btn-primary" onclick="document.getElementById('phs_user_info_recovery_codes').style.display = (document.getElementById('phs_user_info_recovery_codes').style.display === 'none' ? 'block' : 'none');"><?php echo $this->_pt('Show/Hide'); ?></a>
                </div>
                <div id="phs_user_info_recovery_codes" class="col-12 col-sm-12" style="display: none;"><?php
                    if (!$tfa_data
                       || !($codes_arr = $accounts_tfa_model->get_recovery_codes($tfa_data) ?: [])) {
                        ?><p><?php echo $this->_pt('N/A'); ?></p><?php
                    } else {
                        foreach ($codes_arr as $code) {
                            ?><div class="col-6 col-sm-6"><pre class="text-center"><?php echo $code; ?></pre></div><?php
                        }
                    }
        ?></div>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-sm-3 col-form-label"><?php echo $this->_pt('TFA Management'); ?></label>
            <div class="col-sm-9">
                <div class="row col-12 col-sm-12"><a href="javascript:void(0);" onclick="phs_user_info_remove_tfa_setup()"
                       class="btn btn-small btn-primary" ><?php echo $this->_pt('Remove TFA Setup'); ?></a></div>
                <div id="phs_user_info_remove_tfa_result" class="row col-sm-12 col-12" style="display: none;"></div>
            </div>
        </div>
        <?php
    }
}

echo PHS_Event_Accounts_info_template::buffer($this, $this->get_all_view_vars());
?>
</div>
<script>
phs_refresh_input_skins();
<?php
if ($can_manage_tfa) {
    ?>
function phs_user_info_remove_tfa_setup()
{
    if(!confirm("<?php echo $this->_pt('Are you sure you want to remove two-factor authentication setup for this account?'); ?>")) {
        return;
    }

    const request1 = new Request("<?php echo PHS_Ajax::url(PHS_Action_Edit::class); ?>", {
        method: "POST",
        body: PHS_JSEN.create_form_data_from_object({ uid: "<?php echo $account_arr['id']; ?>", reset_tfa: 1 }),
    });

    show_submit_protection("<?php echo $this->_pt('Please wait...'); ?>");

    fetch(request1)
        .then((response) => response.json())
        .then((data) => {
            if(typeof data.response !== 'undefined'
                && data.response
                && typeof data.response.error !== 'undefined'
                && data.response.error === 0) {
                tfa_result_success("<?php echo $this->_pt('Two-factor authentication setup removed for this account.'); ?>");
                return;
            }

            let message = "<?php echo $this->_pt('Error removing two-factor authentication setup for this account. Please try again.'); ?>";
            if(typeof data.response !== 'undefined'
                && data.response
                && typeof data.response.message !== 'undefined'
                && data.response.message.length > 0) {
                message = data.response.message;
            }

            tfa_result_error(message);
        })
        .catch((error) => {
            console.error("Error:", error);
            tfa_result_error("<?php echo $this->_pt('Error removing two-factor authentication setup for this account. Please try again.'); ?>");
        })
        .finally(() => {
            hide_submit_protection();
        });
}

function tfa_result_success(message) {
    const codes_container = document.getElementById('phs_user_info_recovery_codes');
    codes_container.innerHTML = "<p><?php echo $this->_pt('N/A'); ?></p>";

    const result_container = document.getElementById('phs_user_info_remove_tfa_result');
    result_container.innerHTML = "<p style='color: green;'>" + message + "</p>";
    result_container.style.display = 'block';
}

function tfa_result_error(message) {
    const result_container = document.getElementById('phs_user_info_remove_tfa_result');
    result_container.innerHTML = "<p style='color: red;'>" + message + "</p>";
    result_container.style.display = 'block';

}
<?php
}
?>
</script>
