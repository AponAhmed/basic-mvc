<?php $this->layout('master', ['title' => 'Home Page']); ?>

<?php $this->start('main-content'); ?>

<main class="flex-1 relative z-10">
    <!-- Hero Section -->
    <section class="py-20 px-4 fade-in">
        <div class="max-w-7xl mx-auto text-center">
            <div class="animate-float">
                <h2 class="text-5xl md:text-7xl font-bold mb-6 gradient-text leading-tight text-shadow">
                    Build the Future
                    <br>
                    <span class="text-gray-800">Today</span>
                </h2>
            </div>
            <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-3xl mx-auto leading-relaxed">
                Experience the next generation of web applications with cutting-edge design,
                seamless interactions, and powerful functionality.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button class="group px-8 py-4 hero-gradient text-white rounded-full text-lg font-semibold hover:scale-105 active:scale-95 transition-all duration-300 shadow-2xl hover:shadow-brand-500/25">
                    <span class="flex items-center space-x-2">
                        <span>Start Your Journey</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </button>
                <button class="px-8 py-4 glass-effect text-gray-800 rounded-full text-lg font-semibold hover:scale-105 active:scale-95 transition-all duration-300 border border-brand-200">
                    Watch Demo
                </button>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section id="features" class="py-20 px-4 fade-in">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h3 class="text-4xl font-bold mb-4 gradient-text">
                    Powerful Features
                </h3>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Discover the tools and capabilities that make ModernApp the perfect choice for your next project.
                </p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Lightning Fast</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Optimized performance with modern web technologies for instant loading and smooth interactions across all devices.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Secure by Design</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Enterprise-grade security with end-to-end encryption, advanced threat protection, and compliance standards.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.58 4 8 4s8-1.79 8-4M4 7c0-2.21 3.58-4 8-4s8 1.79 8 4"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Scalable Architecture</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Built to grow with your needs, from startup to enterprise with cloud-native architecture and auto-scaling.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h4a2 2 0 002-2V9a2 2 0 00-2-2H7a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Smart Analytics</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Advanced analytics and insights to help you understand your users and optimize your application performance.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">AI-Powered</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Leverage artificial intelligence for smarter automation, predictive insights, and enhanced user experiences.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Team Collaboration</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Built-in collaboration tools, real-time editing, and seamless workflow management for distributed teams.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 px-4 fade-in">
        <div class="max-w-4xl mx-auto text-center">
            <div class="glass-effect rounded-3xl p-12 border border-brand-100">
                <h3 class="text-4xl font-bold mb-6 gradient-text">
                    Ready to Transform Your Business?
                </h3>
                <p class="text-xl text-gray-600 mb-8 leading-relaxed max-w-2xl mx-auto">
                    Join thousands of companies already using ModernApp to revolutionize their digital experience and drive unprecedented growth.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <button class="px-10 py-4 hero-gradient text-white rounded-full text-xl font-semibold hover:scale-105 active:scale-95 transition-all duration-300 shadow-2xl hover:shadow-brand-500/25">
                        Get Started Free
                    </button>
                    <button class="px-10 py-4 glass-effect text-gray-800 rounded-full text-xl font-semibold hover:scale-105 active:scale-95 transition-all duration-300 border border-brand-200">
                        Schedule Demo
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->end(); ?>