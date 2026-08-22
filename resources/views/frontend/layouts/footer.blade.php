<footer class="site-footer">
    <div class="app-container">
        <div class="footer-grid">
            <div>
                <a class="footer-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/socal/logo-header.png') }}" width="330" height="72" alt="SoCalChinese.com">
                </a>
                <p>SoCalChinese.com connects the Southern California Chinese community with trusted resources, services, and opportunities.</p>
                <div class="socials" aria-label="Social links">
                    <a href="#">●</a><a href="#">●</a><a href="#">●</a><a href="#">●</a><a href="#">●</a>
                </div>
            </div>
            <div>
                <h3>Quick Links</h3>
                <a href="#">Home</a>
                <a href="#">Real Estate</a>
                <a href="#">Life Services</a>
                <a href="#">Business Directory</a>
                <a href="#">Community</a>
                <a href="#">Events</a>
                <a href="#">News</a>
                <a href="#">About Us</a>
            </div>
            <div>
                <h3>Popular Categories</h3>
                <a href="#">Attorneys</a>
                <a href="#">Doctors</a>
                <a href="#">Food & Dining</a>
                <a href="#">Senior Services</a>
                <a href="#">Tutoring</a>
                <a href="#">Solar Energy</a>
                <a href="#">Auto Repair</a>
                <a href="#">Handyman</a>
            </div>
            <div>
                <h3>About Us</h3>
                <a href="#">About SoCalChinese</a>
                <a href="#">Contact Us</a>
                <a href="#">Join Our Team</a>
                <a href="#">Advertising</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
            </div>
            <div>
                <h3>Subscribe to Our Newsletter</h3>
                <p>Get exclusive deals, local updates, and community highlights.</p>
                <form class="newsletter">
                    <input type="email" placeholder="Enter your email" aria-label="Email address">
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} SoCalChinese.com. All rights reserved.</span>
            <span>Southern California Chinese Community Resource Platform</span>
        </div>
    </div>
</footer>
