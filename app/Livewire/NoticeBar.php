<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NoticeBar as NoticeBarModel;

class NoticeBar extends Component
{
    public $title;
    public $buttonLabel;
    public $buttonLink;
    public $openInNewTab;
    public $backgroundColor;
    public function mount()
    {
        $noticeBar = NoticeBarModel::where('agency_id', agency('id'))
            ->first();

        if ($noticeBar) {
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
