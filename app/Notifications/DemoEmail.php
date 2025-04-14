<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;


class DemoEmail extends Notification
{
    use Queueable;

    private $subject;
    private $content;
    private $email;
    private $name;
    private $phone;
    private $request_reason;
    private $demo_date;
    private $demo_time;

    /**
     * Create a new notification instance.
     *
     * @return void
     */

    public function __construct($data)
    {
        $this->name = $data['fullName'];       
        $this->email = $data['email'];
        $this->phone = $data['phone']; 
        $this->request_reason = $data['request_reason']; 
        $this->demo_date = $data['demo_date']; 
        $this->demo_time = $data['demo_time']; 

        $template = get_email_template('demo-request-email-to-admin');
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
            $keywords['{{phone}}']   = $this->phone;
            $keywords['{{request_reason}}']   = $this->request_reason;
            $keywords['{{demo_date}}']   = $this->demo_date;
            $keywords['{{demo_time}}']   = $this->demo_time;
        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.demo', ['content' => $this->content]);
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
