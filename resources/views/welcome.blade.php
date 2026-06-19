<x-navbar>
    <!-- Hero Section -->
    <header class="hero-section py-5">
        <div class="container d-flex">
            <div class="row align-items-center g-5 w-100">
               
                <div class="col-lg-6 text-center text-lg-start">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">Advanced Clinic Management System</span>
                    <h1 class="display-4 fw-bold text-dark mb-3 lh-sm">
                        Clinic Systems made more<span class="text-primary"> advanced</span>.
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Streamline patient queues, automate electronic health records, manage billing, and schedule appointments all in one synchronized, secure platform.
                    </p>
                    <div class="d-sm-flex justify-content-center justify-content-lg-start gap-3">
                        <a href="#" class="btn btn-primary btn-lg rounded-pill px-5 shadow fw-semibold mb-2 mb-sm-0">Book Appointment</a>
                        <a href="#features" class="btn btn-outline-secondary btn-lg rounded-pill px-5 fw-semibold">Learn More</a>
                    </div>
                </div>
    
                
                   
               
            </div>

                <div class="">
                    <img src="{{ asset('images/clinic-admin.jpg') }}" alt="" style="width:600px;">
                </div>
        </div>








    </header>

    <!-- Features Section -->
    <section id="features" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Engineered for Modern Practices</h2>
                <p class="text-secondary">Everything you need to run your clinic smoothly and provide top-tier care.</p>
            </div>
            
            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                        <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex p-3 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                                <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                            </svg>
                        </div>
                        <h4 class="fw-bold mb-2">Smart Scheduling</h4>
                        <p class="text-secondary mb-0">Allow patients to book appointments online. Reduce double-bookings and no-shows automatically with SMS reminders.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                        <div class="bg-success-subtle text-success rounded-3 d-inline-flex p-3 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-folder2-open" viewBox="0 0 16 16">
                                <path d="M1 3.5A1.5 1.5 0 0 1 2.5 2h2.764c.958 0 1.76.56 2.311 1.184l.79 1.125a.5.5 0 0 0 .382.191H13.5A1.5 1.5 0 0 1 15 6.5v6a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 1 12.5v-9zM2.5 3a.5.5 0 0 0-.5.5v6h12v-3a.5.5 0 0 0-.5-.5H8.794a1.5 1.5 0 0 1-1.145-.572L6.86 4.301A.5.5 0 0 0 6.08 4H2.5z"/>
                            </svg>
                        </div>
                        <h4 class="fw-bold mb-2">Centralized EHR</h4>
                        <p class="text-secondary mb-0">Access detailed patient histories, digital prescriptions, lab results, and check-up notes securely from any device.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                        <div class="bg-info-subtle text-info rounded-3 d-inline-flex p-3 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-credit-card" viewBox="0 0 16 16">
                                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1H2zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V7z"/>
                                <path d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-1z"/>
                            </svg>
                        </div>
                        <h4 class="fw-bold mb-2">Billing & Invoicing</h4>
                        <p class="text-secondary mb-0">Generate instant invoices, track payment states, and keep record of clinic expenses seamlessly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Hero Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            
            <!-- Left Column: Content -->
            <div class="col-12 col-lg-6">
                <div class="pe-lg-4">
                    <!-- Subtle Badge Accent -->
                    <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill fw-semibold text-uppercase tracking-wider small" style="letter-spacing: 0.5px;">
                        Our Story
                    </span>
                    
                    <h2 class="display-5 fw-bold text-dark mb-4 lh-sm">
                        We build tools that help teams scale seamlessly.
                    </h2>
                    
                    <p class="text-secondary lead mb-4">
                        What started as a small, messy idea in a spare room has grown into a platform relied on by builders worldwide. We believe great software should be intuitive, fast, and accessible to everyone.
                    </p>
                    
                    <p class="text-muted mb-5">
                        We don't just write code; we solve problems. Our approach strips away the bloated corporate overhead to focus entirely on what matters most to you: reliable performance, clean interfaces, and helpful engineering.
                    </p>
                    
                    <!-- Quick Stats Row -->
                    <div class="row g-4 border-top pt-4">
                        <div class="col-6 col-sm-4">
                            <h3 class="fw-bold text-dark mb-1">99.9%</h3>
                            <p class="text-muted small mb-0">Platform Uptime</p>
                        </div>
                        <div class="col-6 col-sm-4">
                            <h3 class="fw-bold text-dark mb-1">32m+</h3>
                            <p class="text-muted small mb-0">API Requests</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Visual Component -->
            <div class="col-12 col-lg-6">
                <!-- Using inline styles for an exact, responsive max-height block -->
                <div class="position-relative overflow-hidden rounded-4 shadow-sm" style="max-height: 500px;">
                    <!-- Static asset placeholder from your previous configuration -->
                    <img src="{{ asset('images/about-team.jpg') }}" 
                         alt="Our team collaborating" 
                         class="img-fluid w-100 h-100 object-fit-cover"
                         style="min-height: 400px; object-position: center;">
                    
                    <!-- Decorative Floating Card -->
                    <div class="position-absolute bottom-0 start-0 m-4 p-4 bg-white rounded-3 shadow-lg d-none d-sm-block" style="max-width: 280px;">
                        <p class="fw-semibold text-dark mb-1">Join our journey</p>
                        <p class="text-muted small mb-0">We are always looking for passionate builders to join the crew.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


</x-navbar>