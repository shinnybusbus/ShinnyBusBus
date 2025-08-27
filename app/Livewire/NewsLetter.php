<?php

namespace App\Livewire;

use Livewire\Component;

class Newsletter extends Component
{
    public $name = '';
    public $email = '';
    public $successMessage = '';

    // Real-time validation rules
    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email:rfc,dns',
    ];

    // Optional: Add a custom rule to only allow Gmail/Yahoo emails
    protected $messages = [
        'email.regex' => 'Only Gmail or Yahoo emails are allowed.',
    ];

    public function updated($propertyName)
    {
        // Real-time validation as the user types
        $this->validateOnly($propertyName);
    }

    public function subscribe()
    {
        // Validate all fields on submission
        $this->validate();

        // Bonus rule: Add a custom regex to check for Gmail/Yahoo
        $this->validate([
            'email' => 'regex:/^.+@(gmail|yahoo)\.com$/i',
        ]);
        
        // Simulating a successful submission
        $this->successMessage = 'You have successfully subscribed!';

        // Clear the input fields
        $this->name = '';
        $this->email = '';

        // Dispatch a browser event to hide the success message after 5 seconds
        $this->dispatch('hide-success-message');
    }

    public function render()
    {
        return view('livewire.news-letter');
    }
}