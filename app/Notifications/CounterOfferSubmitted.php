<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CounterOfferSubmitted extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct($data)
    {
        //
        $this->name = $data['name'];
        $this->role = $data['role'];
        $this->request_id = $data['request_id'];
        $this->sender_name = $data['sender_name'];
        $this->materila_type = $data['materila_type'];
        $this->offer_amount = $data['offer_amount'];
        $this->offer_price = $data['offer_price'];
        $this->delivered_from = $data['delivered_from'];
        $this->delivery_cost = $data['delivery_cost'];

        $this->request_link = $data['request_link'];
        $this->support_link = $data['support_link'];


        $template = get_email_template('counter-offer-submitted');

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
            $keywords['{{request_link}}'] = $this->request_link;
            $keywords['{{support_link}}'] = $this->support_link;

            $keywords['{{role}}'] =$this->role;
            $keywords['{{request_id}}'] =$this->request_id;
            $keywords['{{sender_name}}'] =$this->sender_name;
            $keywords['{{materila_type}}'] =$this->materila_type;
            $keywords['{{offer_amount}}'] =$this->offer_amount;
            $keywords['{{offer_price}}'] =$this->offer_price;
            $keywords['{{delivered_from}}'] =$this->delivered_from;
            $keywords['{{delivery_cost}}'] ="£".$this->delivery_cost;

            $this->subject.=' #'.$this->request_id;

        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.counter_offer_submitted', ['content' => $this->content]);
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