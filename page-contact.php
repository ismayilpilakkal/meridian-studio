<?php
/*
Template Name: Contact Page
*/
get_header();
?>

<main class="site-main">

    <section class="contact-section">

        <!-- Left Side -->
        <div class="contact-info">

            <span class="label">GET IN TOUCH</span>

            <h1>Let's build something good.</h1>

            <p>
                Tell us a little about your project and we'll be back
                within two working days.
            </p>

            <div class="contact-meta">
                <span>EMAIL</span>
                <h3>hello@meridian.studio</h3>
            </div>

            <div class="contact-meta">
                <span>STUDIO</span>
                <h3>14 Calder Lane, Bristol</h3>
            </div>

        </div>

        <!-- Right Side -->
        <div class="contact-form-wrapper">

            <form class="contact-form">

                <div class="form-row">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text">
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email">
                    </div>
                </div>

                <div class="form-group">
                    <label>Company</label>
                    <input type="text">
                </div>

                <div class="form-group">
                    <label>Project budget</label>

                    <select>
                        <option>Select a range</option>
                        <option>$5k - $10k</option>
                        <option>$10k - $25k</option>
                        <option>$25k+</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Message *</label>
                    <textarea rows="6"></textarea>
                </div>

                <div class="form-footer">
                    <p>* required — inline validation on blur & submit</p>

                    <button type="submit" class="btn-primary">
                        Send enquiry →
                    </button>
                </div>

            </form>

        </div>

    </section>

</main>

<?php get_footer(); ?>