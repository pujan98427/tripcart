<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;

class TopFooter extends Component
{
    public $pageToRender="top_footer_default";
    public $componentIndex;
    public $showImage = false;
    public $layout_settings;
    public $style_settings;
    public $footerImage;

    public function mount(): void
    {
        $agency = agency();
        //query to get userpageblock where user id is of auth user and blocklayout is of footer
        $userPageBlock = $agency ? UserPageBlock::query()
            ->with('blockLayout')
            ->where('agency_id', $agency->id)
            ->whereHas('blockLayout', function ($query) {
                $query->where('identifier','like', '%top_footer%');
            })
            ->first() : null;
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'top_footer_default';
        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $this->layout_settings = $settings?$settings[0]->layout_settings:null;
        $this->style_settings = $settings?$settings[1]->style_settings:null;
        $this->showImage = $this->layout_settings && $this->layout_settings[0] && $this->layout_settings[0]->value;
        $this->footerImage = $this->layout_settings && $this->layout_settings[1]->options && $this->layout_settings[1]->options->image && $this->layout_settings[1]->options->image->value?$this->layout_settings[1]->options->image->value->path:null;
        $this->componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock? $userPageBlock->id:'104892')));
    }

    public function render()
    {
        return Blade::render('builder.' . $this->pageToRender,
            [
                'componentIndex'=>$this->componentIndex,
                'showImage'=>$this->showImage,
                'footerImage'=>$this->footerImage,
                'style_settings'=>$this->style_settings
            ]);
    }
}
