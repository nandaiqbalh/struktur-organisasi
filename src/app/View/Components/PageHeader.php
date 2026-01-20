<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PageHeader extends Component
{
    public string $title;
    public ?string $actionUrl;
    public ?string $actionText;

    /**
     * Create a new component instance.
     */
    public function __construct(string $title, ?string $actionUrl = null, ?string $actionText = null)
    {
        $this->title = $title;
        $this->actionUrl = $actionUrl;
        $this->actionText = $actionText;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.page-header');
    }
}
