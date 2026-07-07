<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoutesTest extends TestCase
{
    /**
     * Test welcome page loads
     */
    public function test_welcome_page(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertViewIs('welcome');
    }

    /**
     * Test calculator step 1 page
     */
    public function test_calculator_step1_page(): void
    {
        $response = $this->get('/calculator/step/1');
        $response->assertOk();
        $response->assertViewIs('calculator.step1');
    }

    /**
     * Test about page
     */
    public function test_about_page(): void
    {
        $response = $this->get('/about');
        $response->assertOk();
        $response->assertViewIs('about');
    }

    /**
     * Test sources page
     */
    public function test_sources_page(): void
    {
        $response = $this->get('/sources');
        $response->assertOk();
        $response->assertViewIs('sources');
    }

    /**
     * Test FAQ page
     */
    public function test_faq_page(): void
    {
        $response = $this->get('/faq');
        $response->assertOk();
        $response->assertViewIs('faq');
    }

    /**
     * Test methodology page
     */
    public function test_methodology_page(): void
    {
        $response = $this->get('/methodology');
        $response->assertOk();
        $response->assertViewIs('methodology');
    }

    /**
     * Test non-existent route returns 404
     */
    public function test_404_not_found(): void
    {
        $response = $this->get('/non-existent-page');
        $response->assertNotFound();
    }

    /**
     * Test step1 form validation
     */
    public function test_step1_form_validation(): void
    {
        $response = $this->post('/calculator/step/1', [
            'age' => '', // Missing required
            'gender' => 'male',
            'country' => 'RUS'
        ]);

        $response->assertSessionHasErrors(['age']);
    }

    /**
     * Test step1 with invalid age
     */
    public function test_step1_invalid_age(): void
    {
        $response = $this->post('/calculator/step/1', [
            'age' => 200,
            'gender' => 'male',
            'country' => 'RUS'
        ]);

        $response->assertSessionHasErrors(['age']);
    }

    /**
     * Test step1 successful submission
     */
    public function test_step1_successful_submission(): void
    {
        $response = $this->post('/calculator/step/1', [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS'
        ]);

        $response->assertRedirect('/calculator/step/2');
    }
}
