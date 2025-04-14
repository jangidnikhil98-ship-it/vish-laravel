<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;


class RegistraionVerifyEmail extends Notification
{
    use Queueable;

    private $subject;
    private $content;
    private $token;
    private $name;

    /**
     * Create a new notification instance.
     *
     * @return void
     */

    public function __construct($data)
    {
        $this->name = $data['name'];
        $this->token = $data['link'];
        $template = get_email_template('registraion-verify-account');
        $this->subject = $template->subject;
        $this->content = $template->content;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */

    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */

    public function toMail($notifiable)
    {

        $keywords = [];
        if (!empty($this->content)) {
            $keywords['{{name}}']   = $this->name;
            $keywords['{{token}}']   = $this->token;
        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.registraion_verify_account', ['content' => $this->content]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
