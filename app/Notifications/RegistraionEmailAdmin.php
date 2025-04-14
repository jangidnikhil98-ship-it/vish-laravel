<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;


class RegistraionEmailAdmin extends Notification
{
    use Queueable;

    private $subject;
    private $content;
    private $token;
    private $name;
    private $email;
    private $registration_date;
    private $subscription_plan;

    /**
     * Create a new notification instance.
     *
     * @return void
     */

    public function __construct($data)
    {
        $this->name = $data['name'];       
        $this->email = $data['email'];       
        $this->registration_date = now()->format('Y-m-d'); 
        $this->subscription_plan = 'Free';       
        $template = get_email_template('sign-up-email-to-admin');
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
            $keywords['{{email}}']   = $this->email;
            $keywords['{{registration_date}}']   = now()->format('Y-m-d');
            $keywords['{{subscription_plan}}']   = $this->subscription_plan;
        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.registration_admin', ['content' => $this->content]);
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
