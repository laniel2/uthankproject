<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_redirects_to_the_loan_directory(): void
    {
        $this->get(route('home'))
            ->assertRedirect(route('loans.index'));
    }
}
