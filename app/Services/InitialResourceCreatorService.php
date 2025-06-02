<?php

namespace App\Services;

use App\Enums\PageType;
use App\Enums\PaymentGatewayType;
use App\Enums\UserType;
use App\Models\AgencyCurrencySetting;
use App\Models\BlockLayout;
use App\Models\BlogPage;
use App\Models\Builder\CheckoutFormTraveler;
use App\Models\CustomForm as ModelsCustomForm;
use App\Models\EmailIntegration;
use App\Models\EmailSequenceGlobal;
use App\Models\Feature;
use App\Models\GatewayMethodConset;
use App\Models\Page;
use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
use App\Models\Tour\ItineraryInfo;
use App\Models\TourTabs;
use App\Models\TripInfo;
use App\Models\TripPriceCategory;
use App\Models\Widget\AltitudeChartConfig;
use App\Repositories\PageLayoutRepository;
use Carbon\Carbon;
use Database\Seeders\CheckoutTravelerFormSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class InitialResourceCreatorService
{
    public static function initialResourceCreate($user, $agency): void
    {
        static::agencyTrialEnds($agency);
        static::createDestination($user, $agency);
        static::createActivity($user, $agency);
        static::createSeo($user, $agency);
        static::createTripInfo($user, $agency);
        static::createDifficultyLevel($user, $agency);
        static::createDefaultEmailTemplate($user, $agency);
        static::createDefaultPaymentGateway($agency);
        static::createInquiryForm($user, $agency);
        $contactFormId = static::createContactForm($user, $agency);
        static::createTermsConditionPage($agency, $contactFormId);
        static::createDefaultHomePage($user, $agency);
        static::createItineraryInfo($agency);
        static::createPriceCategory($user, $agency);
        static::createTourTab($agency);
        static::createAgencyCurrencySetting($agency);
        static::createCheckoutFormBuilder($agency);
    }

    /*
     * Helper functions
     */
    public static function createDestination($user, $agency): void
    {
        $globalDestinations = [
            [
                'agency_id' => $agency->id,
                'name'      => 'Nepal',
                'slug'      => 'nepal',
                'is_active' => 1
            ],
        ];
        array_walk($globalDestinations, fn($destination) => $user->destinations()->updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $destination['slug']
        ], $destination));
        array_walk($globalDestinations, fn($destination) => $user->destinations()->updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $destination['slug']
        ], $destination));
        return;
    }


    /*
     * Trials period setting for user
     */
    public static function agencyTrialEnds($agency): void
    {
        $agency->update([
            'trial_ends_at' => now()->addDays(config('travel-sass.trip_cart_user_expired_days'))
        ]);
        return;
    }

    public static function createActivity($user, $agency): void
    {
        $globalActivities = [
            [
                'agency_id' => $agency->id,
                'name'      => 'Mountaineering',
                'slug'      => 'mountaineering',
                'is_active' => 1
            ],
        ];
        array_walk($globalActivities, fn($activity) => $user->activities()->updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $activity['slug']
        ], $activity));
        array_walk($globalActivities, fn($activity) => $user->activities()->updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $activity['slug']
        ], $activity));
        return;
    }

    public static function createSeo($user, $agency): void
    {
        $user->seo()->updateOrCreate([
            'agency_id' => $agency->id
        ], [
            'trip'                   => 'tour',
            'destination'            => 'destinations',
            'activity'               => 'activities',
            'post_category'          => 'category',
            'post'                   => 'blog',
            'blog_page'              => 'post',
            "client_account"     => "account",
            'is_breadcrumb_enabled'  => 1,
            'breadcrumb_separator'   => 'chevron_right',
            'homepage_label'         => null,
            'is_trip_schema_enabled' => 1,
            'is_post_schema_enabled' => 1,
            'is_faq_schema_enabled'  => 1,
        ]);
        return;
    }

    public static function createTripInfo($user, $agency): void
    {
        $globalInfos = TripInfo::get();
        foreach ($globalInfos as $info) {
            $user->custom_trip_infos()->updateOrCreate([
                'agency_id' => $agency->id,
                'slug'      => Str::slug($info->name)
            ], [
                'name'      => $info->name,
                'slug'      => Str::slug($info->name),
                'order'     => $info->order,
                'icon'      => $info->icon,
                'agency_id' => $agency->id
            ]);
        }
        return;
    }

    public static function createDifficultyLevel($user, $agency): void
    {
        $globalDifficultyLevels = [
            [
                'agency_id'   => $agency->id,
                'title'       => 'Easy',
                'slug'        => 'easy',
                'icon'        => 'Easy',
                'description' => "The tour is easy and suitable for everyone, including children and older people. It does not require any skills in mountain climbing or traversing difficult terrain."
            ],
            [
                'agency_id'   => $agency->id,
                'title'       => 'Medium',
                'slug'        => 'medium',
                'icon'        => 'Medium',
                'description' => "You need to have good physical condition and be in top form. You’ll also require the right clothes for weather conditions and food items such as snacks or lunch breaks from your hiking adventure; water is essential too! This type of activity takes time, so ensure you’re physically able to get enough rest before starting any tours."
            ],
            [
                'agency_id'   => $agency->id,
                'title'       => 'Hard',
                'slug'        => 'hard',
                'icon'        => 'Hard',
                'description' => "Physical training before the tour should begin no later than 2 months before, as you will have a height of 3,000 meters above sea level and more. Hiking is from 6 km daily with an average pace that can be maintained for hours. It is important to have physical fitness & endurance. You will also need the right gear and clothes according to the weather."
            ],
        ];
        array_walk($globalDifficultyLevels, fn($difficulty) => $user->difficulty_levels()->updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $difficulty['slug']
        ], $difficulty));
        array_walk($globalDifficultyLevels, fn($difficulty) => $user->difficulty_levels()->updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $difficulty['slug']
        ], $difficulty));
        return;
    }

    public static function createDefaultEmailTemplate($user, $agency): void
    {
        $globalEmailTemplates = [
            [
                'type'             => 'admin',
                'agency_id'        => $agency->id,
                'name'             => 'Tour Booked',
                'slug'             => 'tour-booked',
                'subject'          => 'New tour booking- {tour_name}',
                'body'             => "<p>Dear Admin,</p><p><br></p><p>We are excited to inform you that a new booking has been successfully completed on {site_name}. Below are the details of the confirmed booking:</p><p><br></p>{booking_details}<p><br></p><p>If you need any further assistance or have questions, feel free to contact our support team at <a href='mailto:support@tripcart.com'>support@tripcart.com</a></p><p><br></p><p>Thank you for choosing Tripcart to power your booking experience.</p>",
                'is_scheduled'     => false,
                'trigger'          => 'booking',
                'trigger_timing'   => 'after',
                'trigger_duration' => 1,
                'trigger_unit'     => 'minute',
                'is_active'        => true,
                'is_default'       => true,
            ],
            [
                'type'             => 'admin',
                'agency_id'        => $agency->id,
                'name'             => 'Abandon Cart',
                'slug'             => 'abandon-cart',
                'subject'          => 'Abandon Cart - {tour_name}',
                'body'             => "<p>Dear Admin,</p><p><br></p><p>We wanted to bring to your attention that a potential booking on {site_name} was recently abandoned before completion. Below are the details of the booking:</p><p><br></p>{booking_details}<p><br></p><p>This booking is important as it indicates a strong interest from the traveller(s). We recommend reaching out to them directly to see if there's anything you can assist with to complete their booking or answer any questions they may have.</p><p><br/></p><p>If you need any further assistance or have questions, feel free to contact our support team at <a href='mailto:support@tripcart.com'>support@tripcart.com</a></p><p><br></p><p>Thank you for choosing Tripcart to power your tour booking experience.</p>",
                'is_scheduled'     => false,
                'trigger'          => 'booking',
                'trigger_timing'   => 'after',
                'trigger_duration' => 1,
                'trigger_unit'     => 'minute',
                'is_active'        => true,
                'is_default'       => true,
            ],
            [
                'type'             => 'customer',
                'agency_id'        => $agency->id,
                'name'             => 'Booking Confirmation',
                'slug'             => 'booking-confirmation',
                'subject'          => 'Booking confirmation for {tour_name}',
                'body'             => "<p>Dear {customer_first_name},</p><p><br></p><p>Thank you for choosing {site_name}! We're pleased to confirm your booking for the {tour_name}. Below are the details of the booking:</p><p><br></p>{booking_details}<p><br></p><p>We're here to ensure you have a seamless and memorable experience. If you have any questions or need further assistance,please reply to this email.</p><p><br></p><p>We look forward to providing you with an unforgettable experience.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled'     => false,
                'trigger'          => 'booking',
                'trigger_timing'   => 'after',
                'trigger_duration' => 1,
                'trigger_unit'     => 'minute',
                'is_active'        => true,
                'is_default'       => true,
            ],
            [
                'type'             => 'customer',
                'agency_id'        => $agency->id,
                'name'             => 'Abandon Cart',
                'slug'             => 'abandon-cart',
                'subject'          => "We Noticed You Didn't Complete Your Booking - How Can We Help?",
                'body'             => "<p>Dear {customer_first_name},</p><p><br></p><p>We noticed that you were in the process of booking {tour_name}, but it looks like you didn't complete your reservation. If there's anything we can do to assist you, we're here to help!</p><p><br></p><p>Below are the details of the booking:</p><p><br></p>{booking_details}<p><br></p><p>If you faced any issues or have questions that prevented you from completing your booking, please let us know. We're committed to ensuring that your experience with us is smooth and enjoyable.</p><p><br></p><p><b>How We Can Assist You:</b></p><p><br></p><ul><li><span style='background-color: transparent;'><b>Answer Any Questions:</b> If you have any questions about the tour, pricing, or itinerary, feel free to reach out.</span></li><li><span style='background-color: transparent;'><b>Resolve Any Issues:</b> If you experienced any technical difficulties or concerns, we're ready to assist.</span></li><li><span style='background-color: transparent;'><b>Special Requests:</b> Do you have any special requirements or requests? Let us know, and we'll do our best to accommodate them.</span></li></ul><p><br></p><p>You can complete your booking by clicking the link below:</p><br/><p>[Link to your site]</p><p><br></p><p>If you'd like to discuss your booking or need further assistance, please don't hesitate to contact us by replying to this email.</p><p><br></p><p>We value your interest in our tours and look forward to helping you finalize your booking.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled'     => false,
                'trigger'          => 'booking',
                'trigger_timing'   => 'after',
                'trigger_duration' => 1,
                'trigger_unit'     => 'minute',
                'is_active'        => true,
                'is_default'       => true,
            ],
            [
                'type'             => 'customer',
                'agency_id'        => $agency->id,
                'name'             => 'Tour Reminder',
                'slug'             => 'tour-reminder',
                'subject'          => 'Upcoming Tour Reminder: {tour_name}',
                'body'             => "<p>Dear {customer_first_name},</p><p><br></p><p>We hope you're as excited as we are for your upcoming tour. This is a friendly reminder that your adventure is just around the corner.</p><p><br></p><p>Here are the details of your booking:</p></p><p><br></p>{booking_details}<p><br></p><p>Please ensure you arrive at the meeting point at least 15 minutes before the start time.</p><p><br></p><p>If you have any questions or need assistance, feel free to reply to this email. We're here to help!</p><p><br></p><p>Looking forward to seeing you soon and making this tour an unforgettable experience.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled'     => true,
                'trigger'          => 'booking',
                'trigger_timing'   => 'Before Tour Starting Date',
                'trigger_duration' => 7,
                'trigger_unit'     => 'days',
                'is_active'        => true,
                'is_default'       => false,
            ],
            [
                'type'             => 'customer',
                'agency_id'        => $agency->id,
                'name'             => 'Ask Review',
                'slug'             => 'ask-review',
                'subject'          => 'How was your tour? We would love your feedback!',
                'body'             => "<p>Dear {customer_first_name},</p><p><br></p><p>We hope you enjoyed your recent {tour_name} with us! Your experience is important to us, and we would love to hear your thoughts.</p><p><br></p><p>If you could take a few moments to share your feedback, it would help us continue to improve and provide the best possible experiences for our travelers.</p><p><br></p><p>We're interested in knowing:</p><p><br></p><ul><li><span style='background-color: transparent;'>What you enjoyed most about the tour</span></li><li><span style='background-color: transparent;'>Any areas where we could improve</span></li><li><span style='background-color: transparent;'>Your overall experience with our service</span></li></ul><p><br></p><p>Your review helps us and other travelers who are considering joining our tours. We truly appreciate your time and insights.</p><p><br></p><p>Thank you for choosing us, and we hope to see you on another adventure soon!</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled'     => true,
                'trigger'          => 'booking',
                'trigger_timing'   => 'After Tour End Date',
                'trigger_duration' => 3,
                'trigger_unit'     => 'days',
                'is_active'        => true,
                'is_default'       => false,
            ],
            [
                'type'             => 'customer',
                'agency_id'        => $agency->id,
                'name'             => 'Post Tour Email',
                'slug'             => 'post-tour-email',
                'subject'          => 'Thank You for joining us on {tour_name}!',
                'body'             => "<p>Dear {customer_first_name},</p><p><br></p><p>We hope you thoroughly enjoyed your recent tour, {tour_name}. It was a pleasure having you with us, and we hope the experience was memorable.</p><p><br></p><p>We'd love to hear about your adventure. Sharing your experience helps us improve and allows other travellers to know what to expect.</p></p><p><br></p><p>[Share your Experience]</p><p><br></p><p>If you have any photos or stories from your tour, feel free to share them with us on social media using the hashtag #{site_name}.</p><p><br></p><p>Thank you for choosing us, and we look forward to welcoming you on another journey soon!</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled'     => true,
                'trigger'          => 'booking',
                'trigger_timing'   => 'After Tour End Date',
                'trigger_duration' => 1,
                'trigger_unit'     => 'month',
                'is_active'        => true,
                'is_default'       => false,
            ],
            [
                'type' => 'customer',
                'agency_id'        => $agency->id,
                'name' => 'New Account',
                'slug' => 'new-account',
                'subject' => 'Welcome to {company_name}!',
                'body' => "<p>Hello {customer_first_name},</p><p><br></p><p>We are delighted to have you as part of {company_name} and are glad you're on board. Click the link below to get started.</p><p><br></p><p><a href=''>Click here to login to your account</a></p><p><br></p><p>Please explore all our tours and packages to choose from the ones that match your preferences the most.</p><p><br></p><p>If you have any questions or need any assistance, feel free to contact us at @[email].</p><p><br></p><p>We hope you enjoy your experience with us!</p><p><br></p><p>Best regards,</p><p>{company_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'account',
                'trigger_timing' => 'New Account Create',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'customer',
                'agency_id'        => $agency->id,
                'name' => 'Forgot Password',
                'slug' => 'forgot-password',
                'subject' => 'Password Reset Security Alert!',
                'body' => "<p>Hello {customer_first_name},</p><p><br></p><p>We’ve received a request to change the password for your account. If you initiated this request, please click the link below to reset it:</p><p><br></p><p><a href=''>Click here to reset your password</a></p><p><br></p><p>If you didn’t request a password reset, you can safely ignore this email. Your account remains secure.</p><p><br></p><p>Or if you have any concerns or questions about this, feel free to contact us @[email].</p><p><br></p><p>Best regards,</p><p>{company_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'account',
                'trigger_timing' => 'Forget Password',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'admin',
                'name' => 'Custom Booking Confirmation',
                'slug' => 'custom-booking-confirmation',
                'subject' => '{customer_full_name} made the payment for {booking_title}',
                'body' => "<p>Dear {admin_name},</p><p><br></p><p>Hurray, a new payment has deposited for <strong>{booking_title}</strong>.</p><p><br></p><p>Here's the booking summary:</p>{booking_details}<p><br></p><a href={custom_booking_listing_link}>View Booking Details</a><p><br></p><p>Best regards,</p><p>Tripcart Team</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'customer',
                'name' => 'Custom Booking Confirmation',
                'slug' => 'custom-booking-confirmation',
                'subject' => 'This is your booking confirmation for {booking_title}!',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>Congratulations! Your booking for {booking_title} is successful. We are excited to have you on this incredible adventure. Your full booking information is listed below:</p><p><br></p><p>{booking_details}</p><p><br></p><p>Please save this information into your records to be shown in the future. If you have any further questions or need assistance, feel free to reply to this email.</p><p><br></p><p>We look forward to providing you with an unforgettable experience.</p><p><br></p><p>See you soon,</p><p>{site_name} Team</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'customer',
                'name' => 'Due Payment Reminder',
                'slug' => 'due-payment-reminder',
                'subject' => 'Your Payment is Due Soon',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>This is a friendly reminder that your payment for {tour_name} is due on {payment_due_date}. To avoid any interruptions, please complete your payment at your earliest convenience.</p><p><br></p><p>You can make the payment here by login to your account.</p><p><br></p><p>{account_login}</p><p><br></p><p>If you have any questions, feel free to reach out.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 7,
                'trigger_unit' => 'day',
                'is_active' => true,
                'is_default' => true,
            ]
        ];
        array_walk($globalEmailTemplates, fn($email_template) => $user->emailSequenceEmails()->updateOrCreate([
            'agency_id' => $agency->id, 'type' => $email_template['type'], 'name' => $email_template['name']
        ], $email_template));
        EmailIntegration::updateOrCreate([
            'agency_id' => $agency->id,
        ], [
            'user_id'          => $user->id,
            'integration_type' => 'custom',
            'sender_name'      => $agency->title,
            'sender_email'     => $user->email,
        ]);
        $current_year = Carbon::now()->format('Y');
        $address      = ($agency->address1 ? $agency->address1 : '').($agency->address2 ? ', '.$agency->address2 : '').($agency->city ? ', '.$agency->city : '').($agency->state ? ', '.$agency->state : '').($agency->zipcode ? ', '.$agency->zipcode : '').($agency->countryDetails ? ', '.$agency->countryDetails->name : '');
        EmailSequenceGlobal::updateOrCreate([
            'agency_id' => $agency->id,
        ], [
            'user_id'     => $user->id,
            'footer_note' => "<p>© $current_year $agency->title.</p><p>$address</p>",
        ]);
        return;
    }

    public static function createTermsConditionPage($agency, $contactFormId): void
    {
//        $composerJson = json_decode(file_get_contents(base_path('composer.json')), true);
//        $editorJsVersion = $composerJson['require']['alaminfirdows/laravel-editorjs'] ?? '';
//        $cleanedVersion = preg_replace('/[^0-9.]/', '', $editorJsVersion);
//        $finalVersion = $cleanedVersion ?: '2.30.2';

        $pages = [
            [
                'title' => 'Terms & conditions',
                'slug'  => 'terms-and-conditions',
            ],
            [
                'title' => 'Privacy Policy',
                'slug'  => 'privacy-policy',
            ],
            [
                'title'       => 'Contact',
                'slug'        => 'contact',
                'description' => json_encode([
                    'time'    => now()->timestamp,
                    'blocks'  => [
                        [
                            'id'   => Str::random(10),
                            'type' => 'customForm',
                            'data' => [
                                'customFormId' => $contactFormId
                            ]
                        ]
                    ],
                    'version' => '2.30.2'
                ]),
            ],
        ];

        array_walk($pages, fn($page) => BlogPage::updateOrCreate([
            'agency_id' => $agency->id, 'slug' => $page['slug']
        ], array_merge($page, [
            'status'       => true,
            'published'    => true,
            'description'  => $page['description'] ?? '',
            'agency_id'    => $agency->id,
            'user_id'      => $agency->user_id,
            'author_id'    => $agency->user_id,
            'published_on' => now()
        ])));
    }
    public static function createDefaultPaymentGateway($agency): void
    {
        $paymentGateway = PaymentGateway::where('type', PaymentGatewayType::BOOK_NOW_AND_PAY_LATER)->first();

        if ($paymentGateway) {
            $page   = BlogPage::where('slug', 'LIKE', "%terms-%")->first();
            $pageId = $page ? $page->id : null;
            GatewayMethodConset::updateOrCreate(
                [
                    'agency_id'                  => $agency->id,
                    'default_payment_gateway_id' => $paymentGateway->id,
                ],
                [
                    'privacy_consent'         => 'I agree to ',
                    'gateway_methods'         => [],
                    'is_default'              => true,
                    'terms_condition_page_id' => $pageId,
                ]
            );
            PaymentLabel::updateOrCreate(
                [
                    'payment_gateway_id' => $paymentGateway->id,
                    'agency_id' => $agency->id,
                ],
                [
                    'payment_label' => $paymentGateway->name,
                ]
            );
        }
    }


    public static function createInquiryForm($user, $agency): void
    {
        $inquiryForm = ModelsCustomForm::updateOrCreate(
            [
                'agency_id' => $agency->id,
                'slug'      => 'inquiry-form-2',
            ],
            [
                'title'     => 'Inquiry Form',
                'is_active' => true,
            ]
        );
        if ($inquiryForm) {
            $inquiryForm->Fields()->createMany([
                [
                    'label'       => 'Name',
                    'slug'        => 'name',
                    'type'        => 'text',
                    'is_required' => true,
                    'is_active'   => true,
                ],
                [
                    'label'       => 'Email',
                    'slug'        => 'email',
                    'type'        => 'email',
                    'is_required' => true,
                    'is_active'   => true,
                ],
                [
                    'label'       => 'Subject',
                    'slug'        => 'subject',
                    'type'        => 'text',
                    'is_required' => true,
                    'is_active'   => true,
                ],
                [
                    'label'       => 'Message',
                    'slug'        => 'message',
                    'type'        => 'textarea',
                    'is_required' => true,
                    'is_active'   => true,
                ],
            ]);
            $inquiryForm->formSettings()->create([
                "admin_notification_to_address" => $user->email,
                "admin_notification_subject"    => "General Inquiry",
                "reply_to"                      => $user->email,
                "from_name"                     => $agency->title,
                "from_address"                  => config('travel-sass.notification_email'),
                "email_subject"                 => 'General Inquiry',
                "confirmation_message"          => 'Thank you for submitting your message. We will contact you soon.',
                "email_message"                 => '<p>Dear {first_name},</p><p>Thank you for reaching out to us. We have received your inquiry and appreciate your interest. Our team is currently reviewing your request and will get back to you as soon as possible.</p>',
            ]);
            $inquiryForm->inquiryForm()->create([
                'agency_id'    => $agency->id,
                'button_label' => "Ask a Question",
            ]);
        }
    }

    public static function createContactForm($user, $agency): int|null
    {
        $contactForm = ModelsCustomForm::updateOrCreate(
            [
                'agency_id' => $agency->id,
                'slug'      => 'contact-form',
            ],
            [
                'title'     => 'Contact Form',
                'is_active' => true,
            ]
        );
        if ($contactForm) {
//            if fields does not exist then create fields
            if ($contactForm->Fields()->doesntExist()) {
                $contactForm->Fields()->createMany([
                    [
                        'label'       => 'Name',
                        'slug'        => 'name',
                        'type'        => 'text',
                        'placeholder' => 'Enter your name',
                        'is_required' => true,
                        'is_active'   => true,
                    ],
                    [
                        'label'       => 'Email',
                        'slug'        => 'email',
                        'type'        => 'email',
                        'placeholder' => 'Enter your email',
                        'is_required' => true,
                        'is_active'   => true,
                    ],
                    [
                        'label'       => 'Subject',
                        'slug'        => 'subject',
                        'type'        => 'text',
                        'placeholder' => 'Enter your subject',
                        'is_required' => true,
                        'is_active'   => true,
                    ],
                    [
                        'label'       => 'Message',
                        'slug'        => 'message',
                        'type'        => 'textarea',
                        'placeholder' => 'Enter your message',
                        'is_required' => true,
                        'is_active'   => true,
                    ],
                ]);
            }
//            if form settings does not exist then create form settings
            if (!$contactForm->formSettings()->exists()) {
                $contactForm->formSettings()->create([
                    "admin_notification_to_address" => $user->email,
                    "admin_notification_subject"    => "Contact Form",
                    "reply_to"                      => $user->email,
                    "from_name"                     => $agency->title,
                    "from_address"                  => config('travel-sass.notification_email'),
                    "email_subject"                 => 'Contact Form',
                    "confirmation_message"          => 'Thank you for submitting your Message. We will contact you soon.',
                    "email_message"                 => '<p>Dear {first_name},</p><p>Thank you for reaching out to us. We have received your message and appreciate your interest. Our team is currently reviewing your request and will get back to you as soon as possible.</p>',
                ]);
            }

            return $contactForm->id;
        }
        return null;
    }


    public static function createDefaultHomePage($user, $agency): void
    {
        $page                 = Page::where('identifier', PageType::HOME)->first();
        $pageLayoutRepository = new PageLayoutRepository();
        $pageLayout           = $pageLayoutRepository->getFirstLayout($page->id);

        $pageLayout->userPageLayouts()->updateOrCreate(
            [
                'user_id'        => $user->id,
                'agency_id'      => userAgency('id'),
                'page_layout_id' => $pageLayout->id
            ]
        );

        if ($pageLayout->blockLayouts->isNotEmpty()) {
            $blockLayoutIds     = $pageLayout->blockLayouts->pluck('id');
            $userPageBlocksData = [];
            foreach ($blockLayoutIds as $index => $blockLayoutId) {
                $block_layout    = BlockLayout::whereId($blockLayoutId)->first();
                $block           = $block_layout ? $block_layout->block : null;
                $layout_settings = $block->layout_settings ? json_decode($block->layout_settings) : null;
                $style_settings  = $block->style_settings ? json_decode($block->style_settings) : null;
                if ($block->identifier === 'header') {
                    $layout_settings[2]->value = $agency->title;
                }
                if ($block->identifier === 'mid_footer') {
                    $layout_settings[4]->features[2][1]->value = ($agency->address1 ? $agency->address1 : '')
                        .($agency->address2 ? ', '.$agency->address2 : '')
                        .($agency->city ? ', '.$agency->city : '')
                        .($agency->state ? ', '.$agency->state : '')
                        .($agency->zipcode ? ', '.$agency->zipcode : '')
                        .($agency->countryDetails ? ', '.$agency->countryDetails->name : '');
                }
                if ($block->identifier === 'footer') {
                    $layout_settings[0]->value = "Copyright © ".$agency->created_at->format('Y')."-{current_year}";
                }
                $userPageBlocksData[] = [
                    'user_id'         => $user->id,
                    'page_id'         => $page->id,
                    'block_layout_id' => $blockLayoutId,
                    'order'           => $index + 1,
                    'agency_id'       => $agency->id,
                    'settings'        => $block ? json_encode([
                        ['layout_settings' => $layout_settings], ['style_settings' => $style_settings]
                    ]) : null,
                ];
            }

            $page->userPageBlocks()->createMany($userPageBlocksData);
        }
    }

    public static function createItineraryInfo($agency): void
    {
        $itineryInfos = [
            ['name' => 'Trek Distance', "icon" => "person-hiking", 'slug' => 'trek-distance', 'status' => false, 'is_deletable' => false],
            ['name' => 'Highest Altitude', "icon" => "mountain-sun", 'slug' => 'highest-altitude', 'status' => false, 'is_deletable' => false],
            ['name' => 'Trek Duration', "icon" => "hourglass", 'slug' => 'trek-duration', 'status' => false, 'is_deletable' => false],
            ['name' => 'Transporation', "icon" => "bus-simple", 'slug' => 'transporation', 'status' => false, 'is_deletable' => false],
        ];
        foreach ($itineryInfos as $config) {
            ItineraryInfo::updateOrCreate(['slug' => $config['slug'], 'agency_id' => $agency->id], $config);
        }
        AltitudeChartConfig::updateOrCreate(['agency_id' => $agency->id], ['is_enabled' => false, 'title' => 'Altitude Chart', 'description' => 'Configure the settings for the Altitude chart for your tours.', 'position' => 'above-itinerary', 'theme_color' => 'rgba(1, 139, 255, 1)', 'altitude_unit' => 'meter']);
    }
    public static function createPriceCategory($user, $agency){
        if ($user->user_type === UserType::TRAVELADMIN->value) {
            $categories = ['Adult', 'Child'];
            foreach ($categories as $category) {
                TripPriceCategory::updateOrCreate(['agency_id' => $agency->id, 'slug' => strtolower($category)],[
                    'user_id'             => $user->id,
                    'label'               => $category,
                    'is_default'          => $category === 'Adult',
                    'is_system_populated' => 1,
                    'status'              => $category === 'Adult' ? 1 : 0,
                ]);
            }
        }
    }

    public static function createTourTab($agency): void
    {
        $tabs = [
            [
                'name' => 'Overview',
                'slug' => 'overview',
                'target_id' => 'overview',
                'status' => true,
                'order' => 1,
                'is_default' => true,
            ],
            [
                'name' => 'Itinerary', 
                'slug' => 'itinerary',
                'target_id' => 'itinerary',
                'status' => true,
                'order' => 2,
                'is_default' => true,
            ],
            [
                'name' => 'Cost',
                'slug' => 'cost',
                'target_id' => 'includeExclude', 
                'status' => true,
                'order' => 3,
                'is_default' => true,
            ],
            [
                'name' => 'Packages',
                'slug' => 'packages',
                'target_id' => 'packages',
                'status' => true,
                'order' => 4,
                'is_default' => true,
            ],
            [
                'name' => 'Booking',
                'slug' => 'booking',
                'target_id' => 'availability',
                'status' => true,
                'order' => 5,
                'is_default' => true,
            ],
            [
                'name' => 'Map',
                'slug' => 'map',
                'target_id' => 'map',
                'status' => true,
                'order' => 6,
                'is_default' => true,
            ],
            [
                'name' => 'Reviews',
                'slug' => 'reviews',
                'target_id' => 'reviews',
                'status' => true,
                'order' => 7,
                'is_default' => true,
            ],
            [
                'name' => 'FAQs',
                'slug' => 'faqs',
                'target_id' => 'faq',
                'status' => true,
                'order' => 8,
                'is_default' => true,
            ],
            [
                'name' => 'Others',
                'slug' => 'other',
                'target_id' => 'other_infos',
                'status' => true,
                'order' => 9,
                'is_default' => true,
            ]
        ];
        foreach ($tabs as $tab) {
            TourTabs::updateOrCreate(
                [
                    'agency_id' => $agency->id,
                    'slug' => $tab['slug'],
                ],
                [
                    'name' => $tab['name'],
                    'target_id' => $tab['target_id'],
                    'status' => $tab['status'],
                    'order' => $tab['order'],
                    'is_default' => $tab['is_default'],
                ]
            );
        }
    }

    public static function createAgencyCurrencySetting($agency){
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        if (!$agencyCurrency) {
            $agencyCurrency = new AgencyCurrencySetting();
            $agencyCurrency->agency_id = $agency->id;
            $agencyCurrency->currency_id = 149; // USD
            $agencyCurrency->display_format = '{currency_code} {currency_symbol}{amount}';
            $agencyCurrency->save();
        }
    }

    public static function createCheckoutFormBuilder($agency){
        $formFields = [
            'lead_traveller' => self::getLeadTravelerFormFields(),
            'additional_traveller' => self::getAdditionalTravelerFormFields()
        ];
        self::createFeature($agency->id, $agency->user_id);
        foreach ($formFields as $type => $fields) {
            self::createOrUpdateForm($agency->id, $type, $fields);
        }
    }

    public static function getLeadTravelerFormFields(): array
    {
        $id = self::generateRandomId();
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
                                "placeholder" => "1234567890",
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

    public static function getAdditionalTravelerFormFields(): array
    {
        $id = self::generateRandomId();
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

    public static function createFeature(int $agencyId, int $userId): void
    {
        if (!Feature::where('agency_id', $agencyId)->exists()) {
            Feature::create([
                'agency_id' => $agencyId,
                'user_id' => $userId,
                'custom_checkout' => true
            ]);
        }
    }

    public static function createOrUpdateForm(int $agencyId, string $type, array $formFields): void
    {
        $status = $type == 'additional_traveller' ? true : false;
        CheckoutFormTraveler::updateOrCreate(
            ['agency_id' => $agencyId, 'type' => $type],
            ['form_fields' => $formFields, 'status' => $status]
        );
    }

    public static function generateRandomId(): int
    {
        return (int) (microtime(true) * 10000);
    }
}