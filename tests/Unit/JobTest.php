<?php

use App\Models\Job;
use App\Models\Employer;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobTest extends TestCase
{
    use RefreshDatabase;
    /** @test */
    public function a_job_can_be_published()
    {
        // Arrange, Act, Assert
        $job = Job::factory()->make(['is_published' => false]);
        $job->publish();
        $this->assertTrue($job->is_published);
    }

    /** @test */
    public function a_job_has_a_title()
    {
        // Arrange, Act, Assert
        $job = Job::factory()->make(['title' => 'Software Engineer']);
        $this->assertNotEmpty($job->title);
    }

    /** @test */
    public function a_job_belongs_to_an_employer()
    {
        // Arrange, Act, Assert
        $employer = Employer::factory()->create();
        $job = Job::factory()->for($employer)->make();
        $this->assertEquals($employer->id, $job->employer->id);
    }

}

