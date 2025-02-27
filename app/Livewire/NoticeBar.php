<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;
use App\Models\NoticeBar as NoticeBarModel;

class NoticeBar extends Component
{
    public $title=null;
    public $buttonLabel=null;
    public $buttonLink=null;
    public $openInNewTab=false;
    public $backgroundColor=null;
    public function mount()
    {
        $noticeBar = NoticeBarModel::where('agency_id', agency('id'))
            ->first();
        $feature = Feature::filterByAgency()
            ->where('is_notice_bar_enabled', true)
            ->first();
        if ($noticeBar && $feature) {
            $this->title = $noticeBar->title;
            $this->buttonLabel = $noticeBar->button_label;
            $this->buttonLink = $noticeBar->button_link;
            $this->openInNewTab = $noticeBar->open_in_new_tab;
            $this->backgroundColor = $noticeBar->background_color;

        }
    }
    public function render()
    {
        return view('livewire.notice-bar');
    }
}
