<?php

namespace App\Http\Controllers;

class PortalSectionController extends Controller
{
    public function siteProducts()
    {
        return view('sections.placeholder', [
            'title' => 'Site Products',
            'description' => 'Product listings and purchase options will be available here soon.',
            'icon' => '🛍️',
        ]);
    }

    public function surveys()
    {
        return view('sections.placeholder', [
            'title' => 'Surveys',
            'description' => 'Survey opportunities and completion details will be available here soon.',
            'icon' => '📋',
        ]);
    }

    public function aiTraining()
    {
        return view('sections.placeholder', [
            'title' => 'AI Training',
            'description' => 'AI training tasks and learning opportunities will be available here soon.',
            'icon' => '🤖',
        ]);
    }
}
