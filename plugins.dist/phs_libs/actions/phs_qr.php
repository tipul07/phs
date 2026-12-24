<?php
namespace phs\plugins\phs_libs\actions;

use phs\PHS;
use phs\PHS_Scope;
use phs\libraries\PHS_Action;
use phs\libraries\PHS_params;
use phs\plugins\phs_libs\PHS_Plugin_Phs_libs;
use phs\system\core\attributes\PHS_Dependency;
use phs\plugins\phs_libs\libraries\Phs_qr_code;

class PHS_Action_Qr extends PHS_Action
{
    #[PHS_Dependency]
    private ?PHS_Plugin_Phs_libs $_libs_plugin = null;

    #[PHS_Dependency]
    private ?Phs_qr_code $_qr_code_lib = null;

    public function allowed_scopes(): array
    {
        return [PHS_Scope::SCOPE_WEB, PHS_Scope::SCOPE_AJAX];
    }

    public function execute()
    {
        if (!($details_arr = $this->_libs_plugin->extract_qr_code_url_details())) {
            echo $this->_libs_plugin->get_simple_error_message($this->_pt('Error extracting QR code token.'));
            exit;
        }

        if (!empty($details_arr['for_account_id'])
            && (!($current_user = PHS::user_logged_in())
                || (int)$current_user['id'] !== $details_arr['for_account_id'])
        ) {
            echo 'Invalid QR code details.';
            exit;
        }

        @header('Content-Description: QR Code');

        @header('Expires: 0');
        @header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        @header('Pragma: public');

        $details_arr['qr_options'] = ($details_arr['qr_options'] ?? []) ?: [];
        if (!is_array($details_arr['qr_options'])) {
            $details_arr['qr_options'] = [];
        }

        if (!($result = $this->_qr_code_lib->render_url_to_output($details_arr['url'], $details_arr['qr_options']))) {
            echo $this->_qr_code_lib->get_simple_error_message($this->_pt('Error rendering QR code.'));
            exit;
        }

        if (!empty($result['options']['qr_options']['output_type'])
            && ($mimetype = $this->_qr_code_lib->get_mimetype_by_output_type($result['options']['qr_options']['output_type']))) {
            @header('Content-Type: '.$mimetype);
        }

        if (PHS_params::_g('download', PHS_params::T_INT)) {
            @header('Content-Transfer-Encoding: binary');
            @header('Content-Disposition: attachment; filename="QRCode"');
        }

        @header('Content-Length: '.strlen($result['result']));

        echo $result['result'];

        exit;
    }
}
