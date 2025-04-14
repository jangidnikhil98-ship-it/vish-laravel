<?php

use App\Models\EmailTemplate;


if (!function_exists('get_email_template')) {

    /**
     * @method get_email_template
     * @param $slug string
     * @return EmailTemplate|null
     */

    function get_email_template($slug): ?EmailTemplate
    {
        return EmailTemplate::where('slug', $slug)->first();
    }
}
if (!function_exists('create_mail_content')) {

    /**
     * @method create_mail_content
     * @desc replace keywords with their values from email template data
     * @param array $keywords
     * @param $content
     */

    function create_mail_content(array $keywords, &$content)
    {
        foreach ($keywords as $item => $text) {
            $content = str_replace($item, $text, $content);
        }
    }
}
