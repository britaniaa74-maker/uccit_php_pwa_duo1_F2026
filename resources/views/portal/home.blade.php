@extends('portal.layout')
@section('content')
<section class="hero">
        <div class="container">

            <h2>Welcome to the IT Department</h2>

            <p>
                Discover technology, develop new skills and prepare
                for a successful future in the world of Information Technology.
            </p>

            <a href="/courses" class="btn">
                Explore Our Courses
            </a>

        </div>
    </section>

    <!-- Introduction to the department -->
    <section class="about-section">
        <div class="container">

            <h2>About Our Department</h2>

            <p>
                The Information Technology Department at the University
                of the Commonwealth Caribbean provides students with
                opportunities to develop their knowledge and skills
                in computing, programming, networking and information systems.
            </p>

            <p>
                Our goal is to prepare students with the technical
                knowledge and practical experience needed to succeed
                in the technology industry.
            </p>

        </div>
    </section>

    <!-- Quick links to the main website sections -->
    <section class="quick-links">
        <div class="container">

            <h2>Explore Our Department</h2>

            <div class="card-container">

                <!-- Link to the staff directory -->
                <div class="info-card">
                    <h3>Faculty & Staff</h3>

                    <p>
                        Meet our department staff and learn
                        more about their roles.
                    </p>

                    <a href="/staff">View Staff</a>
                </div>

                <!-- Link to the courses page -->
                <div class="info-card">
                    <h3>Our Courses</h3>

                    <p>
                        Explore the Information Technology
                        courses offered by our department.
                    </p>

                    <a href="/courses">View Courses</a>
                </div>

                <!-- Link to admissions information -->
                <div class="info-card">
                    <h3>Admissions</h3>

                    <p>
                        Find out about admission requirements
                        and how to apply.
                    </p>

                    <a href="/admissions">Learn More</a>
                </div>

                <!-- Link to the contact page -->
                <div class="info-card">
                    <h3>Contact the HOD</h3>

                    <p>
                        Have a question? Send a message
                        to the Head of Department.
                    </p>

                    <a href="/contact">Contact Us</a>
                </div>

            <div class="info-card"><h3>Social Media</h3><p>Stay connected with UCC.</p><a href="/social">View Social Media</a></div></div>
        </div>
    </section>


@endsection