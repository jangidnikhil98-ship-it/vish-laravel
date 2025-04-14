<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;


class ContactUs extends Notification
{
    use Queueable;

    private $subject;
    private $content;
    private $email;
    private $name;
    private $phone;
    private $request_reason;
    private $message;
    private $role;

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
        $this->message = $data['message'];
        $this->role =$data['role'];


        $template = get_email_template('contact-us');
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
            $keywords['{{user_name}}']   = $this->name;
            $keywords['{{user_email}}']   = $this->email;
            $keywords['{{user_phone}}']   = $this->phone;
            $keywords['{{user_subject}}']   = $this->request_reason;
            $keywords['{{user_message}}']   = $this->message;
            $this->subject .= ' ' . $this->role;

        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.contact_us', ['content' => $this->content]);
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
