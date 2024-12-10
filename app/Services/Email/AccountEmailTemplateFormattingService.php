<?php

namespace App\Services\Email;

use App\Models\EmailSequenceEmail;

class AccountEmailTemplateFormattingService
{
    /**
     * Retrieves the email template by slug and agency ID.
     *
     * @param string $slug
     * @param string|null $agencyId
     * @return EmailSequenceEmail|null
     */
    public function getTemplate(string $slug, ?string $agencyId = null)
    {
        $agencyId = $agencyId ?? userAgency('id');

        return EmailSequenceEmail::with([
            'agency' => function ($query) {
                $query->select('id', 'title');
            }
        ])->select(
            'agency_id',
            'type',
            'name',
            'slug',
            'subject',
            'body',
            'trigger_timing',
            'trigger_duration',
            'trigger_unit'
        )->where([
            'slug' => $slug,
            'agency_id' => $agencyId,
            'is_active' => true
        ])->first();
    }

    /**
     * Formats the email subject with placeholders replaced by notifiable data.
     *
     * @param EmailSequenceEmail $emailTemplate
     * @param mixed $notifiable
     * @param string $url
     * @return array
     */
    public function replaceEmailKeyWords(EmailSequenceEmail $emailTemplate, $notifiable, $url = '')
    {
        $nameExplode = explode(' ', $notifiable['name']);
        $fillUpTable = [
            '{company_name}' => $emailTemplate->agency->title,
            '{customer_first_name}' => $nameExplode[0],
            '{customer_full_name}' => $notifiable['name'],
            '{customer_last_name}' => $nameExplode[count($nameExplode) - 1],
        ];
        $keyWordsArray = [
            '{company_name}',
            '{customer_first_name}',
            '{customer_full_name}',
            '{customer_last_name}'
        ];
        $formattedSubject = str_replace(
            $keyWordsArray,
            $fillUpTable,
            $emailTemplate->subject
        );
        $formattedBody = str_replace(
            $keyWordsArray,
            $fillUpTable,
            $emailTemplate->body
        );

        // Clean and style email body
        $formattedBody = $this->formatEmailBody($formattedBody, $url);

        return ["formattedSubject" => $formattedSubject, "formattedBody" => $formattedBody];
    }

    /**
     * Formats the email body, applying consistent styles and adjusting paragraph margins.
     *
     * @param string $emailBody
     * @param string $url
     * @return string
     */
    private function formatEmailBody(string $emailBody, string $url): string
    {
        // Standard replacements
        $emailBody = str_ireplace("<p><br></p>", "", $emailBody);
        $emailBody = str_ireplace(
            "<p>",
            "<p class='mt-4 mb-0 pb-0'>",
            $emailBody
        );
        $emailBody = str_ireplace(
            '<a href="">',
            "<a href='$url' class='font-semibold block text-[rgb(var(--primary-color-100))]' target='_blank' rel='noopener'>",
            $emailBody
        );

        // Use DOMDocument to manipulate <p> elements
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true); // Suppress warnings for invalid HTML
        $dom->loadHTML('<?xml encoding="UTF-8">' . $emailBody); // Load with UTF-8 encoding
        libxml_clear_errors();

        // Adjust margins for <p> elements
        $this->adjustParagraphMargins($dom);

        // Save and return the modified HTML
        $body = $dom->getElementsByTagName('body')->item(0);
        return $body ? $dom->saveHTML($body) : $emailBody;
    }

    /**
     * Adjusts margins for the last and second-last <p> elements in the DOM.
     *
     * @param \DOMDocument $dom
     * @return void
     */
    private function adjustParagraphMargins(\DOMDocument $dom): void
    {
        $paragraphs = $dom->getElementsByTagName('p');
        $totalParagraphs = $paragraphs->length;

        if ($totalParagraphs > 0) {
            // Apply styles to the last <p> element
            $lastP = $paragraphs->item($totalParagraphs - 1);
            if ($lastP) {
                $lastP->setAttribute('style', $this->appendStyle($lastP, 'margin-top: 0;'));
            }
        }

        if ($totalParagraphs > 1) {
            // Apply styles to the second-last <p> element
            $secondLastP = $paragraphs->item($totalParagraphs - 2);
            if ($secondLastP) {
                $secondLastP->setAttribute('style', $this->appendStyle($secondLastP, 'margin-bottom: 0;'));
            }
        }
    }

    /**
     * Appends a new style to an existing style attribute of an element.
     *
     * @param \DOMElement $element
     * @param string $newStyle
     * @return string
     */
    private function appendStyle(\DOMElement $element, string $newStyle): string
    {
        $existingStyle = $element->getAttribute('style');
        return trim($existingStyle . ' ' . $newStyle);
    }
}
