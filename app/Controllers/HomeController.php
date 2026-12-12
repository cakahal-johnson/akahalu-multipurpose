<?php

declare(strict_types=1);

namespace App\Controllers;

final class HomeController
{
    public function index(): void
    {
        $projects = [
            [
                'number' => '01',
                'category' => 'Web Development',
                'title' => 'Global View Hotel',
                'description' => 'A hotel booking and management experience focused on clear journeys, reservations and payments.',
                'tags' => ['PHP', 'MySQL', 'JavaScript'],
                'icon' => 'hotel',
            ],
            [
                'number' => '02',
                'category' => 'Mobile Development',
                'title' => 'Portfolio Mobile App',
                'description' => 'A modern mobile companion that brings professional work and project information together.',
                'tags' => ['Kotlin', 'Compose', 'Ktor'],
                'icon' => 'smartphone',
            ],
            [
                'number' => '03',
                'category' => 'Digital Products',
                'title' => 'Utility Applications',
                'description' => 'Practical digital tools designed to make everyday tasks simpler and more accessible.',
                'tags' => ['Product Design', 'APIs', 'Automation'],
                'icon' => 'layers',
            ],
        ];

        $services = [
            ['icon' => 'code-2', 'title' => 'Web Development', 'text' => 'Responsive websites, portals and custom PHP applications.'],
            ['icon' => 'smartphone', 'title' => 'Mobile Applications', 'text' => 'Thoughtful Android experiences and connected applications.'],
            ['icon' => 'network', 'title' => 'IT & Telecom Solutions', 'text' => 'Practical technology support, integration and infrastructure solutions.'],
            ['icon' => 'lightbulb', 'title' => 'Digital Consulting', 'text' => 'From early product ideas to implementation and continuous improvement.'],
        ];

        require dirname(__DIR__, 2) . '/resources/views/home/index.php';
    }
}
