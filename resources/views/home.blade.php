<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malloum Soultan Sabi | Portfolio</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @if(session('success'))

    <p style="color:lightgreen;">
        {{ session('success') }}
    </p>

@endif
</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="logo">MSS</div>

        <ul class="nav-links">

            <li><a href="#about">About</a></li>
            <li><a href="#education">Education</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#experience">Experience</a></li>
            <li><a href="#contact">Contact</a></li>

        </ul>
        <button id="darkBtn">
    🌙
</button>

        <div class="menu-toggle">
            <i class="fa-solid fa-bars"></i>
        </div>

    </nav>

    <!-- HERO -->

    <header class="hero" id="about">

        <div class="container hero-content">

            <div class="hero-image">

                <img src="{{ asset('images/profile.jpg') }}" alt="Profile">

            </div>

            <div class="hero-text">

                <h1>MALLOUM SOULTAN SABI</h1>

                <h2>
                    I'm a <span class="typing"></span>
                </h2>

                <p>
                    Passionate Computer Engineering student specializing
                    in web development and modern technologies.
                </p>

                <div class="social-icons">

    <!-- WhatsApp -->
    <a href="https://wa.me/905421094031" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Facebook -->
    <a href="https://facebook.com/sabimalloumsoultan" target="_blank">
        <i class="fab fa-facebook"></i>
    </a>

    <!-- Instagram -->
    <a href="https://instagram.com/sabimalloumsoultan" target="_blank">
        <i class="fab fa-instagram"></i>
    </a>

    <!-- LinkedIn -->
    <a href="https://linkedin.com/in/sabi-malloum-soultan" target="_blank">
        <i class="fab fa-linkedin"></i>
    </a>

    <!-- GitHub -->
    <a href="https://github.com/malloumsabi" target="_blank">
        <i class="fab fa-github"></i>
    </a>

</div>

                <a href="#" class="btn">
                    Download CV
                </a>

            </div>

        </div>

    </header>

    <!-- EDUCATION -->

    <section class="section" id="education">

        <div class="container">

            <h2>Education</h2>

            <div class="card">
                <h3>Baccalaureate Degree</h3>
                <span>2021</span>
            </div>

            <div class="card">
                <h3>Turkish Language Program</h3>
                <span>2022</span>
            </div>

            <div class="card">
                <h3>English Language Program</h3>
                <span>2023</span>
            </div>

            <div class="card">
                <h3>Computer Engineering</h3>
                <span>2023 - Present</span>
            </div>

        </div>

    </section>

    <!-- SKILLS -->

    <section class="section dark" id="skills">

        <div class="container">

            <h2>Technical Skills</h2>

            <div class="skills">

                <div class="skill">HTML</div>
                <div class="skill">CSS</div>
                <div class="skill">JavaScript</div>
                <div class="skill">PHP</div>
                <div class="skill">Laravel</div>
                <div class="skill">Angular</div>
                <div class="skill">React</div>
                <div class="skill">MySQL</div>
                <div class="skill">PostgreSQL</div>

            </div>

        </div>

    </section>

    <!-- EXPERIENCE -->

    <section class="section" id="experience">

        <div class="container">

            <h2>Experience</h2>

            <div class="card">

                <h3>Syntalsoft Internship</h3>

                <span>2025 - 2 Months</span>

                <p>
                    Worked on web technologies and software development projects.
                </p>

            </div>

        </div>

    </section>

    <!-- CONTACT -->

    <section class="section dark" id="contact">

        <div class="container">

            <h2>Contact Me</h2>

            <form action="/contact" method="POST" class="contact-form">

                @csrf

                <input type="text" name="name" placeholder="Your Name">

                <input type="email" name="email" placeholder="Your Email">

                <textarea name="message" placeholder="Your Message"></textarea>

                <button type="submit" class="btn">
                    Send Message
                </button>

            </form>

        </div>

    </section>

    <footer>

        <p>
            © 2026 MALLOUM SOULTAN SABI
        </p>

    </footer>

    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>