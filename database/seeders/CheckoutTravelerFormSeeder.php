<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Builder\CheckoutFormTraveler;
use Illuminate\Database\Seeder;

class CheckoutTravelerFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::whereDoesntHave('checkoutTravelerForm')->pluck('id');

        $formFields = [
            'lead_traveller' => $this->getLeadTravelerFormFields(),
            'additional_traveller' => $this->getAdditionalTravelerFormFields()
        ];
        foreach ($agencies as $agencyId) {
            foreach ($formFields as $type => $fields) {
                $this->createOrUpdateForm($agencyId, $type, $fields);
            }
        }
    }

    private function getLeadTravelerFormFields(): array
    {
        $id = $this->generateRandomId();
        return [
            [
                "id" => $id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "select",
                                "label" => "Title",
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Mr.", "value" => "Mr."],
                                    ["label" => "Ms.", "value" => "Ms."],
                                    ["label" => "Mrs.", "value" => "Mrs."],
                                    ["label" => "Miss", "value" => "Miss"]
                                ]
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "label" => "First Name",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "label" => "Last Name",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => ++$id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "email",
                                "label" => "Email Address",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "telephone",
                                "label" => "Phone Number",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => ++$id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "date",
                                "label" => "Date of Birth",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "country",
                                "label" => "Nationality",
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Option 1", "value" => "Option 1"],
                                    ["label" => "Option 2", "value" => "Option 2"]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    private function getAdditionalTravelerFormFields(): array
    {
        $id = $this->generateRandomId();
        return [
            [
                "id" => $id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "select",
                                "label" => "Title",
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Mr.", "value" => "Mr."],
                                    ["label" => "Ms.", "value" => "Ms."],
                                    ["label" => "Mrs.", "value" => "Mrs."],
                                    ["label" => "Miss", "value" => "Miss"]
                                ]
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "label" => "First Name",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "label" => "Last Name",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => ++$id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "date",
                                "label" => "Date of Birth",
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "country",
                                "label" => "Nationality",
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Option 1", "value" => "Option 1"],
                                    ["label" => "Option 2", "value" => "Option 2"]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    private function createOrUpdateForm(int $agencyId, string $type, array $formFields): void
    {
        CheckoutFormTraveler::updateOrCreate(
            ['agency_id' => $agencyId, 'type' => $type],
            ['form_fields' => $formFields]
        );
    }

    private function generateRandomId(): int
    {
        return (int) (microtime(true) * 10000);
    }
}
