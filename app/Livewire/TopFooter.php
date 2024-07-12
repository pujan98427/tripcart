<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;

class TopFooter extends Component
{
    public $pageToRender="top_footer_default";
    public $componentIndex;

    public function mount(): void
    {
        $agency = agency();
        //query to get userpageblock where user id is of auth user and blocklayout is of footer
        $userPageBlock = $agency ? UserPageBlock::query()
            ->where('agency_id', $agency->id)
            ->whereHas('blockLayout', function ($query) {
                $query->where('identifier','like', '%top_footer%');
            })
            ->first() : null;
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'top_footer_default';
        $this->componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock? $userPageBlock->id:'104892')));
    }

    public function render()
    {
        return Blade::render('builder.' . $this->pageToRender,
            [
                'componentIndex'=>$this->componentIndex,
            ]);
    }
}
