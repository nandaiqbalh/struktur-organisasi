<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ConfirmDialog extends Component
{
    public string $id;
    public string $title;
    public string $message;
    public string $confirmText;
    public string $cancelText;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $id,
        string $title = 'Confirm Action',
        string $message = 'Are you sure you want to proceed?',
        string $confirmText = 'Confirm',
        string $cancelText = 'Cancel'
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->message = $message;
        $this->confirmText = $confirmText;
        $this->cancelText = $cancelText;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.confirm-dialog');
    }
}
