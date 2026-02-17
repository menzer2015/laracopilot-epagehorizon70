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
        .gradient-agency {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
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
        .benefit-card {
            transition: all 0.3s ease;
        }
        .benefit-card:hover {
            transform: translateY(-5px);
        }
        .pulse-alert {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .8;
            }
        }
        .hosting-feature {
            transition: all 0.3s ease;
        }
        .hosting-feature:hover {
            transform: scale(1.05);
        }
        .agency-card {
            transition: all 0.3s ease;
        }
        .agency-card:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.12);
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
                    <a href="#agencies" class="text-gray-700 hover:text-primary transition-colors">Agencies</a>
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
                <a href="#agencies" class="block text-gray-700 hover:text-primary py-2">Agencies</a>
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

    <!-- Benefits Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Why UK Businesses Choose Us</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Simple, stress-free website support designed for small businesses like yours</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <div class="benefit-card bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl">⚡</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Fast & Reliable UK Support</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">We're based in the UK and work in your timezone. Get help when you need it, not hours later. Same-day responses guaranteed during business hours.</p>
                </div>
                <div class="benefit-card bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl">💷</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Affordable for Small Businesses</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">No big agency prices here. We offer fair, transparent pricing designed for UK small businesses. Quality support without breaking the bank.</p>
                </div>
                <div class="benefit-card bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl">💬</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">No Confusing Tech Jargon</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">We explain everything in plain English. No complicated technical terms. Just clear, simple communication you can understand.</p>
                </div>
                <div class="benefit-card bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl">😌</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Stress-Free Website Management</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">Stop worrying about your website. We handle everything – updates, backups, security, hosting. You focus on running your business.</p>
                </div>
                <div class="benefit-card bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl">🤝</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Ongoing Expert Help</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">Not a one-time fix. We're here for the long term. Monthly support packages mean you always have an expert team on standby.</p>
                </div>
                <div class="benefit-card bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl">✅</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Complete Peace of Mind</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">Professional indemnity insurance, daily backups, 24/7 monitoring. Your website is in safe, experienced hands.</p>
                </div>
            </div>
            <div class="text-center">
                <a href="#services" class="inline-block bg-accent text-white px-10 py-4 rounded-lg font-bold text-lg hover:bg-orange-600 transition-all shadow-lg hover-lift">Learn More About Our Services →</a>
            </div>
        </div>
    </section>

    <!-- Digital Agencies Section -->
    <section id="agencies" class="gradient-agency text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="inline-block bg-accent rounded-full px-6 py-2 mb-6">
                    <span class="text-sm font-bold text-white">FOR DIGITAL AGENCIES</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">Your Trusted Development Partner</h2>
                <p class="text-xl lg:text-2xl text-blue-100 max-w-3xl mx-auto">Scale your agency with reliable white-label development and ongoing client support. We handle the technical work so you can focus on growth.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                <!-- Left: 6 Key Benefits (2 columns) -->
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="agency-card bg-white/10 backdrop-blur-sm rounded-xl p-6 border-2 border-white/20">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-white text-2xl font-bold mr-4 flex-shrink-0">🎨</div>
                                <div>
                                    <h3 class="text-xl font-bold mb-2">White-Label Development Services</h3>
                                    <p class="text-blue-100 text-sm">Deliver projects under your brand. We stay invisible while you take the credit with your clients.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="agency-card bg-white/10 backdrop-blur-sm rounded-xl p-6 border-2 border-white/20">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-white text-2xl font-bold mr-4 flex-shrink-0">📊</div>
                                <div>
                                    <h3 class="text-xl font-bold mb-2">Handle Overflow & Peak Demand</h3>
                                    <p class="text-blue-100 text-sm">Got more projects than developers? We seamlessly scale your capacity during busy periods.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="agency-card bg-white/10 backdrop-blur-sm rounded-xl p-6 border-2 border-white/20">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-white text-2xl font-bold mr-4 flex-shrink-0">🔧</div>
                                <div>
                                    <h3 class="text-xl font-bold mb-2">Ongoing Client Support & Maintenance</h3>
                                    <p class="text-blue-100 text-sm">We provide long-term support for your clients' websites so you can focus on new business.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="agency-card bg-white/10 backdrop-blur-sm rounded-xl p-6 border-2 border-white/20">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-white text-2xl font-bold mr-4 flex-shrink-0">💼</div>
                                <div>
                                    <h3 class="text-xl font-bold mb-2">Professional Communication & Delivery</h3>
                                    <p class="text-blue-100 text-sm">Clear reporting, on-time delivery, and professional standards that reflect well on your agency.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="agency-card bg-white/10 backdrop-blur-sm rounded-xl p-6 border-2 border-white/20">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-white text-2xl font-bold mr-4 flex-shrink-0">🚀</div>
                                <div>
                                    <h3 class="text-xl font-bold mb-2">Proactive Problem Solving</h3>
                                    <p class="text-blue-100 text-sm">We anticipate issues before they become problems. No surprises, no emergencies, no stress.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="agency-card bg-white/10 backdrop-blur-sm rounded-xl p-6 border-2 border-white/20">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-white text-2xl font-bold mr-4 flex-shrink-0">🤝</div>
                                <div>
                                    <h3 class="text-xl font-bold mb-2">Transparent Partnership</h3>
                                    <p class="text-blue-100 text-sm">Fixed pricing, clear timelines, and honest communication. A partnership built on trust.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right: 4 Agency Pain Points -->
                <div class="lg:col-span-1">
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/30 h-full">
                        <h3 class="text-2xl font-bold mb-6 text-center">We Solve Your Agency's Biggest Challenges</h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">⚙️</div>
                                <div>
                                    <div class="font-bold text-lg mb-1">Additional Development Capacity</div>
                                    <p class="text-blue-100 text-sm">Stop turning down projects. We provide the extra developers you need, when you need them.</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">🛡️</div>
                                <div>
                                    <div class="font-bold text-lg mb-1">Reliable Technical Partner</div>
                                    <p class="text-blue-100 text-sm">Dependable delivery you can count on. No missed deadlines or quality issues.</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">⏱️</div>
                                <div>
                                    <div class="font-bold text-lg mb-1">Fast Turnaround Times</div>
                                    <p class="text-blue-100 text-sm">Meet tight client deadlines without compromising quality or burning out your team.</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">🎯</div>
                                <div>
                                    <div class="font-bold text-lg mb-1">Specialized Technical Skills</div>
                                    <p class="text-blue-100 text-sm">Access expertise in Laravel, custom development, and complex integrations.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <a href="#contact" class="inline-block bg-accent text-white px-12 py-5 rounded-lg font-bold text-xl hover:bg-orange-600 transition-all shadow-2xl hover-lift">Partner With Us →</a>
                <p class="mt-6 text-lg text-blue-100">Join 50+ agencies who trust us with their client projects</p>
            </div>
        </div>
    </section>

    <!-- Problem Solver Section -->
    <section class="bg-gradient-to-br from-red-600 to-red-700 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">Got an Urgent Website Problem?</h2>
                <p class="text-xl lg:text-2xl text-red-100 mb-8">We fix website emergencies fast. Don't let problems cost you business.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8 text-center border-2 border-white/20 hover:border-white/40 transition-all">
                    <div class="text-6xl mb-4">🚨</div>
                    <h3 class="text-2xl font-bold mb-3">Website Broken?</h3>
                    <p class="text-red-100 text-lg">Site down? Pages not loading? We diagnose and fix critical issues same-day.</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8 text-center border-2 border-white/20 hover:border-white/40 transition-all">
                    <div class="text-6xl mb-4">⏰</div>
                    <h3 class="text-2xl font-bold mb-3">Need Updates Fast?</h3>
                    <p class="text-red-100 text-lg">Urgent content changes? Time-sensitive updates? We respond within 2 hours.</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8 text-center border-2 border-white/20 hover:border-white/40 transition-all">
                    <div class="text-6xl mb-4">⚠️</div>
                    <h3 class="text-2xl font-bold mb-3">Hosting Problems?</h3>
                    <p class="text-red-100 text-lg">Slow site? Server errors? Security warnings? We migrate and fix hosting issues fast.</p>
                </div>
            </div>
            <div class="text-center">
                <a href="#contact" class="inline-block bg-alert text-white px-12 py-5 rounded-lg font-bold text-xl hover:bg-red-800 transition-all shadow-2xl pulse-alert">🔥 Fix My Website Now</a>
                <p class="mt-6 text-lg text-red-100">Emergency support available 24/7. Call us on <a href="tel:01234567890" class="underline font-bold hover:text-white">01234 567 890</a></p>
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

    <!-- Hosting Offer Section -->
    <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-6 py-2 mb-6">
                    <span class="text-sm font-bold">🚀 PREMIUM HOSTING PACKAGE</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">Fast, Secure UK Hosting You Can Rely On</h2>
                <p class="text-xl lg:text-2xl text-blue-100 max-w-3xl mx-auto">Stop worrying about downtime, speed, and security. Our managed hosting includes everything your business needs for total peace of mind.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="hosting-feature text-center">
                                <div class="text-5xl mb-3">⚡</div>
                                <div class="text-2xl font-bold mb-2">Lightning Fast</div>
                                <p class="text-blue-100 text-sm">Optimized UK servers for maximum speed</p>
                            </div>
                            <div class="hosting-feature text-center">
                                <div class="text-5xl mb-3">🛡️</div>
                                <div class="text-2xl font-bold mb-2">Ultra Secure</div>
                                <p class="text-blue-100 text-sm">Daily backups & security monitoring</p>
                            </div>
                            <div class="hosting-feature text-center">
                                <div class="text-5xl mb-3">📈</div>
                                <div class="text-2xl font-bold mb-2">99.9% Uptime</div>
                                <p class="text-blue-100 text-sm">Reliable hosting you can trust</p>
                            </div>
                            <div class="hosting-feature text-center">
                                <div class="text-5xl mb-3">🇬🇧</div>
                                <div class="text-2xl font-bold mb-2">UK Support</div>
                                <p class="text-blue-100 text-sm">Expert help when you need it</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-3xl font-bold mb-6">What's Included:</h3>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <span class="text-green-400 mr-3 text-2xl font-bold">✓</span>
                            <div>
                                <div class="font-bold text-lg">Premium UK Hosting</div>
                                <p class="text-blue-100">Fast, reliable servers based in the UK for optimal performance</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-400 mr-3 text-2xl font-bold">✓</span>
                            <div>
                                <div class="font-bold text-lg">Daily Automatic Backups</div>
                                <p class="text-blue-100">Your site backed up every day. Restore anytime with one click</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-400 mr-3 text-2xl font-bold">✓</span>
                            <div>
                                <div class="font-bold text-lg">24/7 Security Monitoring</div>
                                <p class="text-blue-100">Real-time threat detection and malware scanning</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-400 mr-3 text-2xl font-bold">✓</span>
                            <div>
                                <div class="font-bold text-lg">Free SSL Certificate</div>
                                <p class="text-blue-100">Secure your site and boost Google rankings</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-400 mr-3 text-2xl font-bold">✓</span>
                            <div>
                                <div class="font-bold text-lg">Unlimited Content Updates</div>
                                <p class="text-blue-100">Text, images, pages – we handle all your updates</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-400 mr-3 text-2xl font-bold">✓</span>
                            <div>
                                <div class="font-bold text-lg">Priority Email Support</div>
                                <p class="text-blue-100">Fast responses from our UK-based expert team</p>
                            </div>
                        </li>
                    </ul>
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-6 mb-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm text-blue-100 mb-1">Starting from just</div>
                                <div class="text-4xl font-bold">£25<span class="text-xl">/month</span></div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-blue-100 mb-1">Save with annual billing</div>
                                <div class="text-2xl font-bold">£250/year</div>
                            </div>
                        </div>
                    </div>
                    <a href="#contact" class="block w-full bg-white text-primary px-8 py-4 rounded-lg font-bold text-lg text-center hover:bg-gray-100 transition-all shadow-2xl hover-lift">Switch to Reliable Hosting →</a>
                    <p class="text-center text-sm text-blue-100 mt-4">No setup fees. Free migration from your current host.</p>
                </div>
            </div>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20 text-center">
                <h3 class="text-2xl font-bold mb-4">🎁 Special Offer: Free Website Health Check</h3>
                <p class="text-lg text-blue-100 mb-6">Switch to our hosting and get a free comprehensive website audit (worth £150). We'll identify speed issues, security risks, and optimization opportunities.</p>
                <p class="text-sm text-blue-100">Limited time offer for new hosting customers only</p>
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

    <!-- Trust & Contact Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Trust Building Content -->
                <div>
                    <div class="mb-12">
                        <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">Let's Talk About Your Website</h2>
                        <p class="text-xl text-gray-600 leading-relaxed mb-6">Whether you need a quick fix, ongoing support, or a brand new website, we're here to help. No complicated forms, no sales pressure – just friendly, expert advice from a UK team that cares about your success.</p>
                        <p class="text-lg text-gray-700 leading-relaxed">Drop us a message and we'll get back to you within 2 hours during business hours. We speak plain English, not tech jargon, and we're always happy to answer your questions.</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Why Choose AfterWebDev?</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold mr-4 flex-shrink-0">1</div>
                                <div>
                                    <div class="font-bold text-gray-900 mb-1">UK-Based Expert Team</div>
                                    <p class="text-gray-700 text-sm">Work with professionals who understand UK business needs and speak your language</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold mr-4 flex-shrink-0">2</div>
                                <div>
                                    <div class="font-bold text-gray-900 mb-1">Transparent, Fair Pricing</div>
                                    <p class="text-gray-700 text-sm">Clear quotes upfront. No hidden fees. No nasty surprises.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold mr-4 flex-shrink-0">3</div>
                                <div>
                                    <div class="font-bold text-gray-900 mb-1">Fast, Reliable Service</div>
                                    <p class="text-gray-700 text-sm">2-hour response times. Most fixes done within 48 hours. Emergency support available 24/7.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold mr-4 flex-shrink-0">4</div>
                                <div>
                                    <div class="font-bold text-gray-900 mb-1">Long-Term Partnership</div>
                                    <p class="text-gray-700 text-sm">We're not a one-time fix. We build lasting relationships with our clients.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-6 border-l-4 border-primary">
                        <div class="flex items-start">
                            <div class="text-4xl mr-4">💬</div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Not sure what you need?</h4>
                                <p class="text-gray-700 text-sm mb-3">That's okay! Just tell us what's bothering you about your website, and we'll guide you to the right solution. No technical knowledge required.</p>
                                <p class="text-primary font-semibold text-sm">Call us on 01234 567 890 for a friendly chat</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Simple Contact Form -->
                <div>
                    <div class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl shadow-2xl p-8 lg:p-10 border-2 border-blue-100">
                        <div class="text-center mb-8">
                            <div class="text-5xl mb-4">✉️</div>
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">Get In Touch</h3>
                            <p class="text-gray-600">We'll respond within 2 hours</p>
                        </div>
                        
                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                            @csrf
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Your Name *</label>
                                <input type="text" name="name" required value="{{ old('name') }}" placeholder="John Smith" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all @error('name') border-red-500 @enderror">
                                @error('name')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Email Address *</label>
                                <input type="email" name="email" required value="{{ old('email') }}" placeholder="john@example.com" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all @error('email') border-red-500 @enderror">
                                @error('email')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Phone Number (Optional)</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="07123 456789" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">What Can We Help With? *</label>
                                <select name="service" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all @error('service') border-red-500 @enderror">
                                    <option value="">Please select...</option>
                                    <option value="fixes" {{ old('service') == 'fixes' ? 'selected' : '' }}>Website Fixes & Updates</option>
                                    <option value="hosting" {{ old('service') == 'hosting' ? 'selected' : '' }}>Hosting & Maintenance</option>
                                    <option value="development" {{ old('service') == 'development' ? 'selected' : '' }}>New Website Development</option>
                                    <option value="emergency" {{ old('service') == 'emergency' ? 'selected' : '' }}>Emergency Support</option>
                                    <option value="redesign" {{ old('service') == 'redesign' ? 'selected' : '' }}>Website Redesign</option>
                                    <option value="agency" {{ old('service') == 'agency' ? 'selected' : '' }}>Agency Partnership</option>
                                    <option value="other" {{ old('service') == 'other' ? 'selected' : '' }}>Something Else</option>
                                </select>
                                @error('service')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Tell Us More *</label>
                                <textarea name="message" required rows="5" placeholder="Describe what you need help with. Don't worry about technical terms – just explain the problem in your own words." class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                                @error('message')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                            </div>
                            
                            <button type="submit" class="w-full bg-black text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-800 transition-all shadow-lg transform hover:scale-105">
                                Contact Us Today →
                            </button>
                            
                            <p class="text-center text-sm text-gray-600">
                                <span class="inline-block mr-2">🔒</span> Your information is safe with us. We never share your details.
                            </p>
                        </form>
                    </div>
                    
                    <div class="mt-6 text-center">
                        <p class="text-gray-600 mb-2">Prefer to talk?</p>
                        <a href="tel:01234567890" class="inline-flex items-center text-primary hover:text-blue-700 font-bold text-xl">
                            📞 01234 567 890
                        </a>
                        <p class="text-sm text-gray-500 mt-2">Monday-Friday 9am-6pm • Emergency support 24/7</p>
                    </div>
                </div>
            </div>
            
            <!-- Reassuring Closing Message -->
            <div class="mt-16 bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 rounded-2xl p-10 text-center border-2 border-blue-100">
                <div class="max-w-3xl mx-auto">
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">You're Making the Right Choice</h3>
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">Hundreds of UK businesses trust AfterWebDev with their websites. From small startups to established companies, we've helped them all get online, stay online, and grow online.</p>
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">When you work with us, you're not just getting technical support – you're getting a dedicated partner who genuinely cares about your success.</p>
                    <div class="flex justify-center items-center space-x-8 mt-8">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-primary">500+</div>
                            <div class="text-sm text-gray-600">Happy Clients</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-primary">4.9/5</div>
                            <div class="text-sm text-gray-600">Average Rating</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-primary">5+ Years</div>
                            <div class="text-sm text-gray-600">In Business</div>
                        </div>
                    </div>
                    <p class="text-gray-600 mt-8 font-semibold">We look forward to helping your business succeed online.</p>
                </div>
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
                        <li><a href="#agencies" class="hover:text-primary transition-colors">Agency Partnerships</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors">Emergency Support</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors">SEO Services</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4">Company</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#how-it-works" class="hover:text-primary transition-colors">How It Works</a></li>
                        <li><a href="#agencies" class="hover:text-primary transition-colors">For Agencies</a></li>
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
                if target) {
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
