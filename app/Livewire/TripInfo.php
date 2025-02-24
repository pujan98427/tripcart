<?php

namespace App\Livewire;

use Livewire\Component;

class TripInfo extends Component
{
    public $tripInfos;
    public $tripType;
    public $hours='';
    public $minutes='';

    public function mount($tripInfos, $tripType, $hours='', $minutes=''): void
    {
        if (isset($tripInfos) && $tripInfos && $tripInfos->count() > 0) {
            $iconList = file_get_contents(public_path('icons/icons.json'));
            $icons = json_decode($iconList, true);
            $this->tripInfos = $tripInfos->map(function($info) use($icons) {
                // Setting the value to null if it's value is null
                if($info && !isset($info['value']) && !$info['value']){
                    return null;
                }
                // Setting the path and viewBox for the icon
                if ($info && 
                    array_key_exists('value', $info) &&
                    array_key_exists('icon', $info) &&
                    !empty($info['slug']) &&
                    (!empty($info['icon']) || $info['icon'] === "0") &&
                    !empty($info['value']) &&
                    $info['slug'] !== 'difficulty' 
                ) {
                    $info['path'] = $icons[$info['icon']]['path'];
                    $info['viewBox'] = $icons[$info['icon']]['viewBox'];
                }
                return $info;
            })->toArray();
            // Filtering the infos which don't have value
            $this->tripInfos = array_filter($this->tripInfos);
        }
        $this->tripType = $tripType;
        $this->hours = $hours;
        $this->minutes = $minutes;
    }
    public function render()
    {
        return view('livewire.trip-info');
    }
}
