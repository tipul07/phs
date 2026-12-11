<?php
namespace phs\plugins\accounts\actions;

use phs\PHS;
use phs\PHS_Scope;
use phs\libraries\PHS_Action;
use phs\libraries\PHS_Logger;
use phs\libraries\PHS_Params;
use phs\libraries\PHS_Notifications;
use phs\plugins\accounts\PHS_Plugin_Accounts;
use phs\system\core\attributes\PHS_Dependency;
use phs\system\core\models\PHS_Model_Hash_tokens;
use phs\plugins\accounts\models\PHS_Model_Accounts;
use phs\system\core\events\actions\PHS_Event_Action_start;

class PHS_Action_Change_password extends PHS_Action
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
        return [self::ACT_ROLE_CHANGE_PASSWORD, self::ACT_ROLE_PASSWORD_EXPIRED, ];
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
        if (($event_result = PHS_Event_Action_start::action(PHS_Event_Action_start::CHANGE_PASSWORD, $this))
            && !empty($event_result['action_result']) && is_array($event_result['action_result'])) {
            $this->set_action_result($event_result['action_result']);
            if (!empty($event_result['stop_execution'])) {
                return $event_result['action_result'];
            }
        }

        PHS::page_settings('page_title', $this->_pt('Change Password'));

        $incoming_data = null;
        $incoming_param = null;
        $forgot_account_arr = null;
        $incoming_parameter_invalid = false;
        if (!($current_user = PHS::user_logged_in())) {
            if (!($incoming_param = PHS_Params::_gp($this->_accounts_plugin::PARAM_CONFIRMATION, PHS_Params::T_NOHTML))) {
                PHS_Notifications::add_warning_notice($this->_pt('You should login first...'));

                return action_request_login();
            }

            if (!($incoming_data = $this->_accounts_plugin->decode_confirmation_param($incoming_param))
                || empty($incoming_data['account_data']) || empty($incoming_data['reason'])
                || $incoming_data['reason'] !== $this->_accounts_plugin::CONF_REASON_FORGOT) {
                PHS_Notifications::add_error_notice(
                    $this->_accounts_plugin->get_error_message(
                        $this->_pt('Couldn\'t interpret confirmation parameter. Please try again.')),
                );
                $incoming_parameter_invalid = true;
            } else {
                $forgot_account_arr = $incoming_data['account_data'];
            }
        }

        $accounts_settings = $this->_accounts_plugin->get_plugin_settings();

        if (empty($accounts_settings['min_password_length'])) {
            $accounts_settings['min_password_length'] = $this->_accounts_model::DEFAULT_MIN_PASSWORD_LENGTH;
        }

        $external_args = PHS_Params::_gp('external_args', PHS_Params::T_ARRAY, ['type' => PHS_Params::T_ASIS]) ?: [];

        if (PHS_Params::_g('password_expired', PHS_Params::T_INT)) {
            PHS_Notifications::add_warning_notice($this->_pt('Your password expired. For security reasons, please change it.'));
        }

        if (PHS_Params::_g('password_changed', PHS_Params::T_INT)) {
            PHS_Notifications::add_success_notice($this->_pt('Password changed with success.'));
        }

        $foobar = PHS_Params::_p('foobar', PHS_Params::T_INT);
        $pass = PHS_Params::_p('pass', PHS_Params::T_ASIS);
        $pass1 = PHS_Params::_p('pass1', PHS_Params::T_ASIS);
        $pass2 = PHS_Params::_p('pass2', PHS_Params::T_ASIS);

        $do_submit = PHS_Params::_p('do_submit');

        if ($do_submit
            && !PHS_Notifications::have_notifications_errors()) {
            if (($current_user && empty($pass))
                || empty($pass1) || empty($pass2)) {
                PHS_Notifications::add_error_notice($this->_pt('Please provide mandatory fields.'));
            } elseif ($current_user && !$this->_accounts_model->check_pass($current_user, $pass)) {
                PHS_Notifications::add_error_notice($this->_pt('Wrong current password.'));
            } elseif ($pass1 !== $pass2) {
                PHS_Notifications::add_error_notice($this->_pt('Passwords mismatch.'));
            } else {
                $change_for_account = $current_user ?: $forgot_account_arr;

                if ($this->_accounts_model->edit($change_for_account, ['fields' => ['pass' => $pass1]])) {
                    PHS_Notifications::add_success_notice($this->_pt('Password changed with success.'));

                    if (!empty($incoming_data['token_data'])) {
                        $this->_hash_tokens_model->consume_token_record($incoming_data['token_data']);
                    }

                    $args_arr = $external_args;
                    $args_arr['password_changed'] = 1;

                    if ($current_user) {
                        $redirect_to_url = PHS::url(self::class, $args_arr);
                    } else {
                        if ($forgot_account_arr) {
                            $args_arr['nick'] = $forgot_account_arr['nick'];
                        }

                        $redirect_to_url = PHS::url(PHS_Action_Login::class, $args_arr);
                    }

                    return action_redirect($redirect_to_url);
                }

                if (PHS::st_debugging_mode()
                    && $this->_accounts_model->has_error()) {
                    PHS_Logger::debug('ERROR changing password for account #'.$change_for_account['id'].': '
                                      .$this->_accounts_model->get_simple_error_message('Unknown error.'),
                        PHS_Logger::TYPE_DEBUG);
                }

                PHS_Notifications::add_error_notice(
                    $this->_accounts_model->get_simple_error_message(
                        $this->_pt('Error changing password. Please try again.')),
                );
            }
        }

        $url_extra_args = [];
        if ($forgot_account_arr) {
            if (($new_data = $this->_accounts_plugin->get_confirmation_params(
                $forgot_account_arr, $this->_accounts_plugin::CONF_REASON_FORGOT, ['link_expire_seconds' => 3600]))
                && !empty($new_data['confirmation_param'])) {
                $url_extra_args = [$this->_accounts_plugin::PARAM_CONFIRMATION => $new_data['confirmation_param']];
                if (!empty($incoming_data['token_data'])) {
                    $this->_hash_tokens_model->consume_token_record($incoming_data['token_data']);
                }
            } elseif ($incoming_param) {
                $url_extra_args = [$this->_accounts_plugin::PARAM_CONFIRMATION => $incoming_param];
            }
        }

        return $this->quick_render_template('change_password', [
            'external_args'              => $external_args,
            'url_extra_args'             => $url_extra_args,
            'nick'                       => $current_user['nick'] ?? 'N/A',
            'pass'                       => $pass,
            'accounts_settings'          => $accounts_settings,
            'no_nickname_only_email'     => $accounts_settings['no_nickname_only_email'],
            'min_password_length'        => $accounts_settings['min_password_length'],
            'password_regexp'            => $accounts_settings['password_regexp'],
            'incoming_parameter_invalid' => $incoming_parameter_invalid,
        ]);
    }
}
