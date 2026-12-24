<?php
namespace phs\system\core\views;

use phs\system\core\libraries\PHS_Library_Email;

class PHS_View_email extends PHS_View
{
    public function email_vars(): array
    {
        if (($email_vars = $this->view_var('hook_args')['email_vars'] ?? null)
            && is_array($email_vars)) {
            return $email_vars;
        }

        return $this->view_var('email_vars') ?: [];
    }

    public function email_var(string $key, ?string $default = ''): mixed
    {
        return $this->email_vars()[$key] ?? $default;
    }

    protected function _email_to(): ?string
    {
        return $this->_email_details('to');
    }

    protected function _email_to_name(): ?string
    {
        return $this->_email_details('to_name');
    }

    protected function _email_from(): ?string
    {
        return $this->_email_details('from_email');
    }

    protected function _email_from_name(): ?string
    {
        return $this->_email_details('from_name');
    }

    protected function _email_reply(): ?string
    {
        return $this->_email_details('reply_email');
    }

    protected function _email_reply_name(): ?string
    {
        return $this->_email_details('reply_name');
    }

    protected function _email_with_priority(): ?bool
    {
        return $this->_email_details('with_priority');
    }

    protected function _email_subject(): ?string
    {
        return $this->_email_details('subject');
    }

    private function _email_details(string $key): mixed
    {
        if (($detail_val = $this->view_var('hook_args')[$key] ?? null)
            && is_string($detail_val)) {
            return $detail_val;
        }

        if (($email_obj = $this->view_var('email_obj'))
           && $email_obj instanceof PHS_Library_Email) {
            return $email_obj->email_details()[$key] ?? null;
        }

        return null;
    }

    public static function validate_template_resource(string | array $template, array $params = []): ?array
    {
        $params['theme_relative_dirs'] ??= [];
        $params['theme_relative_dirs'][] = PHS_EMAILS_DIRS;

        return parent::validate_template_resource($template, $params);
    }
}
