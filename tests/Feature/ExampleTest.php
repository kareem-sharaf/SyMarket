<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Home page redirects to login for unauthenticated users
        // الصفحة الرئيسية تعيد التوجيه لتسجيل الدخول للمستخدمين غير المصادق عليهم
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
