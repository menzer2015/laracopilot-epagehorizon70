<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterWebDev - Website Support & Development You Can Trust</title>
    <meta name="description" content="Professional web support for UK businesses. Fast fixes, hosting, maintenance and development. Get expert help today.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0096FF',
                        accent: '#FFA500',
                        alert: '#FF0000',
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-hero {
            background: linear-gradient(135deg, #0096FF 0%, #0077CC 100%);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .service-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .service-card:hover {
            border-color: #0096FF;
            transform: translateY(-4px);
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        .star-rating {
            color: #FFA500;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white font-bold text-xl">A</div>
                    <span class="text-2xl font-bold text-gray-900">AfterWebDev</span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#services" class="text-gray-700 hover:text-primary transition-colors">Services</a>
                    <a href="#how-it-works" class="text-gray-700 hover:text-primary transition-colors">How It Works</a>
                    <a href="#testimonials" class="text-gray-700 hover:text-primary transition-colors">Reviews</a>
                    <a href="#pricing" class="text-gray-700 hover:text-primary transition-colors">Pricing</a>
                    <a href="#contact" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition-all">Get Started</a>
                </div>
                <button class="md:hidden text-gray-700" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-2">
                <a href="#services" class="block text-gray-700 hover:text-primary py-2">Services</a>
                <a href="#how-it-works" class="block text-gray-700 hover:text-primary py-2">How It Works</a>
                <a href="#testimonials" class="block text-gray-700 hover:text-primary py-2">Reviews</a>
                <a href="#pricing" class="block text-gray-700 hover:text-primary py-2">Pricing</a>
                <a href="#contact" class="block bg-primary text-white px-6 py-2 rounded-lg text-center">Get Started</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="gradient-hero text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="animate-fade-in-up">
                    <div class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                        <span class="text-sm font-semibold">🇬🇧 UK-Based Professional Web Support</span>
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">Website Support & Development You Can Trust</h1>
                    <p class="text-xl lg:text-2xl mb-8 text-blue-100">Professional web help for UK businesses – fixes, updates, hosting, and full development support.</p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#contact" class="bg-white text-primary px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all text-center shadow-lg hover-lift">Get a Free Quote</a>
                        <a href="#services" class="bg-accent text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-orange-600 transition-all text-center shadow-lg hover-lift">View Our Services</a>
                    </div>
                    <div class="mt-8 flex items-center space-x-6">
                        <div>
                            <div class="text-3xl font-bold">500+</div>
                            <div class="text-sm text-blue-100">Happy Clients</div>
                        </div>
                        <div class="w-px h-12 bg-white/30"></div>
                        <div>
                            <div class="text-3xl font-bold">2hr</div>
                            <div class="text-sm text-blue-100">Response Time</div>
                        </div>
                        <div class="w-px h-12 bg-white/30"></div>
                        <div>
                            <div class="flex items-center">
                                <span class="text-3xl font-bold mr-2">4.9</span>
                                <div class="star-rating text-xl">★★★★★</div>
                            </div>
                            <div class="text-sm text-blue-100">Google Reviews</div>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <div class="bg-white rounded-2xl shadow-2xl p-8">
                        <div class="text-gray-900 mb-6">
                            <h3 class="text-2xl font-bold mb-2">Quick Quote Form</h3>
                            <p class="text-gray-600">Get your free quote in minutes</p>
                        </div>
                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="name" placeholder="Your Name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-gray-900">
                            <input type="email" name="email" placeholder="Email Address" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-gray-900">
                            <input type="tel" name="phone" placeholder="Phone Number (Optional)" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-gray-900">
                            <select name="service" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-gray-900">
                                <option value="">Select Service Needed</option>
                                <option value="fixes">Website Fixes</option>
                                <option value="development">New Development</option>
                                <option value="hosting">Hosting & Maintenance</option>
                                <option value="emergency">Emergency Support</option>
                                <option value="seo">SEO Services</option>
                                <option value="redesign">Website Redesign</option>
                            </select>
                            <textarea name="message" placeholder="Tell us about your project" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-gray-900"></textarea>
                            <button type="submit" class="w-full bg-primary text-white px-6 py-4 rounded-lg font-bold text-lg hover:bg-blue-600 transition-all shadow-lg">Get Your Free Quote →</button>
                        </form>
                        <p class="text-xs text-gray-500 text-center mt-4">We respond within 2 hours during business hours</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 max-w-7xl mx-auto mt-8">
        <div class="flex items-center">
            <div class="text-green-700 font-semibold">{{ session('success') }}</div>
        </div>
    </div>
    @endif

    <!-- Trust Badges -->
    <section class="bg-gray-50 py-12 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center text-center">
                <div>
                    <div class="text-3xl mb-2">🇬🇧</div>
                    <div class="font-semibold text-gray-900">UK-Based Team</div>
                    <div class="text-sm text-gray-600">Local support you can trust</div>
                </div>
                <div>
                    <div class="text-3xl mb-2">⚡</div>
                    <div class="font-semibold text-gray-900">Fast Response</div>
                    <div class="text-sm text-gray-600">2-hour reply guarantee</div>
                </div>
                <div>
                    <div class="text-3xl mb-2">💰</div>
                    <div class="font-semibold text-gray-900">Clear Pricing</div>
                    <div class="text-sm text-gray-600">No hidden costs</div>
                </div>
                <div>
                    <div class="text-3xl mb-2">🛡️</div>
                    <div class="font-semibold text-gray-900">Fully Insured</div>
                    <div class="text-sm text-gray-600">Professional indemnity cover</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Professional Web Services</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Everything your business needs to succeed online. From quick fixes to complete website builds.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="bg-white rounded-xl shadow-lg p-8 service-card">
                    <div class="text-5xl mb-4">{{ $service['icon'] }}</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $service['title'] }}</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">{{ $service['description'] }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-primary font-bold text-xl">{{ $service['price'] }}</span>
                        <a href="#contact" class="text-primary hover:text-blue-600 font-semibold">Get Quote →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">How It Works</h2>
                <p class="text-xl text-gray-600">Getting professional web support is simple</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6 shadow-lg">1</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Tell Us What You Need</h3>
                    <p class="text-gray-600">Fill in our quick quote form or give us a call. Describe your website issue or project.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6 shadow-lg">2</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Get Your Free Quote</h3>
                    <p class="text-gray-600">We'll review your requirements and send you a clear, fixed-price quote within 2 hours.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6 shadow-lg">3</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">We Get To Work</h3>
                    <p class="text-gray-600">Once approved, our team starts immediately. You'll get regular updates on progress.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-accent text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6 shadow-lg">4</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Launch & Support</h3>
                    <p class="text-gray-600">We launch your site or fix, then provide ongoing support to keep everything running smoothly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">What Our Clients Say</h2>
                <p class="text-xl text-gray-600">Real feedback from UK businesses we've helped</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($testimonials as $testimonial)
                <div class="bg-gray-50 rounded-xl p-8 shadow-lg hover-lift">
                    <div class="star-rating text-2xl mb-4">
                        @for($i = 0; $i < $testimonial['rating']; $i++)
                        ★
                        @endfor
                    </div>
                    <p class="text-gray-700 mb-6 leading-relaxed italic">"{{ $testimonial['text'] }}"</p>
                    <div class="border-t border-gray-200 pt-4">
                        <div class="font-bold text-gray-900">{{ $testimonial['name'] }}</div>
                        <div class="text-sm text-gray-600">{{ $testimonial['business'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-12">
                <a href="https://www.google.com/search?q=afterwebdev+reviews" target="_blank" class="inline-flex items-center text-primary hover:text-blue-600 font-semibold text-lg">
                    Read More Reviews on Google →
                </a>
            </div>
        </div>
    </section>

    <!-- Pricing Overview -->
    <section id="pricing" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Transparent Pricing</h2>
                <p class="text-xl text-gray-600">No surprises. Clear pricing for all our services.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-lg p-8 border-2 border-gray-200">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Quick Fixes</h3>
                        <div class="text-5xl font-bold text-primary my-6">£50+</div>
                        <p class="text-gray-600 mb-8">Per fix or update</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Bug fixes and repairs</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Content updates</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Plugin/theme updates</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">24-48hr turnaround</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full bg-gray-200 text-gray-900 px-6 py-3 rounded-lg font-bold text-center hover:bg-gray-300 transition-all">Get Quote</a>
                </div>

                <div class="bg-white rounded-xl shadow-2xl p-8 border-4 border-primary relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-accent text-white px-6 py-2 rounded-full font-bold text-sm">MOST POPULAR</span>
                    </div>
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Monthly Support</h3>
                        <div class="text-5xl font-bold text-primary my-6">£25+</div>
                        <p class="text-gray-600 mb-8">Per month</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">UK hosting included</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Unlimited updates</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Daily backups</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Security monitoring</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Priority support</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full bg-primary text-white px-6 py-3 rounded-lg font-bold text-center hover:bg-blue-600 transition-all shadow-lg">Get Started</a>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-8 border-2 border-gray-200">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Full Development</h3>
                        <div class="text-5xl font-bold text-primary my-6">£500+</div>
                        <p class="text-gray-600 mb-8">One-time project</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Custom website build</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Professional design</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">Mobile responsive</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">SEO optimized</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-3 text-xl">✓</span>
                            <span class="text-gray-700">30-day support</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full bg-gray-200 text-gray-900 px-6 py-3 rounded-lg font-bold text-center hover:bg-gray-300 transition-all">Get Quote</a>
                </div>
            </div>
            <div class="text-center mt-12">
                <p class="text-gray-600 text-lg">All prices exclude VAT. Emergency support available from £75. Custom quotes provided free.</p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Common Questions</h2>
                <p class="text-xl text-gray-600">Quick answers to help you decide</p>
            </div>
            <div class="space-y-6">
                @foreach($faqs as $index => $faq)
                <div class="bg-gray-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all">
                    <button onclick="toggleFAQ({{ $index }})" class="w-full flex justify-between items-center text-left">
                        <h3 class="text-lg font-bold text-gray-900 pr-4">{{ $faq['question'] }}</h3>
                        <span id="faq-icon-{{ $index }}" class="text-primary text-2xl font-bold">+</span>
                    </button>
                    <div id="faq-answer-{{ $index }}" class="hidden mt-4 text-gray-700 leading-relaxed">
                        {{ $faq['answer'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-hero text-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6">Ready to Get Started?</h2>
            <p class="text-xl lg:text-2xl mb-8 text-blue-100">Get your free quote today. No obligation, no pressure.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#contact" class="bg-white text-primary px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all shadow-lg hover-lift inline-block">Get a Free Quote</a>
                <a href="tel:01234567890" class="bg-accent text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-orange-600 transition-all shadow-lg hover-lift inline-block">Call: 01234 567 890</a>
            </div>
            <p class="mt-6 text-blue-100">Open Monday-Friday 9am-6pm. Emergency support available 24/7.</p>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Get Your Free Quote</h2>
                <p class="text-xl text-gray-600">Tell us about your project and we'll respond within 2 hours</p>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8 lg:p-12">
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Your Name *</label>
                            <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('name') border-red-500 @enderror">
                            @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email Address *</label>
                            <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('email') border-red-500 @enderror">
                            @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Phone Number (Optional)</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Service Needed *</label>
                        <select name="service" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('service') border-red-500 @enderror">
                            <option value="">Select a service</option>
                            <option value="fixes" {{ old('service') == 'fixes' ? 'selected' : '' }}>Website Fixes & Updates</option>
                            <option value="development" {{ old('service') == 'development' ? 'selected' : '' }}>Website Development</option>
                            <option value="hosting" {{ old('service') == 'hosting' ? 'selected' : '' }}>Hosting & Maintenance</option>
                            <option value="emergency" {{ old('service') == 'emergency' ? 'selected' : '' }}>Emergency Support</option>
                            <option value="seo" {{ old('service') == 'seo' ? 'selected' : '' }}>SEO Optimization</option>
                            <option value="redesign" {{ old('service') == 'redesign' ? 'selected' : '' }}>Website Redesign</option>
                        </select>
                        @error('service')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Project Details *</label>
                        <textarea name="message" required rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        <p class="text-sm text-gray-500 mt-2">Please provide as much detail as possible about what you need</p>
                    </div>
                    <button type="submit" class="w-full bg-primary text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-blue-600 transition-all shadow-lg">Send My Free Quote Request →</button>
                    <p class="text-center text-sm text-gray-500">We'll respond within 2 hours during business hours (Mon-Fri 9am-6pm)</p>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white font-bold text-xl">A</div>
                        <span class="text-2xl font-bold">AfterWebDev</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed">Professional website support and development for UK businesses. Fast, reliable, and affordable.</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4">Services</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#services" class="hover:text-primary transition-colors">Website Fixes</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors">Development</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors">Hosting</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors">Emergency Support</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors">SEO Services</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4">Company</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#how-it-works" class="hover:text-primary transition-colors">How It Works</a></li>
                        <li><a href="#testimonials" class="hover:text-primary transition-colors">Client Reviews</a></li>
                        <li><a href="#pricing" class="hover:text-primary transition-colors">Pricing</a></li>
                        <li><a href="#contact" class="hover:text-primary transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4">Contact</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li>📧 <a href="mailto:hello@afterwebdev.co.uk" class="hover:text-primary transition-colors">hello@afterwebdev.co.uk</a></li>
                        <li>📞 <a href="tel:01234567890" class="hover:text-primary transition-colors">01234 567 890</a></li>
                        <li>⏰ Mon-Fri: 9am-6pm</li>
                        <li>🇬🇧 UK-Based Team</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">© {{ date('Y') }} AfterWebDev. All rights reserved. Registered in England & Wales.</p>
                    <p class="text-gray-400 text-sm mt-4 md:mt-0">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="hover:text-primary transition-colors">LaraCopilot</a></p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        function toggleFAQ(index) {
            const answer = document.getElementById(`faq-answer-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);
            
            if (answer.classList.contains('hidden')) {
                answer.classList.remove('hidden');
                icon.textContent = '−';
            } else {
                answer.classList.add('hidden');
                icon.textContent = '+';
            }
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    const mobileMenu = document.getElementById('mobile-menu');
                    if (!mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                    }
                }
            });
        });
    </script>
</body>
</html>
