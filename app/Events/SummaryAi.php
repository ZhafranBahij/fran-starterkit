<?php

namespace App\Events;

use App\Models\IncomingLetter;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use Prism\Prism\Prism;
use Prism\Prism\Enums\Provider;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\Support\Document;

class SummaryAi
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function handle(IncomingLetter $incomingLetter)
    {
        $file_location = $this->findFileLocation($incomingLetter);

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

        $summary = $this->summaryStringtoJson($summary);

        return $summary;
    }

    private function prompt(): string
    {
        $prompt_text = "
            ### System
            Analyze the mail or letter. Create a summary of the document. And yeah, summary it with Indonesia language.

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

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }

    private function findFileLocation(IncomingLetter $incomingLetter): string
    {
        $media = $incomingLetter->getFirstMedia();

        return 'storage/' . strtolower(str_replace('App\\Models\\', '', $media->model_type)) . '/' . $media->file_name;
    }

    private function summaryStringtoJson(string $summary): array
    {
        $summary = str_replace("```json", ' ', $summary);
        $summary = str_replace("```", ' ', $summary);

        // string to json
        return json_decode($summary, true);
    }
}
