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
        $id = 1;
        return [
            [
                "id" => $id++,
                "groupLabel" => "Full Name",
                "isEditingGroupLabel" => true,
                "columns" => [
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "select",
                                "label" => null,
                                "placeholder" => "Title",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Mr.", "value" => "Option 1"],
                                    ["label" => "Ms.", "value" => "Option 2"],
                                    ["label" => "Mrs.", "value" => "Option 3"],
                                    ["label" => "Miss", "value" => "Option 4"]
                                ],
                                "class" => "default-first-row"
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "text",
                                "label" => null,
                                "placeholder" => "First Name",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "default-first-row"
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "text",
                                "label" => null,
                                "placeholder" => "Last Name",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "default-first-row"
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => $id++,
                "groupLabel" => null,
                "isEditingGroupLabel" => false,
                "columns" => [
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "email",
                                "label" => "Email Address",
                                "placeholder" => "Email Address",
                                "description" => null,
                                "required" => true,
                                "disable" => false
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "telephone",
                                "label" => "Phone Number",
                                "placeholder" => "1234567890",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "remove-spin-button"
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => $id++,
                "groupLabel" => null,
                "isEditingGroupLabel" => false,
                "columns" => [
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "date",
                                "label" => "Date of Birth",
                                "placeholder" => null,
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "default-dob-column"
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "country",
                                "label" => "Nationality",
                                "placeholder" => "Select Nationality",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Option 1", "value" => "Option 1"],
                                    ["label" => "Option 2", "value" => "Option 2"]
                                ],
                                "class" => "default-nationality-column"
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    private function getAdditionalTravelerFormFields(): array
    {
        $id = 1;
        return [
            [
                "id" => $id++,
                "groupLabel" => "Full Name",
                "isEditingGroupLabel" => true,
                "columns" => [
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "select",
                                "label" => null,
                                "placeholder" => "Title",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Mr.", "value" => "Option 1"],
                                    ["label" => "Ms.", "value" => "Option 2"],
                                    ["label" => "Mrs.", "value" => "Option 3"],
                                    ["label" => "Miss", "value" => "Option 4"]
                                ],
                                "class" => "default-first-row"
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "text",
                                "label" => null,
                                "placeholder" => "First Name",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "default-first-row"
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "text",
                                "label" => null,
                                "placeholder" => "Last Name",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "default-first-row"
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => $id++,
                "groupLabel" => null,
                "isEditingGroupLabel" => false,
                "columns" => [
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "date",
                                "label" => "Date of Birth",
                                "placeholder" => null,
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "class" => "default-dob-column"
                            ]
                        ]
                    ],
                    [
                        "id" => $id++,
                        "fields" => [
                            [
                                "id" => $id++,
                                "type" => "country",
                                "label" => "Nationality",
                                "placeholder" => "Select Nationality",
                                "description" => null,
                                "required" => true,
                                "disable" => false,
                                "options" => [
                                    ["label" => "Option 1", "value" => "Option 1"],
                                    ["label" => "Option 2", "value" => "Option 2"]
                                ],
                                "class" => "default-nationality-column"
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
