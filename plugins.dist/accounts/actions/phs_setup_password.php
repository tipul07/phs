<?php
namespace phs\plugins\accounts\actions;

use phs\PHS;
use phs\PHS_Scope;
use phs\libraries\PHS_Action;
use phs\libraries\PHS_Params;
use phs\libraries\PHS_Notifications;
use phs\plugins\accounts\PHS_Plugin_Accounts;
use phs\system\core\attributes\PHS_Dependency;
use phs\system\core\models\PHS_Model_Hash_tokens;
use phs\plugins\accounts\models\PHS_Model_Accounts;
use phs\system\core\events\actions\PHS_Event_Action_start;

class PHS_Action_Setup_password extends PHS_Action
{
    #[PHS_Dependency]
    private ?PHS_Plugin_Accounts $_accounts_plugin = null;

    #[PHS_Dependency]
    private ?PHS_Model_Accounts $_accounts_model = null;

    #[PHS_Dependency]
    private ?PHS_Model_Hash_tokens $_hash_tokens_model = null;

    /**
     * @inheritdoc
     */
    public function action_roles(): array
    {
        return [self::ACT_ROLE_REGISTER, self::ACT_ROLE_CHANGE_PASSWORD, ];
    }

    /**
     * @inheritdoc
     */
    public function allowed_scopes(): array
    {
        return [PHS_Scope::SCOPE_WEB];
    }

    /**
     * @inheritdoc
     */
    public function execute()
    {
        if (($event_result = PHS_Event_Action_start::action(PHS_Event_Action_start::SETUP_PASSWORD, $this))
            && !empty($event_result['action_result']) && is_array($event_result['action_result'])) {
            $this->set_action_result($event_result['action_result']);
            if (!empty($event_result['stop_execution'])) {
                return $event_result['action_result'];
            }
        }

        PHS::page_settings('page_title', $this->_pt('Password Setup'));

        if (PHS_Params::_g('setup_not_required', PHS_Params::T_INT)) {
            return action_redirect(PHS_Action_Login::class, ['setup_not_required' => 1]);
        }

        if (!is_string(($incoming_param = (PHS_Params::_gp($this->_accounts_plugin::PARAM_CONFIRMATION, PHS_Params::T_NOHTML) ?: '')))) {
            $incoming_param = '';
        }

        if (!$incoming_param
            || !($incoming_data = $this->_accounts_plugin->decode_confirmation_param($incoming_param))
            || empty($incoming_data['account_data']) || empty($incoming_data['reason'])
            || $incoming_data['reason'] !== $this->_accounts_plugin::CONF_REASON_PASS_SETUP
            || !$this->_accounts_model->must_setup_password($incoming_data['account_data'])) {
            PHS_Notifications::add_warning_notice($this->_pt('Password setup link expired. Please try again.'));

            return self::default_action_result();
        }

        $account_arr = $incoming_data['account_data'];

        if ($this->_accounts_model->is_locked($account_arr)) {
            PHS_Notifications::add_error_notice($this->_pt('Account locked temporarily because of too many login attempts.'));
        }

        if (!($accounts_settings = $this->_accounts_plugin->get_plugin_settings())) {
            $accounts_settings = [];
        }

        if (empty($accounts_settings['min_password_length'])) {
            $accounts_settings['min_password_length'] = $this->_accounts_model::DEFAULT_MIN_PASSWORD_LENGTH;
        }

        if (PHS_Params::_g('password_setup', PHS_Params::T_INT)) {
            PHS_Notifications::add_success_notice($this->_pt('Password setup with success.'));
        }

        $foobar = PHS_Params::_p('foobar', PHS_Params::T_INT);
        $pass1 = PHS_Params::_p('pass1', PHS_Params::T_ASIS);
        $pass2 = PHS_Params::_p('pass2', PHS_Params::T_ASIS);

        $do_submit = PHS_Params::_p('do_submit');

        if ($do_submit
            && !PHS_Notifications::have_notifications_errors()) {
            if (empty($pass1) || empty($pass2)) {
                PHS_Notifications::add_error_notice($this->_pt('Please provide mandatory fields.'));
            } elseif ($pass1 !== $pass2) {
                PHS_Notifications::add_error_notice($this->_pt('Passwords mismatch.'));
            } else {
                if ($this->_accounts_model->edit($account_arr, ['fields' => ['pass' => $pass1]])) {
                    PHS_Notifications::add_success_notice($this->_pt('Password setup with success.'));

                    if (!empty($incoming_data['token_data'])) {
                        $this->_hash_tokens_model->consume_token_record($incoming_data['token_data']);
                    }

                    return action_redirect(PHS_Action_Login::class, ['nick' => $account_arr['nick'], 'password_setup' => 1]);
                }

                PHS_Notifications::add_error_notice($this->_pt('Error settings up a password. Please try again.'));
            }
        }

        $url_extra_args = [];
        if (($new_data = $this->_accounts_plugin->get_confirmation_params(
            $account_arr, $this->_accounts_plugin::CONF_REASON_PASS_SETUP, ['link_expire_seconds' => 3600]))
            && !empty($new_data['confirmation_param'])) {
            $url_extra_args = [$this->_accounts_plugin::PARAM_CONFIRMATION => $new_data['confirmation_param']];
            if (!empty($incoming_data['token_data'])) {
                $this->_hash_tokens_model->consume_token_record($incoming_data['token_data']);
            }
        } elseif (!empty($incoming_param)) {
            $url_extra_args = [$this->_accounts_plugin::PARAM_CONFIRMATION => $incoming_param];
        }

        return $this->quick_render_template('setup_password', [
            'url_extra_args'         => $url_extra_args,
            'nick'                   => $account_arr['nick'],
            'accounts_settings'      => $accounts_settings,
            'no_nickname_only_email' => $accounts_settings['no_nickname_only_email'],
            'min_password_length'    => $accounts_settings['min_password_length'],
            'password_regexp'        => $accounts_settings['password_regexp'],
        ]);
    }
}
