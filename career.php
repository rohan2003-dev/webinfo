
<?php

$title       = 'Careers at Web Infotech | Join Our Team';
$description = 'Explore career opportunities at Web Infotech in web development, digital marketing, app development, business development and more.';
$extra_css   = 'career.css';

require __DIR__ . '/includes/header.php';

?>

<main class="career-page">

    <!-- HERO SECTION -->
    <section class="cr-hero">
        <div class="cr-container">
            <div class="cr-hero-inner">

                <div class="cr-hero-content">
                    <span class="cr-eyebrow">
                        <span></span> CAREER OPPORTUNITIES
                    </span>

                    <h1>
                        Creativity Can<br>
                        <span class="cr-gradient">Light Your Career.</span>
                    </h1>

                    <p>
                        If you have potential, talent and creativity to take
                        challenges head-on, come work with us and expand your
                        expertise in website designing, web development,
                        digital marketing, mobile applications and much more.
                    </p>

                    <div class="cr-buttons">
                        <a href="#cr-jobs" class="cr-btn cr-btn-primary">
                            <i class="fa-solid fa-arrow-right"></i>
                            Explore Openings
                        </a>

                        <a href="mailto:hr@webinfotech.net.in"
                           class="cr-btn cr-btn-secondary">
                            Send Your Resume
                        </a>
                    </div>

                    <div class="cr-highlights">
                        <span>Creative Opportunities</span>
                        <span>Professional Growth</span>
                        <span>Build Your Future</span>
                    </div>
                </div>

                <div class="cr-hero-image">
                    <img src="<?= asset('assets/image/career.webp') ?>"
                         alt="Career opportunities at Web Infotech">
                </div>

            </div>
        </div>
    </section>


    <!-- CONTACT INFORMATION -->
    <section class="cr-contact-section">
        <div class="cr-container">
            <div class="cr-contact-row">

                <div class="cr-contact-heading">
                    <span class="cr-small-label">GET IN TOUCH</span>
                    <h2>Send us your resume</h2>
                </div>

                <a href="https://api.whatsapp.com/send?phone=919181042466"
                   target="_blank" rel="noopener"
                   class="cr-contact-link">
                    <span class="cr-contact-icon cr-whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </span>
                    <span>
                        <small>WHATSAPP US</small>
                        <strong>+91 9181042466</strong>
                    </span>
                </a>

                <a href="mailto:hr@webinfotech.net.in"
                   class="cr-contact-link">
                    <span class="cr-contact-icon cr-mail">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <span>
                        <small>EMAIL YOUR RESUME</small>
                        <strong>hr@webinfotech.net.in</strong>
                    </span>
                </a>

                <!-- Add your actual LinkedIn URL -->
                <a href="#" target="_blank" rel="noopener"
                   class="cr-contact-link">
                    <span class="cr-contact-icon cr-linkedin">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </span>
                    <span>
                        <small>CONNECT WITH US</small>
                        <strong>LinkedIn</strong>
                    </span>
                </a>

            </div>
        </div>
    </section>


    <!-- JOB OPENINGS -->
    <section class="cr-jobs-section" id="cr-jobs">
        <div class="cr-container">

            <div class="cr-section-heading">
                <div>
                    <span class="cr-small-label">SLAYING THE RECRUITMENT WORLD</span>
                    <h2>Still <span class="cr-gradient">Hiring.</span></h2>
                    <p>
                        Explore our current opportunities and become a part
                        of the Web Infotech team.
                    </p>
                </div>
            </div>


            <div class="cr-job-grid">

                <!-- Job 1 -->
                <div class="cr-job-card">
                    <div class="cr-job-date">
                        <i class="fa-regular fa-calendar"></i>
                        14 June 2026
                    </div>

                    <h3>Business Development Associate</h3>

                    <div class="cr-job-detail">
                        <span>Requirements</span>
                        <p>Graduate with good communication skills</p>
                    </div>

                    <div class="cr-job-detail">
                        <span>Experience</span>
                        <p>1 year</p>
                    </div>

                    <a href="mailto:hr@webinfotech.net.in?subject=Application%20-%20Business%20Development%20Associate"
                       class="cr-apply-link">
                        Apply Now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>


                <!-- Job 2 -->
                <div class="cr-job-card">
                    <div class="cr-job-date">
                        <i class="fa-regular fa-calendar"></i>
                        23 May 2026
                    </div>

                    <h3>Backend Developer</h3>

                    <div class="cr-job-detail">
                        <span>Requirements</span>
                        <p>PHP, Laravel</p>
                    </div>

                    <div class="cr-job-detail">
                        <span>Experience</span>
                        <p>1 year</p>
                    </div>

                    <a href="mailto:hr@webinfotech.net.in?subject=Application%20-%20Backend%20Developer"
                       class="cr-apply-link">
                        Apply Now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>


                <!-- Job 3 -->
                <div class="cr-job-card">
                    <div class="cr-job-date">
                        <i class="fa-regular fa-calendar"></i>
                        14 April 2026
                    </div>

                    <h3>App Developer</h3>

                    <div class="cr-job-detail">
                        <span>Requirements</span>
                        <p>React Native</p>
                    </div>

                    <div class="cr-job-detail">
                        <span>Experience</span>
                        <p>1 year</p>
                    </div>

                    <a href="mailto:hr@webinfotech.net.in?subject=Application%20-%20App%20Developer"
                       class="cr-apply-link">
                        Apply Now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>


                <!-- Job 4 -->
                <div class="cr-job-card">
                    <div class="cr-job-date">
                        <i class="fa-regular fa-calendar"></i>
                        10 March 2026
                    </div>

                    <h3>Digital Marketing</h3>

                    <div class="cr-job-detail">
                        <span>Requirements</span>
                        <p>Experience in Digital Marketing field for 1 year</p>
                    </div>

                    <a href="mailto:hr@webinfotech.net.in?subject=Application%20-%20Digital%20Marketing"
                       class="cr-apply-link">
                        Apply Now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>


                <!-- Job 5 -->
                <div class="cr-job-card">
                    <div class="cr-job-date">
                        <i class="fa-regular fa-calendar"></i>
                        04 June 2026
                    </div>

                    <h3>Sales Executive</h3>

                    <div class="cr-job-detail">
                        <span>Requirements</span>
                        <p>Experience in Sales for 1 year</p>
                    </div>

                    <a href="mailto:hr@webinfotech.net.in?subject=Application%20-%20Sales%20Executive"
                       class="cr-apply-link">
                        Apply Now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>


            <!-- BOTTOM NOTE -->
            <div class="cr-bottom-note">
                <p>
                    <i class="fa-regular fa-envelope"></i>
                    Don't see a suitable position?
                    <a href="mailto:hr@webinfotech.net.in">
                        Share your resume with us.
                    </a>
                </p>
            </div>

        </div>
    </section>

</main>

<style>

/* =====================================
   CAREER PAGE - WEB INFOTECH
   Simple Professional Design
   Custom Prefix: cr-
===================================== */

.career-page {
    --cr-gradient: linear-gradient(90deg, #7c3aed, #c24fd6 55%, #f97b3d);
    --cr-purple: #7c3aed;
    --cr-dark: #16161a;
    --cr-muted: #6b7280;
    --cr-border: #e3e4e9;

    font-family: "Inter", sans-serif;
    color: #0c0c0c;
}

.career-page * {
    box-sizing: border-box;
}

.career-page a {
    text-decoration: none;
}

.cr-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.cr-gradient {
    background: var(--cr-gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}


/* HERO */

.cr-hero {
    padding: 20px 0 35px;
}

.cr-hero-inner {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    align-items: center;
    gap: 35px;
    padding: 40px;
    border-radius: 24px;
    background: linear-gradient(120deg, #fff0ea, #fff7f3);
}

.cr-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    background: #fff;
    border: 1px solid #eee0db;
    border-radius: 30px;
    color: var(--cr-purple);
    font-family: "DM Mono", monospace;
    font-size: 9px;
    letter-spacing: .5px;
}

.cr-eyebrow span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #7c3aed;
}

.cr-hero-content h1 {
    margin: 17px 0 14px;
    color: var(--cr-dark);
    font-family: "Plus Jakarta Sans", sans-serif;
    font-size: clamp(32px, 4vw, 47px);
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -1.5px;
}

.cr-hero-content > p {
    max-width: 510px;
    margin: 0;
    color: #55545e;
    font-size: 13px;
    line-height: 1.8;
}

.cr-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 23px;
}

.cr-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    transition: .2s ease;
}

.cr-btn-primary {
    color: #fff !important;
    background: var(--cr-gradient);
}

.cr-btn-primary:hover {
    opacity: .9;
    transform: translateY(-2px);
}

.cr-btn-secondary {
    color: var(--cr-dark) !important;
    background: #fff;
    border: 1px solid var(--cr-border);
}

.cr-btn-secondary:hover {
    border-color: var(--cr-purple);
    color: var(--cr-purple) !important;
}

.cr-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 16px;
    margin-top: 22px;
}

.cr-highlights span {
    color: #77727c;
    font-size: 9px;
}

.cr-highlights span::before {
    content: "✓";
    margin-right: 5px;
    color: var(--cr-purple);
    font-weight: 700;
}

.cr-hero-image {
    width: 100%;
}

.cr-hero-image img {
    display: block;
    width: 100%;
    height: 310px;
    object-fit: cover;
    border-radius: 17px;
}


/* CONTACT STRIP */

.cr-contact-section {
    padding: 20px 0 55px;
}

.cr-contact-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1.3fr .8fr;
    align-items: center;
    gap: 20px;
    padding: 22px 24px;
    background: #fff;
    border: 1px solid var(--cr-border);
    border-radius: 15px;
}

.cr-small-label {
    color: var(--cr-purple);
    font-family: "DM Mono", monospace;
    font-size: 9px;
    letter-spacing: 1px;
}

.cr-contact-heading h2 {
    margin: 6px 0 0;
    font-family: "Plus Jakarta Sans", sans-serif;
    font-size: 17px;
    font-weight: 700;
}

.cr-contact-link {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.cr-contact-icon {
    display: flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    border-radius: 10px;
    font-size: 16px;
}

.cr-whatsapp {
    color: #159447;
    background: #eaf8ef;
}

.cr-mail {
    color: #7c3aed;
    background: #f1eaff;
}

.cr-linkedin {
    color: #0a66c2;
    background: #eaf3ff;
}

.cr-contact-link small {
    display: block;
    margin-bottom: 4px;
    color: var(--cr-muted);
    font-size: 8px;
    letter-spacing: .5px;
}

.cr-contact-link strong {
    display: block;
    color: var(--cr-dark);
    font-size: 11px;
    overflow-wrap: anywhere;
}

.cr-contact-link:hover strong {
    color: var(--cr-purple);
}


/* JOB OPENINGS */

.cr-jobs-section {
    padding: 45px 0 65px;
    background: #f7f7f9;
}

.cr-section-heading {
    margin-bottom: 27px;
}

.cr-section-heading h2 {
    margin: 8px 0;
    font-family: "Plus Jakarta Sans", sans-serif;
    font-size: clamp(27px, 3vw, 35px);
    font-weight: 700;
    letter-spacing: -.8px;
}

.cr-section-heading p {
    margin: 0;
    color: var(--cr-muted);
    font-size: 12px;
    line-height: 1.7;
}

.cr-job-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.cr-job-card {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid var(--cr-border);
    border-radius: 14px;
    transition: border-color .2s ease;
}

.cr-job-card:hover {
    border-color: #cbb5f2;
}

.cr-job-date {
    margin-bottom: 10px;
    color: #85828e;
    font-size: 10px;
}

.cr-job-date i {
    margin-right: 5px;
    color: var(--cr-purple);
}

.cr-job-card h3 {
    margin: 0 0 15px;
    color: var(--cr-dark);
    font-family: "Plus Jakarta Sans", sans-serif;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;
}

.cr-job-detail {
    margin-bottom: 11px;
}

.cr-job-detail span {
    display: block;
    margin-bottom: 4px;
    color: var(--cr-purple);
    font-size: 10px;
    font-weight: 600;
}

.cr-job-detail p {
    margin: 0;
    color: #55545e;
    font-size: 11px;
    line-height: 1.6;
}

.cr-apply-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 9px;
    padding-top: 12px;
    border-top: 1px solid #eeeef1;
    width: 100%;
    color: var(--cr-dark);
    font-size: 11px;
    font-weight: 600;
}

.cr-apply-link i {
    color: var(--cr-purple);
    transition: transform .2s ease;
}

.cr-apply-link:hover {
    color: var(--cr-purple);
}

.cr-apply-link:hover i {
    transform: translateX(4px);
}


/* BOTTOM NOTE */

.cr-bottom-note {
    margin-top: 25px;
    text-align: center;
}

.cr-bottom-note p {
    margin: 0;
    color: var(--cr-muted);
    font-size: 12px;
}

.cr-bottom-note i {
    margin-right: 5px;
    color: var(--cr-purple);
}

.cr-bottom-note a {
    color: var(--cr-purple);
    font-weight: 600;
}


/* TABLET */

@media (max-width: 991px) {

    .cr-hero-inner {
        gap: 25px;
        padding: 30px;
    }

    .cr-hero-image img {
        height: 280px;
    }

    .cr-contact-row {
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

}


/* MOBILE */

@media (max-width: 600px) {

    .cr-container {
        padding: 0 16px;
    }

    .cr-hero {
        padding: 12px 0 25px;
    }

    .cr-hero-inner {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 25px 19px;
        border-radius: 17px;
    }

    .cr-hero-content h1 {
        font-size: 35px;
        letter-spacing: -1px;
    }

    .cr-hero-content > p {
        font-size: 12px;
    }

    .cr-buttons {
        flex-direction: column;
    }

    .cr-btn {
        width: 100%;
    }

    .cr-hero-image img {
        height: 235px;
    }

    .cr-highlights {
        gap: 8px 12px;
    }

    .cr-contact-section {
        padding: 15px 0 35px;
    }

    .cr-contact-row {
        grid-template-columns: 1fr;
        gap: 17px;
        padding: 20px;
    }

    .cr-contact-heading {
        padding-bottom: 13px;
        border-bottom: 1px solid var(--cr-border);
    }

    .cr-jobs-section {
        padding: 35px 0 45px;
    }

    .cr-job-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .cr-job-card {
        padding: 19px;
    }

    .cr-section-heading h2 {
        font-size: 29px;
    }

}

</style>
<?php require __DIR__ . '/includes/footer.php'; ?>
