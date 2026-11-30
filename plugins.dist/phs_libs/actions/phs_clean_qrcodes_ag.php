<?php
namespace phs\plugins\phs_libs\actions;

use phs\PHS_Scope;
use phs\libraries\PHS_Action;
use phs\libraries\PHS_Logger;
use phs\plugins\phs_libs\PHS_Plugin_Phs_libs;
use phs\system\core\attributes\PHS_Dependency;

class Phs_Action_Clean_qrcodes_ag extends PHS_Action
{
    #[PHS_Dependency]
    private ?PHS_Plugin_Phs_libs $_libs_plugin = null;

    public function allowed_scopes(): array
    {
        return [PHS_Scope::SCOPE_AGENT];
    }

    public function execute()
    {
        if (!$this->_libs_plugin->clean_qr_code_directory_bg()) {
            $error_msg = 'Error cleaning QR code directory.';
            if ($this->_libs_plugin->has_error()) {
                $error_msg .= ' '.$this->_libs_plugin->get_simple_error_message();
            }
            PHS_Logger::error($error_msg, $this->_libs_plugin::LOG_QR_CODE);
        }

        return self::default_action_result();
    }
}
