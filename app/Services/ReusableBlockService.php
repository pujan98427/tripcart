<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CustomForm;
use App\Models\Feature;
use App\Models\ReusableBlock;
use Illuminate\Support\Facades\Crypt;

class ReusableBlockService
{
    public function decodeDescription($block)
    {
        if (empty($block)) {
            return $block;
        }
        if (!is_object($block) || empty((array)$block) || !isset($block->data?->id)) {
            return $block;
        }

        $reusableBlock = ReusableBlock::query()
            ->where('id', $block->data->id)
            ->first();

        if (is_null($reusableBlock) && ($block->data->sync_content)){
            $block->data->deleted =  true;
            return $block;
        }

        if ($reusableBlock && $reusableBlock->sync_content){
            $block->data->content = $reusableBlock->content;
        }
        $block->data->sync_content = $reusableBlock->sync_content ?? 0;

        return $block;
    }

    public function customFormFields($idColumn, $idValue, $agencyId = null)
    {
        $customFormFields = ReusableBlock::query()
            ->join('custom_form_fields as cff', 'custom_forms.id', '=', 'cff.custom_form_id')
            ->select("cff.id","custom_forms.id as custom_form_id", "cff.label", "cff.type", "cff.slug", "cff.options", "cff.placeholder", "cff.description", "cff.is_required")
            ->where('agency_id', $agencyId ?? userAgency('id'))
            ->where('cff.is_active', true)
            ->where('custom_forms.' . $idColumn, $idValue)
            ->get();

        $customFormFields->map(function ($field) {
            $field->options = $field->options ? json_decode($field->options) : [];
            return $field;
        });

        return $customFormFields;
    }
}
