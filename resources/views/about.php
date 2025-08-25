<?php $this->layout('master', ['title' => 'About Us']); ?>

<?php $this->start('main-content'); ?>

<main class="flex-1 relative z-10">
    <!-- Hero Section -->
    <section class="py-20 px-4 fade-in">
        <div class="max-w-7xl mx-auto text-center">
            <div class="animate-float">
                <h2 class="text-5xl md:text-7xl font-bold mb-6 gradient-text leading-tight text-shadow">
                    About ModernApp
                    <br>
                    <span class="text-gray-800">Our Story</span>
                </h2>
            </div>
            <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-3xl mx-auto leading-relaxed">
                At ModernApp, we are passionate about creating innovative digital solutions that empower businesses to thrive in the modern world. 
                From humble beginnings to a global presence, our journey has always been driven by creativity, technology, and people.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button class="group px-8 py-4 hero-gradient text-white rounded-full text-lg font-semibold hover:scale-105 active:scale-95 transition-all duration-300 shadow-2xl hover:shadow-brand-500/25">
                    <span class="flex items-center space-x-2">
                        <span>Meet Our Team</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </button>
                <button class="px-8 py-4 glass-effect text-gray-800 rounded-full text-lg font-semibold hover:scale-105 active:scale-95 transition-all duration-300 border border-brand-200">
                    Our Mission
                </button>
            </div>
        </div>
    </section>

    <!-- Core Values Grid -->
    <section id="values" class="py-20 px-4 fade-in">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h3 class="text-4xl font-bold mb-4 gradient-text">
                    Our Core Values
                </h3>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    ModernApp is built on principles that guide our work, our relationships, and the way we innovate.
                </p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.567 3-3.5S13.657 1 12 1s-3 1.567-3 3.5S10.343 8 12 8zM12 8v13m0 0h-4m4 0h4"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Innovation</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Constantly exploring new ideas and technologies to deliver forward-thinking solutions for our clients.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v6m0 0v12m0-12h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Integrity</h4>
                    <p class="text-gray-600 leading-relaxed">
                        We believe in honesty, transparency, and accountability in every interaction and decision.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12l9 4.5-9 4.5-9-4.5 9-4.5z"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Collaboration</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Building strong partnerships internally and externally to achieve shared success.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Excellence</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Striving for the highest standards in design, functionality, and user experience.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h10M7 16h10"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Customer Focus</h4>
                    <p class="text-gray-600 leading-relaxed">
                        We prioritize the needs of our clients, ensuring every solution adds real value.
                    </p>
                </div>

                <div class="feature-card glass-effect rounded-2xl p-8 card-hover">
                    <div class="feature-icon w-16 h-16 hero-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zM12 12v8"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold mb-4 text-gray-800">Sustainability</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Commitment to ethical practices and sustainable growth in technology and business.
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
                    Join Us on Our Journey
                </h3>
                <p class="text-xl text-gray-600 mb-8 leading-relaxed max-w-2xl mx-auto">
                    Be a part of ModernApp’s mission to revolutionize digital experiences worldwide. 
                    Whether as a client, partner, or team member, we welcome you to shape the future with us.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <button class="px-10 py-4 hero-gradient text-white rounded-full text-xl font-semibold hover:scale-105 active:scale-95 transition-all duration-300 shadow-2xl hover:shadow-brand-500/25">
                        Join Our Team
                    </button>
                    <button class="px-10 py-4 glass-effect text-gray-800 rounded-full text-xl font-semibold hover:scale-105 active:scale-95 transition-all duration-300 border border-brand-200">
                        Contact Us
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>

<?php $this->end(); ?>
