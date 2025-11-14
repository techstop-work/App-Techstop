<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Contact;
use App\Mail\ContactAutoResponse;
use App\Mail\ContactAdminNotification;
use Illuminate\Support\Facades\Mail;

class ContactSection extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $company = '';
    public $service = '';
    public $message = '';
    public $isSubmitting = false;
    public $isSubmitted = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'company' => 'nullable|string|max:255',
        'service' => 'required|string',
        'message' => 'required|string',
    ];

    public function submit()
    {
        // Prevent double submission
        if ($this->isSubmitting) {
            return;
        }
        
        $this->isSubmitting = true;
        $this->validate();

        // Add a brief delay to show loading state
        usleep(300000); // 300ms

        $contact = Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'service' => $this->service,
            'message' => $this->message,
        ]);

        // Send emails directly
        Mail::to($contact->email)->queue(new ContactAutoResponse($contact));
        Mail::to(['business@techstop.pro', 'omer.webmail@gmail.com'])->queue(new ContactAdminNotification($contact));

        $this->isSubmitting = false;
        $this->isSubmitted = true;
        $this->reset(['name', 'email', 'phone', 'company', 'service', 'message']);
        $this->dispatch('show-toast', message: 'Thank you! Your message has been sent successfully.');
    }

    public function sendAnother()
    {
        $this->isSubmitted = false;
    }

    public function render()
    {
        return view('livewire.contact-section');
    }
}