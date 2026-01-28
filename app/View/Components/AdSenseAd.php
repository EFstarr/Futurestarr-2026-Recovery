<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AdSenseAd extends Component
{
    public $slotId;

    public function __construct($slotId)
    {
        $this->slotId = $slotId;
    }

    public function render()
    {
        return view('components.ad-sense-ad');
    }
}
