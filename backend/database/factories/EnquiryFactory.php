<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enquiry>
 */
class EnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement([
            Enquiry::STATUS_NEW,
            Enquiry::STATUS_IN_PROGRESS,
            Enquiry::STATUS_CLOSED,
        ]);

        $firstViewedAt = $status !== Enquiry::STATUS_NEW ? $this->faker->dateTimeBetween('-2 weeks', 'now') : null;
        $closedAt = $status === Enquiry::STATUS_CLOSED ? $this->faker->dateTimeBetween($firstViewedAt ?? '-1 week', 'now') : null;

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->optional()->e164PhoneNumber(),
            'company' => $this->faker->optional()->company(),
            'product_id' => null,
            'message' => $this->faker->sentences(2, true),
            'status' => $status,
            'first_viewed_at' => $firstViewedAt,
            'closed_at' => $closedAt,
            'last_reminder_sent_at' => $status === Enquiry::STATUS_NEW ? null : $closedAt,
        ];
    }
}
