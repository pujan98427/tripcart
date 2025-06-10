<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Builder\CheckoutFormTraveler;
use App\Models\Feature;
use Illuminate\Database\Seeder;

class CheckoutTravelerFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::whereDoesntHave('checkoutTravelerForm')->select('id','user_id')->get();
        $formFields = [
            'lead_traveller' => $this->getLeadTravelerFormFields(),
            'additional_traveller' => $this->getAdditionalTravelerFormFields()
        ];
        foreach ($agencies as $agency) {
            $this->createFeature($agency->id, $agency->user_id);
            foreach ($formFields as $type => $fields) {
                $this->createOrUpdateForm($agency->id, $type, $fields);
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
                                "class" => "",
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
                                "type" => "tel",
                                "label" => "Phone Number",
                                "placeholder" => "+971 234567890",
                                "required" => true,
                                "class" => "",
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
                                "class" => ""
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
                                "class" => "",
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
                                "class" => ""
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
                                "class" => "",
                                "name" => "nationality"
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    private function createFeature(int $agencyId, int $userId): void
    {
        if (!Feature::where('agency_id', $agencyId)->exists()) {
            Feature::create([
                'agency_id' => $agencyId,
                'user_id' => $userId,
                'custom_checkout' => true
            ]);
        }
    }

    private function createOrUpdateForm(int $agencyId, string $type, array $formFields): void
    {
        $status = $type == 'additional_traveller' ? true : false;
        CheckoutFormTraveler::updateOrCreate(
            ['agency_id' => $agencyId, 'type' => $type],
            ['form_fields' => $formFields, 'status' => $status]
        );
    }

    private function generateRandomId(): int
    {
        return (int) (microtime(true) * 10000);
    }
}
