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
                "groupLabel" => "Full Name",
                "isEditingGroupLabel" => true,
                "isImmutable" => true,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "select",
                                "placeholder" => "Title",
                                "required" => true,
                                "options" => [
                                    ["label" => "Mr.", "value" => "Mr."],
                                    ["label" => "Ms.", "value" => "Ms."],
                                    ["label" => "Mrs.", "value" => "Mrs."],
                                    ["label" => "Miss", "value" => "Miss"]
                                ],
                                "class" => "initial-row-base-column",
                                "name" => "honorific",
                                "isImmutable" => true,
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "placeholder" => "First Name",
                                "required" => true,
                                "name" => "firstName",
                                "class" => "initial-row-base-column",
                                "isImmutable" => true
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "placeholder" => "Last Name",
                                "required" => true,
                                "name" => "lastName",
                                "class" => "initial-row-base-column",
                                "isImmutable" => true
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => $id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "email",
                                "label" => "Email Address",
                                "placeholder" => "Email Address",
                                "required" => true,
                                "class" => "initial-row-base-column",
                                "name" => "email",
                                "isImmutable" => true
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
                                "placeholder" => "1234567890",
                                "required" => true,
                                "class" => "initial-row-base-column",
                                "name" => "phone"
                            ]
                        ]
                    ]
                ]
            ],
            [
                "id" => $id,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "date",
                                "label" => "Date of Birth",
                                "required" => true,
                                "name" => "dob",
                                "class" => "initial-row-base-column"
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
                                "placeholder" => "Select Nationality",
                                "required" => true,
                                "options" => [],
                                "class" => "initial-row-base-column",
                                "name" => "nationality"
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
                "groupLabel" => "Full Name",
                "isEditingGroupLabel" => true,
                "columns" => [
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "select",
                                "placeholder" => "Title",
                                "required" => true,
                                "options" => [
                                    ["label" => "Mr.", "value" => "Mr."],
                                    ["label" => "Ms.", "value" => "Ms."],
                                    ["label" => "Mrs.", "value" => "Mrs."],
                                    ["label" => "Miss", "value" => "Miss"]
                                ],
                                "class" => "initial-row-base-column",
                                "name" => "honorific"
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "placeholder" => "First Name",
                                "required" => true,
                                "name" => "firstName",
                                "class" => "initial-row-base-column"
                            ]
                        ]
                    ],
                    [
                        "id" => ++$id,
                        "fields" => [
                            [
                                "id" => ++$id,
                                "type" => "text",
                                "placeholder" => "Last Name",
                                "required" => true,
                                "name" => "lastName",
                                "class" => "initial-row-base-column"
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
                                "name" => "dob",
                                "class" => "initial-row-base-column"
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
                                "placeholder" => "Select Nationality",
                                "required" => true,
                                "options" => [],
                                "class" => "initial-row-base-column",
                                "name" => "nationality"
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
