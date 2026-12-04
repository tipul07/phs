<?php
namespace phs\plugins\accounts\models;

use phs\PHS_Crypt;
use phs\libraries\PHS_Model;
use phs\libraries\PHS_Record_data;

class PHS_Model_Hash_tokens extends PHS_Model
{
    private const _HASH_ALGO = 'sha256';

    public function get_model_version(): string
    {
        return '1.0.0';
    }

    public function get_table_names(): array
    {
        return ['phs_hash_tokens'];
    }

    public function get_main_table_name(): string
    {
        return 'phs_hash_tokens';
    }

    public function generate_public_key(int $len = 32): string
    {
        return PHS_Crypt::generate_random_string($len, ['percents' => ['spacial_chars' => 0, 'digits_chars' => 30, 'normal_chars' => 70]]);
    }

    public function is_expired(int | array | PHS_Record_data $token): bool
    {
        return !$token
               || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))
               || empty($token_arr['expires'])
               || parse_db_date($token_arr['expires']) < time();
    }

    public function generate_token(string $reason, int $account_id, int $expires_in_seconds = 0, string $public_key = ''): ?array
    {
        $this->reset_error();

        if (!($token_arr = $this->generate_token_record($reason, $account_id, $expires_in_seconds, $public_key))) {
            $this->set_error_if_not_set(self::ERR_FUNCTIONALITY, $this->_pt('Error generating token record.'));

            return null;
        }

        return [
            'token_record'  => $token_arr,
            'encoded_token' => $this->encode_token_record($token_arr),
        ];
    }

    public function decode_token_string(string $token): ?array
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

        return null; // PHS_Crypt::quick_encode($token_arr['id'].':'.$hash);
    }

    public function encode_token_record(int | array | PHS_Record_data $token): ?string
    {
        if (!$token
            || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))
            || $this->is_expired($token_arr)) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token record.'));

            return null;
        }

        $hash = @hash(self::_HASH_ALGO, $token_arr['id'].':'.$token_arr['account_id'], ':'.$token_arr['pub_key'], false);

        return PHS_Crypt::quick_encode($token_arr['id'].':'.$hash);
    }

    public function use_token_record(int | array | PHS_Record_data $token, int $times = 1): ?array
    {
        if (!$token
            || !($token_arr = $this->data_to_array($token, ['table_name' => 'phs_hash_tokens']))
            || $this->is_expired($token_arr)) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid token record.'));

            return null;
        }

        $token_arr['usages'] = max(0, $token_arr['usages'] - $times);

        if ($token_arr['usages'] <= 0) {
            $this->hard_delete($token_arr);
        } elseif (!($token_arr = $this->edit($token_arr, [
            'table_name' => 'phs_hash_tokens',
            'fields'     => ['usages' => ['raw_field' => true, 'value' => 'usages + '.$times]],
        ]))) {
            $this->set_error_if_not_set(self::ERR_FUNCTIONALITY, $this->_pt('Error updating token record.'));

            return null;
        }

        return $token_arr;
    }

    public function generate_token_record(string $reason, int $account_id, int $expires_in_seconds = 0, string $public_key = '', int $usages = 1): ?array
    {
        $this->reset_error();

        if (!$reason) {
            $this->set_error(self::ERR_PARAMETERS, $this->_pt('Invalid parameters.'));

            return null;
        }

        if (!($pub_key = $public_key ?: $this->generate_public_key())) {
            $this->set_error(self::ERR_FUNCTIONALITY, $this->_pt('Couldn\'t generate public key.'));

            return null;
        }

        $cdate = date(self::DATETIME_DB);

        $token_arr = $this->fetch_default_flow_params(['table_name' => 'phs_hash_tokens']);
        $token_arr['fields'] = [
            'account_id' => $account_id,
            'reason'     => $reason,
            'pub_key'    => $pub_key,
            'usages'     => $usages,
            'expires'    => $expires_in_seconds ? date(self::DATETIME_DB, time() + $expires_in_seconds) : null,
            'cdate'      => $cdate,
        ];

        if (!($token_arr = $this->insert($token_arr))) {
            $this->set_error_if_not_set(self::ERR_FUNCTIONALITY, $this->_pt('Couldn\'t save token in database.'));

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
                    'pub_key' => [
                        'type'     => self::FTYPE_VARCHAR,
                        'length'   => 255,
                        'nullable' => true,
                    ],
                    'usages' => [
                        'type' => self::FTYPE_INT,
                    ],
                    'expires' => [
                        'type'  => self::FTYPE_DATETIME,
                        'index' => false,
                    ],
                    'cdate' => [
                        'type' => self::FTYPE_DATETIME,
                    ],
                ];
                break;
        }

        return $return_arr;
    }
}
