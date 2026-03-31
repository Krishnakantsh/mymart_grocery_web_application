@extends('frontend.layouts.main')

@section('title', 'MyMart: Contact Us')

@section('content')

    <style>
        /* MAIN WRAPPER */

        .contact-wrapper {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin-top: 70px;
        }

        /* LEFT CONTACT PANEL */

        .leftPart {
            background: var(--theme_color);
            color: white;
            padding: 50px 40px;
            height: 100%;
        }

        .leftPart h2 {
            font-weight: 700;
            margin-bottom: 30px;
        }

        .contact-info {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            align-items: flex-start;
        }

        .contact-info i {
            font-size: 22px;
            background: white;
            color: var(--theme_color);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* FORM */

        .contact-form {
            padding: 50px;
        }

        .contact-form input,
        .contact-form textarea {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 10px;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--theme_color);
            box-shadow: none;
        }

        /* BUTTON */

        .contact-btn {
            background: var(--theme_color);
            border: none;
            padding: 12px 35px;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }

        .contact-btn:hover {
            background: #6f871c;
        }

        /* CONTACT CARDS */

        .contact-card {
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            background: white;
            transition: 0.3s;
            border: 1px solid #eee;
            height: 100%;
        }

        .contact-card i {
            font-size: 35px;
            color: var(--theme_color);
            margin-bottom: 10px;
        }

        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        /* MAP */

       iframe {
            width: 100%;
            height: 450px;
            border: 0;
			border-radius: inherit;
        }

		.map_con{
			border: var(--theme_border);
		}

        /* MOBILE */

        @media(max-width:991px) {

            .leftPart {
                padding: 30px;
            }

            .contact-form {
                padding: 30px;
            }

        }
    </style>


    <div class="wrapper mt-5">

        <!-- Breadcrumb -->

        <div class="gambo-Breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active">Contact Us</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>



        <div class="container mt-5">

            <div class="row">

                <div class="col-lg-12 text-center mt-4">

                    <h2>Submit Customer Service Request</h2>

                    <p>If you have a question about our service or have an issue to report, please send a request and we
                        will get back to you soon.</p>

                </div>

            </div>

        </div>



        <!-- CONTACT FORM SECTION -->

        <div class="container">

            <div class="row contact-wrapper">

                <div class="col-lg-4 leftPart">

                    <h2>Contact Us</h2>

                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Address</strong>
                            <p>Agra, Uttar Pradesh, India</p>
                        </div>
                    </div>

                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <strong>Phone</strong>
                            <p>+91 9368238692</p>
                        </div>
                    </div>

                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <p>support@mymart.com</p>
                        </div>
                    </div>

                </div>


                <div class="col-lg-8 contact-form">

                    <h3 class="mb-4">Send Message</h3>

                    <form method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <input type="text" name="sendername" class="form-control" placeholder="Full Name"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="text" name="contactno" class="form-control" placeholder="Phone Number"
                                    required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <input type="email" name="emailaddress" class="form-control" placeholder="Email Address"
                                    required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <input type="text" name="sendersubject" class="form-control" placeholder="Subject"
                                    required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <textarea name="sendermessage" rows="4" class="form-control" placeholder="Your Message" required></textarea>
                            </div>

                            <div class="col-md-12">
                                <button class="contact-btn">Send Message</button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        <!-- SUPPORT CARDS -->

        <div class="container my-5 px-lg-0">

            <div class="row g-4 px-0">

                <div class="col-lg-4 col-md-6">

                    <div class="contact-card">

                        <i class="fas fa-headset"></i>

                        <h5>Customer Support</h5>

                        <p>24/7 support for your queries</p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-6">

                    <div class="contact-card">

                        <i class="fas fa-truck"></i>

                        <h5>Order Help</h5>

                        <p>Track your order easily</p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-6">

                    <div class="contact-card">

                        <i class="fas fa-credit-card"></i>

                        <h5>Payment Help</h5>

                        <p>Payment related assistance</p>

                    </div>

                </div>

            </div>

        </div>

        <div class="container my-5">

            <div class="row">

                <div class="col-lg-12 col-md-12 map_con rounded p-2">

                    <iframe src="https://maps.google.com/maps?q=agra&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>

                </div>
            </div>
        </div>



    


    </div>

@endsection
