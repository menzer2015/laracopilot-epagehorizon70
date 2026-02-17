<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class LandingController extends Controller
{
    public function index()
    {
        $services = [
            [
                'icon' => '🔧',
                'title' => 'Website Fixes & Updates',
                'description' => 'Quick fixes for broken links, bugs, and outdated content. We get your site working perfectly again.',
                'price' => 'From £50'
            ],
            [
                'icon' => '🚀',
                'title' => 'Website Development',
                'description' => 'Custom websites built to your exact needs. Professional, fast, and mobile-friendly.',
                'price' => 'From £500'
            ],
            [
                'icon' => '🛡️',
                'title' => 'Hosting & Maintenance',
                'description' => 'Reliable UK hosting with daily backups, security monitoring, and unlimited updates.',
                'price' => 'From £25/month'
            ],
            [
                'icon' => '⚡',
                'title' => 'Emergency Support',
                'description' => 'Website down? We respond fast. Same-day emergency fixes to get you back online.',
                'price' => 'From £75'
            ],
            [
                'icon' => '📈',
                'title' => 'SEO Optimization',
                'description' => 'Get found on Google. We optimize your website for better rankings and more visitors.',
                'price' => 'From £150'
            ],
            [
                'icon' => '🎨',
                'title' => 'Website Redesign',
                'description' => 'Modern redesigns that convert visitors into customers. Professional design that works.',
                'price' => 'From £800'
            ]
        ];

        $testimonials = [
            [
                'name' => 'Sarah Mitchell',
                'business' => 'Mitchell & Co Solicitors, London',
                'rating' => 5,
                'text' => 'AfterWebDev rescued our outdated website in just 3 days. Professional service, fair pricing, and they explained everything clearly. Highly recommended.'
            ],
            [
                'name' => 'James Thompson',
                'business' => 'Thompson Plumbing, Manchester',
                'rating' => 5,
                'text' => 'Brilliant support team. They host our site, handle all updates, and respond within hours whenever we need help. Worth every penny.'
            ],
            [
                'name' => 'Emma Roberts',
                'business' => 'Roberts Boutique, Bristol',
                'rating' => 5,
                'text' => 'Built our entire e-commerce site from scratch. Sales have doubled since launch. The team really understands small business needs.'
            ]
        ];

        $faqs = [
            [
                'question' => 'How quickly can you fix my website?',
                'answer' => 'Most fixes are completed within 24-48 hours. Emergency issues are handled same-day. We respond to all enquiries within 2 hours during business hours.'
            ],
            [
                'question' => 'Do you work with all website platforms?',
                'answer' => 'Yes. We support WordPress, Shopify, Wix, custom-built sites, and everything in between. No matter what platform you use, we can help.'
            ],
            [
                'question' => 'What\'s included in your hosting packages?',
                'answer' => 'UK-based servers, daily backups, SSL certificates, security monitoring, unlimited content updates, and priority email support. All for one monthly fee.'
            ],
            [
                'question' => 'Can I get a fixed-price quote?',
                'answer' => 'Absolutely. We provide clear, no-surprise quotes before starting any work. You\'ll know exactly what you\'re paying upfront.'
            ],
            [
                'question' => 'Do you offer ongoing support contracts?',
                'answer' => 'Yes. We offer flexible monthly support packages starting from £25/month. Perfect for businesses that need regular help and peace of mind.'
            ],
            [
                'question' => 'Are you based in the UK?',
                'answer' => 'Yes. We\'re a UK-based team, we understand UK business needs, and we work in your timezone. No language barriers or time delays.'
            ]
        ];

        return view('landing', compact('services', 'testimonials', 'faqs'));
    }
}