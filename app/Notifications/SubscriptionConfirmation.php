<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionConfirmation extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct($data)
    {
        //
        $this->name = $data['name'];
        $this->support_link = $data['support_link'];
        $this->support_email = $data['support_email'];
        $this->setting_link = $data['setting_link'];

        $this->subscription_plan = $data['subscription_plan'];
        $this->renewal_cost = $data['renewal_cost'];
        $this->renewal_next_date = $data['renewal_next_date'];


        $template = get_email_template('subscription-confirmation');

        $this->subject = $template->subject;
        $this->content = $template->content;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $keywords = [];
        if (!empty($this->content)) {

            $keywords['{{name}}']   = $this->name;
            $keywords['{{support_link}}'] = $this->support_link;
            $keywords['{{support_email}}'] = $this->support_email;

            $keywords['{{setting_link}}'] = $this->setting_link;
            $keywords['{{subscription_plan}}'] = $this->subscription_plan;
            $keywords['{{renewal_cost}}'] = $this->renewal_cost;
            $keywords['{{renewal_next_date}}'] = $this->renewal_next_date;

        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.subscription_confirmation', ['content' => $this->content]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}