<?php

namespace Tests\Feature;

use App\Models\JobPosting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobsPageTest extends TestCase
{
    use RefreshDatabase;

    private function job(array $attributes = []): JobPosting
    {
        return JobPosting::create(array_merge([
            'title' => 'Bus Driver',
            'department' => 'Transport Operations',
            'location' => 'Monrovia',
            'employment_type' => 'full_time',
            'description' => 'Help passengers travel safely.',
            'requirements' => "Valid licence\nDriving experience",
            'salary_range' => 'USD 200–500 per month',
            'is_active' => true,
        ], $attributes));
    }

    public function test_jobs_page_displays_open_roles_and_application_details(): void
    {
        $job = $this->job();
        $this->job(['title' => 'Closed role', 'closes_at' => now()->subDay()]);
        $this->job(['title' => 'Inactive role', 'is_active' => false]);

        $this->get(route('jobs'))->assertOk()
            ->assertSee('1 open position')
            ->assertSee('Bus Driver')
            ->assertSee('Transport Operations')
            ->assertSee('Monrovia')
            ->assertSee('USD 200–500 per month')
            ->assertSee('Valid licence')
            ->assertSee('Driving experience')
            ->assertSee(route('jobs.apply', $job))
            ->assertSee('name="cv"', false)
            ->assertDontSee('Closed role')
            ->assertDontSee('Inactive role');
    }

    public function test_jobs_page_shows_empty_state_when_there_are_no_open_positions(): void
    {
        $this->get(route('jobs'))->assertOk()
            ->assertSee('0 open positions')
            ->assertSee('There are no open positions at the moment.');
    }

    public function test_long_postings_show_a_preview_and_keep_the_full_details_in_a_closed_disclosure(): void
    {
        $description = str_repeat('A', 200) . ' end of description';
        $this->job(['description' => $description]);

        $page = $this->get(route('jobs'))->assertOk()
            ->assertSee('Read more')
            ->assertSee(str_repeat('A', 180) . '...')
            ->assertSee($description);

        $this->assertMatchesRegularExpression(
            '/<details class="jobs-list__expand"\s*>.*?<summary class="jobs-list__summary">.*?Read more.*?<\/summary>.*?end of description/s',
            $page->getContent()
        );
    }

    public function test_validation_errors_and_confirmation_remain_with_the_relevant_job(): void
    {
        $job = $this->job();
        $other = $this->job(['title' => 'Mechanic']);

        $this->from(route('jobs'))->post(route('jobs.apply', $job), [
            'job_posting_id' => $job->id,
            'name' => 'Test Applicant',
            'email' => 'invalid',
        ])->assertRedirect(route('jobs'))->assertSessionHasErrors(['email', 'cv']);

        $page = $this->get(route('jobs'))->assertOk()
            ->assertSee('value="Test Applicant"', false)
            ->assertSee('open data-jobs-scroll', false);
        $this->assertSame(1, substr_count($page->getContent(), 'open data-jobs-scroll'));
        $this->assertMatchesRegularExpression(
            '/id="job-' . $job->id . '".*?<details class="jobs-list__expand"\s+open\s*>/s',
            $page->getContent()
        );

        $confirmation = $this->withSession(['jobs_application_success' => $other->id])
            ->get(route('jobs'))->assertOk()
            ->assertSee('your application for Mechanic has been received')
            ->assertDontSee('your application for Bus Driver has been received');
        $this->assertMatchesRegularExpression(
            '/id="job-' . $other->id . '".*?<details class="jobs-list__expand"\s+open\s*>/s',
            $confirmation->getContent()
        );
    }
}
