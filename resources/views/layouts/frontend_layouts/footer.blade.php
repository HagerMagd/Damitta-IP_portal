 <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- Company Info -->
                <div class="footer-company">
                    <div class="footer-logo">
                        <div class="logo-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span class="logo-text">Damietta IP Portal</span>
                    </div>
                    <p class="footer-description">
                        Securing intellectual property and academic research through blockchain technology. 
                        Empowering universities and researchers with tamper-proof certification and verification.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('home') }}#process">How it works</a></li>
                        <li><a href="{{ route('home') }}#blockchain">Blockchain record</a></li>
                        <li><a href="{{ route('home') }}#certificate">Certificate</a></li>
                    </ul>
                </div>
                
                <!-- Support -->
                <div class="footer-links">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    </ul>
                </div>
                
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Damietta IP Portal. All rights reserved. Powered by blockchain technology.</p>
            </div>
        </div>
    </footer>
