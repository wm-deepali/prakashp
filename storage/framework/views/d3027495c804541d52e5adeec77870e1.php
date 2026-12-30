

<?php $__env->startSection('title', 'Contact Us | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/contact/contact.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


    <section class="page-banner">
        <img class="banner-img" src="https://picsum.photos/id/1050/1920/700" alt="Contact PPN NEWS" />
        <div class="container">
            <div class="banner-copy">
                <nav class="page-crumb" aria-label="Breadcrumb">
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li class="crumb-separator" aria-hidden="true">/</li>
                        <li>
                            <a href="contact.html" class="active" aria-current="page">Contact Us</a>
                        </li>
                    </ul>
                </nav>
                <h1>Contact Us</h1>
                <p>Your news tips, suggestions and questions matter to us</p>
            </div>
        </div>
    </section>

    <section class="contact-secA">
        <div class="container">
            <div class="heading">
                <h3>Contact <span>Information</span></h3>
                <p>Reach us by phone, email or visit our office in Lucknow.</p>
            </div>
            <div class="info-grid">
                <article class="info-card">
                    <span class="info-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z">
                            </path>
                        </svg>
                    </span>
                    <h4>Phone</h4>
                    <p><a href="tel:+910000000000">+91 00000 00000</a></p>
                    <p><a href="tel:+910000000001">+91 00000 00001</a></p>
                </article>
                <article class="info-card">
                    <span class="info-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zM3 7l9 6 9-6">
                            </path>
                        </svg>
                    </span>
                    <h4>Email</h4>
                    <p>
                        <a href="mailto:info@ppnnews.example">info@ppnnews.example</a>
                    </p>
                    <p>
                        <a href="mailto:editor@ppnnews.example">editor@ppnnews.example</a>
                    </p>
                </article>
                <article class="info-card">
                    <span class="info-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6z">
                            </path>
                        </svg>
                    </span>
                    <h4>Office Address</h4>
                    <p>
                        PPN NEWS Office, Hazratganj, Lucknow, Uttar Pradesh - 226001
                    </p>
                </article>
                <article class="info-card">
                    <span class="info-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <h4>Working Hours</h4>
                    <p>Monday - Saturday: 10:00 AM - 7:00 PM</p>
                    <p>News Desk: Active 24x7</p>
                </article>
            </div>
        </div>
    </section>

    <section class="contact-secB">
        <div class="container">
            <div class="touch-wrap">
                <div class="touch-text">
                    <span class="kicker">Get in Touch</span>
                    <h2>Send Your Message to Our Team</h2>
                    <p>
                        For any question, suggestion or complaint, fill in the form. Our
                        team reads every message carefully and replies as soon as
                        possible.
                    </p>
                    <ul class="check-list">
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" d="M5 12l5 5L20 7"></path>
                            </svg>
                            Reply within 24 to 48 hours
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" d="M5 12l5 5L20 7"></path>
                            </svg>
                            Your information stays fully secure
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" d="M5 12l5 5L20 7"></path>
                            </svg>
                            Identity of news tip senders kept confidential
                        </li>
                    </ul>
                </div>

                <div class="form-card">
                    <form class="form contact-form" action="#" method="post">
                        <div class="form-grid">
                            <div class="form-group">
                                <input type="text" id="cName" name="name" placeholder=" " required />
                                <label for="cName">Your Name*</label>
                            </div>
                            <div class="form-group">
                                <input type="email" id="cEmail" name="email" placeholder=" " required />
                                <label for="cEmail">Email*</label>
                            </div>
                            <div class="form-group">
                                <input type="tel" id="cPhone" name="phone" placeholder=" " required />
                                <label for="cPhone">Phone Number*</label>
                            </div>
                            <div class="form-group">
                                <input type="text" id="cSubject" name="subject" placeholder=" " required />
                                <label for="cSubject">Subject*</label>
                            </div>
                            <div class="form-group full">
                                <textarea id="cMessage" name="message" placeholder=" " required></textarea>
                                <label for="cMessage">Your Message*</label>
                            </div>
                        </div>
                        <div class="sbmt-grp submit-grp text-left">
                            <button type="submit" class="contact-btn">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-secC">
        <div class="container">
            <div class="heading">
                <h3>Our <span>Office</span></h3>
                <p>Visit our head office in the heart of Lucknow.</p>
            </div>
            <div class="map-wrap">
                <div class="map-box">
                    <iframe src="https://www.google.com/maps?q=Hazratganj,Lucknow&output=embed"
                        title="PPN NEWS Office Location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
                </div>
                <div class="map-card">
                    <h4>PPN NEWS Head Office</h4>
                    <p>Hazratganj, Lucknow, Uttar Pradesh - 226001</p>
                    <ul class="map-meta">
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2"></path>
                            </svg>
                            Mon - Sat: 10:00 AM - 7:00 PM
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z">
                                </path>
                            </svg>
                            +91 00000 00000
                        </li>
                    </ul>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=Hazratganj,Lucknow" class="contact-btn"
                        target="_blank" rel="noopener">Get Directions</a>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-secD">
        <div class="container">
            <div class="heading">
                <h3>News &amp; <span>Editorial Contacts</span></h3>
                <p>Pick the right desk so your message reaches the right person.</p>
            </div>
            <div class="edit-grid">
                <article class="edit-card">
                    <span class="edit-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" d="M4 13v-2l12-5v12L4 13zM7 14l1 5h3l-1-4M19 9v6"></path>
                        </svg>
                    </span>
                    <h4>News Tip</h4>
                    <p>
                        Know about a big story near you? Send it to us with photos or
                        video.
                    </p>
                    <a href="mailto:tips@ppnnews.example">tips@ppnnews.example</a>
                </article>
                <article class="edit-card">
                    <span class="edit-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" d="M7 3h8l4 4v14H7zM14 3v5h5M10 13h6M10 17h6"></path>
                        </svg>
                    </span>
                    <h4>Press Release</h4>
                    <p>
                        Write to us for press releases and media coverage of your event
                        or organisation.
                    </p>
                    <a href="mailto:press@ppnnews.example">press@ppnnews.example</a>
                </article>
                <article class="edit-card">
                    <span class="edit-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" d="M4 20h4L19 9l-4-4L4 16v4zM13 7l4 4"></path>
                        </svg>
                    </span>
                    <h4>Corrections &amp; Complaints</h4>
                    <p>
                        Spotted a mistake in a story? Share the link and we will review
                        it right away.
                    </p>
                    <a href="mailto:corrections@ppnnews.example">corrections@ppnnews.example</a>
                </article>
                <article class="edit-card">
                    <span class="edit-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" d="M4 5h16v11H9l-5 4z"></path>
                        </svg>
                    </span>
                    <h4>Editorial Desk</h4>
                    <p>
                        Reach the editorial desk for articles, opinions and to talk to
                        an editor directly.
                    </p>
                    <a href="mailto:editor@ppnnews.example">editor@ppnnews.example</a>
                </article>
            </div>
        </div>
    </section>

    <section class="contact-secE">
        <div class="container">
            <div class="follow-box">
                <div class="follow-text">
                    <h3>Follow Us on Social Media</h3>
                    <p>
                        Follow us to get the latest news, live updates and video reports
                        before anyone else.
                    </p>
                </div>
                <ul class="social-list">
                    <li>
                        <a href="#" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z">
                                </path>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="X (Twitter)">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" d="M4 4l16 16M20 4L4 20"></path>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor"
                                    stroke-width="2"></rect>
                                <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"></circle>
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor"></circle>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="YouTube">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="4" fill="none" stroke="currentColor"
                                    stroke-width="2"></rect>
                                <path d="M10 9l5 3-5 3z" fill="currentColor"></path>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="WhatsApp">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" d="M3 21l1.6-4.8A9 9 0 1 1 8 19.5L3 21z"></path>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/contact.blade.php ENDPATH**/ ?>