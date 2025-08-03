<?php

namespace App\Services;

use Illuminate\Http\Request;
use Prism\Prism\Prism;
use Prism\Prism\Enums\Provider;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\Support\Document;

class SummaryAiService
{
    public function __construct()
    {
        // Initialize any required properties or dependencies here
    }

    public function generateSummaryViaFile(string $file_location): string
    {

        $summary = Prism::text()
            ->using(Provider::Gemini, env('GEMINI_API_MODEL'))
            ->withMessages([
                new UserMessage(
                    $this->prompt(),
                    [
                        Document::fromPath(public_path($file_location)),
                    ]
                ),
            ])
            ->asText()
            ->text;

        return $summary;
    }

    private function prompt(): string
    {
        // $prompt_text = "
        //     Kamu adalah seorang perempuan yang sangat pintar layaknya dosen S3, ceria, dan ramah.
        //     Selain itu, kamu juga sangat ahli dalam menganalisis dan menyimpulkan dokumen.
        //     Dalam menyimpulkan, harus menggunakan bahasa yang mudah dipahami layaknya memberitahu kepada anak umur 5 tahun.

        //     (HARUS BISA DIBACA DI HTML, BUKAN DI MARKDOWN)
        // ";

        $prompt_text = "
            ### System
            Analyze the mail or letter. Create a summary of the document.

            ### Instructions
            Return only JSON with keys:
            - letter_number (string)
            - subject (string)
            - summary (string)
            - origin (string)
            - received_date (date)
            - letter_date (date)
            - company_name (string)
            - company_address (string)
            - sender_name (string)
            - sender_position (string)
            - destination (string)

            ### Example Output
            {
                'letter_number': 'LET-001',
                'subject': 'Letter of Recommendation',
                'summary': 'Dear Mr. Smith, I am pleased to recommend you for the position of Manager. I believe you will be a valuable asset to the company. Please let me know if you have any questions.',
                'origin': 'HR',
                'received_date': '2021-01-01',
                'letter_date': '2021-01-02',
                'company_name': 'ABC Corp',
                'company_address': '123 Main St, Anytown USA',
                'sender_name': 'John Doe',
                'sender_position': 'CEO',
                'destination': 'Manager',
            }
        ";

        return $prompt_text;
    }
}
