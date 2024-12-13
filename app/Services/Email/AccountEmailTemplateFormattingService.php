<?php

namespace App\Services\Email;

use App\Models\EmailSequenceEmail;
use DOMDocument;

class AccountEmailTemplateFormattingService
{
    /**
     * Retrieves the email template by slug and agency ID.
     *
     * @param string $slug
     * @param string|null $agencyId
     * @return EmailSequenceEmail|null
     */
    public function getTemplate(string $slug, ?string $agencyId = null): ?EmailSequenceEmail
    {
        // Set the agency ID if not provided
        $agencyId = $agencyId ?? userAgency('id');

        // Fetch the email template for the given slug and agency ID
        return EmailSequenceEmail::with([
            'agency' => function ($query) {
                $query->select('id', 'title');
            }
        ])
            ->select(
                'agency_id',
                'type',
                'name',
                'slug',
                'subject',
                'body',
                'trigger_timing',
                'trigger_duration',
                'trigger_unit'
            )
            ->where([
                'slug' => $slug,
                'agency_id' => $agencyId,
                'is_active' => true
            ])
            ->first();
    }

    /**
     * Replaces email keywords in subject and body with notifiable data.
     *
     * @param EmailSequenceEmail $emailTemplate
     * @param mixed $notifiable
     * @param string $url
     * @return array
     */
    public function replaceEmailKeyWords(EmailSequenceEmail $emailTemplate, $notifiable, string $url = ''): array
    {
        // Explode the customer name into first and last names
        $nameExplode = explode(' ', $notifiable['name']);

        // Map placeholders to their replacements
        $placeholders = $this->getPlaceholders($emailTemplate, $nameExplode, $notifiable);

        // Replace placeholders in the subject and body
        $formattedSubject = str_ireplace(array_keys($placeholders), array_values($placeholders), $emailTemplate->subject);
        $formattedBody = str_ireplace(array_keys($placeholders), array_values($placeholders), $emailTemplate->body);

        // Format the body with additional styling
        $formattedBody = $this->formatEmailBody($formattedBody, $url);

        return [
            'formattedSubject' => $formattedSubject,
            'formattedBody' => $formattedBody
        ];
    }

    /**
     * Creates an associative array of placeholders and their replacements.
     *
     * @param EmailSequenceEmail $emailTemplate
     * @param array $nameExplode
     * @param mixed $notifiable
     * @return array
     */
    private function getPlaceholders(EmailSequenceEmail $emailTemplate, array $nameExplode, $notifiable): array
    {
        return [
            '{company_name}' => $emailTemplate->agency->title,
            '{customer_first_name}' => $nameExplode[0],
            '{customer_full_name}' => $notifiable['name'],
            '{customer_last_name}' => $nameExplode[count($nameExplode) - 1],
        ];
    }

    /**
     * Formats the email body, adjusting links and applying consistent styling.
     *
     * @param string $emailBody
     * @param string $url
     * @return string
     */
    private function formatEmailBody(string $emailBody, string $url): string
    {
        // Standard replacements for line breaks and paragraph styling
        $emailBody = $this->applyStandardReplacements($emailBody);

        // Update links with custom styles
        $emailBody = $this->replaceLinks($emailBody, $url);

        // Manipulate the HTML structure using DOMDocument
        return $this->adjustEmailBodyHTML($emailBody);
    }

    /**
     * Apply standard replacements to email body content (line breaks, paragraph margins).
     *
     * @param string $emailBody
     * @return string
     */
    private function applyStandardReplacements(string $emailBody): string
    {
        // Remove empty <p><br></p> tags
        $emailBody = str_ireplace("<p><br></p>", "", $emailBody);

        // Apply consistent margin to <p> tags
        return str_ireplace("<p>", "<p class='mt-4 mb-0 pb-0'>", $emailBody);
    }

    /**
     * Replace links in the email body with custom styles.
     *
     * @param string $emailBody
     * @param string $url
     * @return string
     */
    private function replaceLinks(string $emailBody, string $url): string
    {
        $linkReplacement = "<a href='$url' class='font-semibold block text-[rgb(var(--primary-color-100))]' target='_blank' rel='noopener'>";
        $emailBody = str_ireplace(['<a href="">', "<a href=''>"], $linkReplacement, $emailBody);
        return str_ireplace("<a ", "<a title='$url' ", $emailBody);
    }

    /**
     * Adjust the HTML of the email body, including paragraph styling and wrapping content.
     *
     * @param string $emailBody
     * @return string
     */
    private function adjustEmailBodyHTML(string $emailBody): string
    {
        // Use DOMDocument to manipulate the HTML content
        $dom = new DOMDocument();
        libxml_use_internal_errors(true); // Suppress warnings for invalid HTML
        $dom->loadHTML('<?xml encoding="UTF-8">' . $emailBody); // Load with UTF-8 encoding
        libxml_clear_errors();

        // Adjust the margin of <p> tags
        $this->adjustParagraphMargins($dom);

        // Get the modified body HTML
        $body = $dom->getElementsByTagName('body')->item(0);
        $body = $body ? $dom->saveHTML($body) : $emailBody;

        // Wrap the body in a styled container
        $body = str_ireplace("<body>", '<div class="p-8 bg-white border-base-30 rounded-lg">', $body);
        return str_ireplace("</body>", '</div>', $body);
    }

    /**
     * Adjusts margins for the last and second-last <p> elements in the DOM.
     *
     * @param DOMDocument $dom
     * @return void
     */
    private function adjustParagraphMargins(DOMDocument $dom): void
    {
        $paragraphs = $dom->getElementsByTagName('p');
        $totalParagraphs = $paragraphs->length;

        if ($totalParagraphs > 0) {
            $this->applyMarginStyle($paragraphs->item($totalParagraphs - 1), 'margin-top: 0;');
        }

        if ($totalParagraphs > 1) {
            $this->applyMarginStyle($paragraphs->item($totalParagraphs - 2), 'margin-bottom: 0;');
        }
    }

    /**
     * Apply a margin style to a <p> element.
     *
     * @param DOMElement $element
     * @param string $style
     * @return void
     */
    private function applyMarginStyle($element, string $style): void
    {
        if ($element) {
            $existingStyle = $element->getAttribute('style');
            $element->setAttribute('style', trim($existingStyle . ' ' . $style));
        }
    }
}
