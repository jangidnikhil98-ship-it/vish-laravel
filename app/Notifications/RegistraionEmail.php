<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;


class RegistraionEmail extends Notification
{
    use Queueable;

    private $subject;
    private $content;
    private $login_link;
    private $support_link;
    private $name;

    /**
     * Create a new notification instance.
     *
     * @return void
     */

    public function __construct($data)
    {
        $this->name = $data['name'];       
        $this->login_link = $data['login_link'];       
        $this->support_link = $data['support_link'];       
        $template = get_email_template('sign-up-email');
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
            $keywords['{{login_link}}']   = $this->login_link;
            $keywords['{{support_link}}']   = $this->support_link;
        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.registration', ['content' => $this->content]);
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
