<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\DataAwareRule;


class FaqDescriptionRule implements ValidationRule, DataAwareRule
{
    protected array $data = [];

    /**
     * Run the validation rule.
     *
     * @param \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $fields = $this->data['faqs'];
        $fieldIndexToLaunchValidation = $this->segregateAttribute($attribute);
        $currentFieldToLaunchValidation = $fields[$fieldIndexToLaunchValidation];

        if ('subtitle' === $currentFieldToLaunchValidation['type']) {
            return;
        }

        if ('faq' === $currentFieldToLaunchValidation['type']) {
            if ('' === trim($currentFieldToLaunchValidation['description'])) {
                $fail('The description field is required');
            }

            if (5 > strlen(trim($currentFieldToLaunchValidation['description']))) {
                $fail('The description field is too short');
            }
        }

        return;
    }

    public function setData(array $data): FaqDescriptionRule|static
    {
        $this->data = $data;

        return $this;
    }

    private function segregateAttribute(string $attr): int
    {
        $splitted = explode('.', $attr);

        return $splitted[1];
    }
}
