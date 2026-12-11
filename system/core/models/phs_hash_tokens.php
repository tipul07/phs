<?php
namespace phs\system\core\models;

use Exception;
use phs\PHS_Crypt;
use phs\libraries\PHS_Model;
use phs\libraries\PHS_Record_data;

class PHS_Model_Hash_tokens extends PHS_Model
{
    private const _HASH_ALGO = 'sha256';

    public function get_model_version(): string
    {
        return '1.0.1';
    }

    public function get_table_names(): array
    {
        return ['phs_hash_tokens'];
    }

    public function get_main_table_name(): string
    {
        return 'phs_hash_tokens';
    }

    public function is_expired(int | array | PHS_Record_data $token): bool
    {
        return !$token
               || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))
               || (!empty($token_arr['expires'])
                   && parse_db_date($token_arr['expires']) < time());
    }

    public function generate_token(
        string $reason, int $account_id, null | string | array $extra_data = null,
        int $expire_seconds = 0, int $usages = 1,
    ): ?array {
        $this->reset_error();

        if (!($token_arr = $this->_generate_token_record($reason, $account_id, $extra_data, $expire_seconds, $usages))) {
            $this->set_error_if_not_set(self::ERR_FUNCTIONALITY, $this->_pt('Error generating token record.'));

            return null;
        }

        return [
            'token_record'  => $token_arr,
            'encoded_token' => $this->get_encoded_token_record($token_arr),
        ];
    }

    public function decode_token_string(string $token, bool $use_token = true): ?array
    {
        $this->reset_error();

        if (!($decoded = PHS_Crypt::quick_decode($token))
           || !($parts_arr = explode(':', $decoded))
           || !($token_id = (int)($parts_arr[0] ?? 0))
           || !($token_hash = $parts_arr[1] ?? '')
           || !($token_arr = $this->get_details($token_id, ['table_name' => 'phs_hash_tokens']))
           || $this->is_expired($token_arr)) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token string.'));

            return null;
        }

        $to_be_hashed = $token_arr['id'].':'.$token_arr['account_id'].':'.$token_arr['private_key'].':'.($token_arr['extra_data'] ?? '');

        try {
            $hash = @hash(self::_HASH_ALGO, $to_be_hashed, false);
        } catch (Exception) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Couldn\'t compare token string.'));

            return null;
        }

        if (!hash_equals($hash, $token_hash)) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token string.'));

            return null;
        }

        if ($use_token) {
            $this->use_token_record($token_arr);
        }

        return [
            'token_record' => $token_arr,
            'extra_data'   => $this->_decode_extra_data($token_arr['extra_data']),
        ];
    }

    public function get_encoded_token_record(int | array | PHS_Record_data $token): ?string
    {
        $this->reset_error();

        if (!$token
            || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))
            || $this->is_expired($token_arr)) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token record.'));

            return null;
        }

        $to_be_hashed = $token_arr['id'].':'.$token_arr['account_id'].':'.$token_arr['private_key'].':'.($token_arr['extra_data'] ?? '');

        try {
            $hash = @hash(self::_HASH_ALGO, $to_be_hashed, false);
        } catch (Exception) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Error encoding token record.'));

            return null;
        }

        return PHS_Crypt::quick_encode($token_arr['id'].':'.$hash);
    }

    public function consume_token_record(int | array | PHS_Record_data $token): ?array
    {
        $this->reset_error();

        if (!$token
            || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token record.'));

            return null;
        }

        if (!$this->hard_delete($token_arr)) {
            $this->set_error(self::ERR_FUNCTIONALITY, $this->_pt('Error updating token record.'));

            return null;
        }

        return $token_arr;
    }

    public function use_token_record(int | array | PHS_Record_data $token, int $times = 1): ?array
    {
        $this->reset_error();

        if (!$token
            || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))
            || $this->is_expired($token_arr)) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token record.'));

            return null;
        }

        $token_arr['usages'] = max(0, $token_arr['usages'] - $times);

        if ($token_arr['usages'] <= 0) {
            $this->consume_token_record($token_arr);
        } elseif (!($token_arr = $this->edit($token_arr, [
            'table_name' => 'phs_hash_tokens',
            'fields'     => ['usages' => ['raw_field' => true, 'value' => 'usages - '.$times]],
        ]))) {
            $this->set_error_if_not_set(self::ERR_FUNCTIONALITY, $this->_pt('Error updating token record.'));

            return null;
        }

        return $token_arr;
    }

    /**
     * @inheritdoc
     */
    final public function fields_definition($params = false): ?array
    {
        if (empty($params['table_name'])) {
            return null;
        }

        $return_arr = [];

        switch ($params['table_name']) {
            case 'phs_hash_tokens':
                $return_arr = [
                    'id' => [
                        'type'           => self::FTYPE_INT,
                        'primary'        => true,
                        'auto_increment' => true,
                    ],
                    'account_id' => [
                        'type'     => self::FTYPE_INT,
                        'index'    => true,
                        'editable' => false,
                    ],
                    'reason' => [
                        'type'     => self::FTYPE_VARCHAR,
                        'length'   => 255,
                        'nullable' => true,
                        'index'    => true,
                    ],
                    'private_key' => [
                        'type'     => self::FTYPE_VARCHAR,
                        'length'   => 255,
                        'nullable' => true,
                    ],
                    'extra_data' => [
                        'type' => self::FTYPE_TEXT,
                    ],
                    'usages' => [
                        'type' => self::FTYPE_INT,
                    ],
                    'expires' => [
                        'type'  => self::FTYPE_DATETIME,
                        'index' => true,
                    ],
                    'cdate' => [
                        'type' => self::FTYPE_DATETIME,
                    ],
                ];
                break;
        }

        return $return_arr;
    }

    private function _generate_token_record(
        string $reason, int $account_id, null | string | array $extra_data = null,
        int $expire_seconds = 0, int $usages = 1,
    ): ?array {
        $this->reset_error();

        if (!$reason) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid parameters.'));

            return null;
        }

        if (!($private_key = $this->_generate_private_key())) {
            $this->set_error(self::ERR_FUNCTIONALITY, $this->_pt('Couldn\'t generate private key.'));

            return null;
        }

        $cdate = date(self::DATETIME_DB);

        $token_arr = $this->fetch_default_flow_params(['table_name' => 'phs_hash_tokens']);
        $token_arr['fields'] = [
            'account_id'  => $account_id,
            'reason'      => $reason,
            'private_key' => $private_key,
            'extra_data'  => $this->_encode_extra_data($extra_data),
            'usages'      => $usages,
            'expires'     => $expire_seconds ? date(self::DATETIME_DB, time() + $expire_seconds) : null,
            'cdate'       => $cdate,
        ];

        if (!($token_arr = $this->insert($token_arr))) {
            $this->set_error_if_not_set(self::ERR_FUNCTIONALITY, $this->_pt('Couldn\'t save token in database.'));

            return null;
        }

        return $token_arr;
    }

    private function _decode_extra_data(?string $extra_data): ?array
    {
        $this->reset_error();

        if (!$extra_data) {
            return null;
        }

        if (!($extra_data = PHS_Crypt::quick_decode($extra_data))) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Couldn\'t decode extra data.'));

            return null;
        }

        try {
            if (!($extra_data_arr = @json_decode($extra_data, true, flags: JSON_THROW_ON_ERROR))) {
                $this->set_error(self::ERR_PARAMETERS, $this->_pt('Couldn\'t decode extra data.'));

                return null;
            }

            return $extra_data_arr;
        } catch (Exception) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Couldn\'t decode extra data.'));

            return null;
        }
    }

    private function _encode_extra_data(null | string | array $extra_data): ?string
    {
        $this->reset_error();

        if ($extra_data === null) {
            return null;
        }

        $data_str = null;
        try {
            if (is_string($extra_data)) {
                if (!($extra_data = @json_decode($extra_data, true, flags: JSON_THROW_ON_ERROR))
                   || !($extra_data_str = @json_encode($extra_data, JSON_THROW_ON_ERROR))) {
                    $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid JSON string.'));

                    return null;
                }

                $data_str = $extra_data_str;
            } else {
                $data_str = @json_encode($extra_data, JSON_THROW_ON_ERROR) ?: null;
            }
        } catch (Exception) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Couldn\'t encode extra data.'));

            return null;
        }

        return $data_str ? PHS_Crypt::quick_encode($data_str) : null;
    }

    private function _generate_private_key(int $len = 32): string
    {
        return PHS_Crypt::generate_random_string($len, ['percents' => ['spacial_chars' => 0, 'digits_chars' => 30, 'normal_chars' => 70]]);
    }
}
