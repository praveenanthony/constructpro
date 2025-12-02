<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="container mx-auto">
        <div class="w-full border-b bg-white">
            <div class="flex items-center justify-between px-6 py-3 gap-10">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-44 h-auto">
                </div>

                <!-- Contact & Navigation -->
                <div class="flex flex-col flex-grow border-r border-l">
                    <!-- Top Row: Contact + Social -->
                    <div class="flex justify-between items-center border-b pb-2 px-4">
                        <!-- Contact Info -->
                        <div class="flex gap-6">
                            <div class="flex items-center gap-2">
                                <div class="bg-orange-500 p-2 rounded-lg">
                                    <img src="{{ asset('icons/email1.png') }}" alt="Email" class="h-4 w-4">
                                </div>
                                <p class="text-sm text-gray-700">constructpro@gmail.com</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="bg-orange-500 p-2 rounded-lg">
                                    <img src="{{ asset('icons/location.png') }}" alt="Location" class="h-4 w-4">
                                </div>
                                <p class="text-sm text-gray-700">No. 447, Peradeniya Road, Kandy, SL</p>
                            </div>
                        </div>

                        <!-- Social Icons -->
                        <div class="flex gap-3">
                            <img src="{{ asset('icons/facebook1.png') }}" alt="Facebook"
                                class="h-3 w-3 hover:opacity-80 cursor-pointer">
                            <img src="{{ asset('icons/instagram1.png') }}" alt="Instagram"
                                class="h-3 w-3 hover:opacity-80 cursor-pointer">
                            <img src="{{ asset('icons/linkedin1.png') }}" alt="LinkedIn"
                                class="h-3 w-3 hover:opacity-80 cursor-pointer">
                            <img src="{{ asset('icons/x1.png') }}" alt="X"
                                class="h-3 w-3 hover:opacity-80 cursor-pointer">
                        </div>
                    </div>

                    <!-- Bottom Row: Navigation -->
                    <div style="display: flex; gap: 40px; padding: 12px 16px 0 16px; background-color: white;">
                        <a href="#"
                            style="color: #1F2937; font-weight: 500; text-decoration: none; transition: color 0.2s;"
                            onmouseover="this.style.color='#F97316';" onmouseout="this.style.color='#1F2937';">
                            Home
                        </a>
                        <a href="#"
                            style="color: #1F2937; font-weight: 500; text-decoration: none; transition: color 0.2s;"
                            onmouseover="this.style.color='#F97316';" onmouseout="this.style.color='#1F2937';">
                            About Us
                        </a>
                        <a href="#"
                            style="color: #1F2937; font-weight: 500; text-decoration: none; transition: color 0.2s;"
                            onmouseover="this.style.color='#F97316';" onmouseout="this.style.color='#1F2937';">
                            Resources
                        </a>
                        <a href="#"
                            style="color: #1F2937; font-weight: 500; text-decoration: none; transition: color 0.2s;"
                            onmouseover="this.style.color='#F97316';" onmouseout="this.style.color='#1F2937';">
                            Contact Us
                        </a>
                    </div>

                </div>

                <!-- Login Button -->
                <div class="flex-shrink-0">
                    <a href="{{ route('login') }}"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-medium px-5 py-2 rounded-md transition">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center container mx-auto h-[500px] gap-4">
        <!-- Hero image section -->
        <div class="w-[65%] h-full relative">
            <!-- Background image fills parent -->
            <div class="w-72 h-full" style="
            background-image: url('{{ asset('images/hero-img.png') }}');
            background-size: cover;
            background-position: center;">
            </div>

            <!-- Overlay content centered -->
            <div class="absolute inset-0 flex justify-center items-center">
                <div class="bg-opacity-75 p-3 flex flex-col gap-3 pl-32">
                    <div class="flex gap-2 items-center">
                        <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                        <p class="font-semibold text-black">Leading In Construction</p>
                    </div>
                    <h2 class="text-6xl font-bold">
                        Building Dreams <br> One Brick At A Time
                    </h2>
                    <p>
                        Our diverse portfolio represents decades of construction experience backed by a passion for
                        quality, outstanding client service and the latest industry.
                    </p>
                    <button
                        class="flex py-1 pl-4 pr-2 bg-orange-500 text-white w-fit font-semibold gap-14 items-center">
                        <p>SEE IT IN ACTION</p>
                        <img src="{{ asset('icons/arrow1.png') }}" alt="" class="w-8 h-8">
                    </button>
                </div>
            </div>
        </div>

        <!-- Right section -->
        <div class="w-[35%] h-full bg-[#1E2023] flex flex-col justify-center p-8">
            <div class="flex gap-5 items-center border-b">
                <p class="text-orange-500 text-9xl">30</p>
                <p class="text-white text-lg">YEARS OF <br>EXPERIENCE</p>
            </div>
            <div class="mt-5">
                <p class="text-white">
                    We recognize our primary asset is people. We work with our clients as a team. Mutual respect
                    provides the function for our success.
                </p>
            </div>
            <div class="mt-5 flex gap-8">
                <p class="w-2 h-2 bg-orange-500"></p>
                <p class="w-2 h-2 bg-white"></p>
            </div>
        </div>
    </div>

    <div class="container mx-auto">
        <img src="{{ asset('images/hero.png') }}" alt="" class="h-[400px] w-full">
    </div>

    <div class="container mx-auto flex gap-5 justify-between">
        <div class="w-[20%] flex items-end -mb-10 z-10">
            <img src="{{ asset('images/home1.png') }}" alt="">
        </div>
        <div class="w-[70%] flex flex-col gap-5 py-20">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                <p class="font-semibold text-black">About Our Construction</p>
            </div>
            <h2 class="text-4xl md:text-6xl font-bold text-black">
                World’s Largest and Trusted <br> Construction Company
            </h2>
            <p class="text-gray-700">
                Collaborating with architects and engineers, we develop detailed plans and blueprints. We focus on
                functionality, aesthetics, and compliance with local building codes. We build not just structures, but
                lasting relationships with our clients. We deliver projects that stand the test of time, combining
                craftsmanship with innovation.
            </p>
            <button class="flex py-1 pl-4 pr-2 bg-orange-500 text-white w-fit font-semibold gap-14 items-center">
                <span>READ MORE</span>
                <img src="{{ asset('icons/arrow1.png') }}" alt="Arrow" class="w-6 h-6">
            </button>
        </div>
        <div class="w-[5%]">
            <img src="{{ asset('images/home2.png') }}" alt="">
        </div>
    </div>

    <div class="container mx-auto">
        <img src="{{ asset('images/image2.png') }}" alt="" class="h-[400px] w-full">
    </div>

    <div class="bg-[#D9D9D980] py-10 container mx-auto px-6 pb-40">
        <div class="flex flex-col md:flex-row items-center gap-10">

            <!-- Left Content -->
            <div class="md:w-[60%] w-full space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                    <p class="font-semibold text-black uppercase tracking-wide">What We Offer</p>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-black leading-tight">
                    We Provide Excellent Service <br> To Our Customers
                </h2>
                <p class="text-gray-700 text-lg">
                    Graviton Construction is dedicated to being a trusted partner for all your construction needs.
                </p>
            </div>

            <!-- Right Image & Button -->
            <div class="md:w-[40%] w-full relative flex flex-col items-end justify-center gap-5 rounded-lg overflow-hidden min-h-[400px]"
                style="background-image: url('{{ asset('images/image4.png') }}'); background-size: cover; background-position: center;">

                <!-- Foreground Image -->
                <img src="{{ asset('images/image3.png') }}" alt="Service" class="w-64 object-contain z-10 mr-5">

                <!-- Button -->
                <button
                    class="flex items-center gap-3 bg-orange-500 text-white font-semibold px-5 py-2 rounded-md mr-5 mb-8 hover:bg-orange-600 transition z-10">
                    <span class="whitespace-nowrap">VIEW ALL SERVICES</span>
                    <img src="{{ asset('icons/arrow1.png') }}" alt="Arrow" class="w-6 h-6">
                </button>

            </div>

        </div>
    </div>

    <div class="flex gap-5 -mt-44 container mx-auto px-5">
        <div class=" bg-white w-1/4 rounded-lg">
            <div class="p-5">
                <p class="pb-1 border-b font-semibold">Building Construction</p>
                <p class="mt-3">
                    Our post-construction services gives you peace of mind knowing that we are still here for you even
                    after
                    by ConStructPro construction
                </p>
                <p class="flex gap-5 font-semibold mt-3">
                    VIEW MORE <img src="{{ asset('icons/Arrow2.png') }}" alt="">
                </p>
            </div>

            <div>
                <img src="{{ asset('images/service1.png') }}" alt="">
            </div>
        </div>
        <div class=" bg-white w-1/4 rounded-lg">
            <div class="p-5">
                <p class="pb-1 border-b font-semibold">Building Construction</p>
                <p class="mt-3">
                    Our post-construction services gives you peace of mind knowing that we are still here for you even
                    after
                    by ConStructPro construction
                </p>
                <p class="flex gap-5 font-semibold mt-3">
                    VIEW MORE <img src="{{ asset('icons/Arrow2.png') }}" alt="">
                </p>
            </div>

            <div>
                <img src="{{ asset('images/service2.png') }}" alt="">
            </div>
        </div>
        <div class=" bg-white w-1/4 rounded-lg">
            <div class="p-5">
                <p class="pb-1 border-b font-semibold">Architecture Design</p>
                <p class="mt-3">
                    Our post-construction services gives you peace of mind knowing that we are still here for you even
                    after by ConStructPro
                    construction
                </p>
                <p class="flex gap-5 font-semibold mt-3">
                    VIEW MORE <img src="{{ asset('icons/Arrow2.png') }}" alt="">
                </p>
            </div>

            <div>
                <img src="{{ asset('images/service3.png') }}" alt="">
            </div>
        </div>
        <div class=" bg-white w-1/4 rounded-lg">
            <div class="p-5">
                <p class="pb-1 border-b font-semibold">Flooring & Roofing</p>
                <p class="mt-3">
                    ConStructPro offers both emergency roof leak and non-emergency roof repair services to both
                    commercial by ConStructPro
                </p>
                <p class="flex gap-5 font-semibold mt-3">
                    VIEW MORE <img src="{{ asset('icons/Arrow2.png') }}" alt="">
                </p>
            </div>

            <div>
                <img src="{{ asset('images/service4.png') }}" alt="">
            </div>
        </div>
    </div>

    <div class="mt-16 container mx-auto flex flex-col items-center">
        <!-- Top text -->
        <div class="flex gap-2 items-center mb-3">
            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
            <p class="font-semibold text-black text-lg">Constructpro since 1995</p>
        </div>

        <!-- Heading -->
        <h2 class="text-4xl font-bold mb-3 text-center">Building Your Visions. Creating Reality</h2>

        <!-- Intro paragraph -->
        <p class="font-semibold text-center max-w-4xl mb-3 text-gray-700">
            Developed in close collaboration with our partners and clients, combining industry knowledge, decades of
            experience, ingenuity, and adaptability to deliver excellence to our clients.
        </p>

        <!-- Description paragraph -->
        <p class="text-center max-w-5xl text-gray-600 leading-relaxed">
            We build multi-family and affordable housing communities, industrial facilities, public and private
            healthcare
            facilities, fitness centers, and office buildings. We improve the supply chain management process, increase
            operational efficiencies, and build environments that foster creativity. Our commitment to sustainable
            construction helps improve the communities in which we build.
        </p>

        <!-- Divider line -->
        <div class="flex items-center justify-center mt-6 w-full max-w-4xl">
            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
            <div class="h-[1px] flex-1 bg-gray-500"></div>
            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
        </div>

    </div>

    <div class="mt-8 container mx-auto flex gap-5">
        <div class="w-1/4 items-center flex flex-col gap-3 p-5">
            <img src="{{ asset('icons/Safety.png') }}" alt="">
            <p class="font-bold">Health & Safety</p>
            <p class="text-center">Simple actions make a difference. It starts and ends with each employee striving to
                work safer every
                single day so they can return.</p>
        </div>
        <div class="w-1/4 items-center flex flex-col gap-3 p-5">
            <img src="{{ asset('icons/Engineer.png') }}" alt="">
            <p class="font-bold">Professional Ethics</p>
            <p class="text-center">Integrity is one of Graviton core values – we are committed to acting beyond reproach
                in all matters and to doing what is ethical.</p>
        </div>
        <div class="w-1/4 items-center flex flex-col gap-3 p-5">
            <img src="{{ asset('icons/Construction.png') }}" alt="">
            <p class="font-bold">Experience & Quality</p>
            <p class="text-center">We has a reputation for delivering quality products and services. That’s because our
                employees work together.</p>
        </div>
        <div class="w-1/4 items-center flex flex-col gap-3 p-5">
            <img src="{{ asset('icons/environmental.png') }}" alt="">
            <p class="font-bold">Environmental Protection</p>
            <p class="text-center">Graviton is committed to conducting business in an environmentally responsible way.
                By producing recycled materials.</p>
        </div>
    </div>

    <div class="-mt-32 container mx-auto">
        <img src="{{ asset('images/image5.png') }}" alt="" class="w-full">
    </div>

    <div class="container mx-auto flex gap-5 bg-black text-white p-8">
        <div class="w-[60%]">
            <div class="flex gap-2 items-center mb-3">
                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                <p class="font-semibold">Constructpro since 1995</p>
            </div>
            <h2 class="text-5xl">Expert construction within your budget.</h2>
        </div>
        <div class="w-[40%]">
            <h2 class="text-6xl text-orange-500 font-extrabold mb-5">3,000+</h2>
            <p class="text-lg">Completed Projects</p>
        </div>
    </div>
    <div class="flex container mx-auto">
        <img src="{{ asset('images/image 17.png') }}" alt="" class="w-1/3">
        <img src="{{ asset('images/image 18.png') }}" alt="" class="w-1/3">
        <img src="{{ asset('images/image 19.png') }}" alt="" class="w-1/3">
    </div>
    <div class="flex container mx-auto justify-between bg-[#1E2023] h-28 items-center px-5">
        <div class="flex gap-8">
            <p class="w-1 h-1 bg-orange-500"></p>
            <p class="w-1 h-1 bg-white"></p>
            <p class="w-1 h-1 bg-white"></p>
            <p class="w-1 h-1 bg-white"></p>
        </div>
        <div>
            <button class="flex py-1 pl-4 pr-2 bg-orange-500 text-white w-fit font-semibold gap-14 items-center">
                <p>VIEW ALL PROJECTS</p>
                <img src="{{ asset('icons/arrow1.png') }}" alt="" class="w-8 h-8">
            </button>
        </div>
    </div>

    <section class="py-16 bg-white text-black">
        <div class="container mx-auto px-6 space-y-10">

            <!-- Header -->
            <div class="text-center space-y-4 max-w-2xl mx-auto">
                <h3 class="text-3xl font-bold text-gray-800">Articles & Blog Posts</h3>
                <p class="text-gray-600">
                    Bring to the table win-win survival strategies to ensure proactive domination.
                    At the end of the day, going forward, a new normal that has evolved from generation.
                </p>
            </div>

            <!-- Blog Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

                <!-- Blog Card 1 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow hover:shadow-lg transition-all duration-300">
                    <img src="{{ asset('images/image 21.png') }}" alt="Home Improvements"
                        class="w-full h-56 object-cover">
                    <div class="p-6 space-y-3">
                        <p
                            class="text-lg font-semibold text-gray-800 hover:text-orange-500 cursor-pointer transition-colors">
                            Home Improvements that will save you money this winter
                        </p>
                        <p class="text-gray-600 text-sm">
                            Upgrade insulation, seal windows, and install smart thermostats to reduce heating costs
                            and improve comfort throughout the winter season.
                        </p>
                        <a href="#" class="inline-block text-orange-500 font-medium hover:underline">Read More →</a>
                    </div>
                </div>

                <!-- Blog Card 2 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow hover:shadow-lg transition-all duration-300">
                    <img src="{{ asset('images/image 22.png') }}" alt="Renovations" class="w-full h-56 object-cover">
                    <div class="p-6 space-y-3">
                        <p
                            class="text-lg font-semibold text-gray-800 hover:text-orange-500 cursor-pointer transition-colors">
                            Home renovations with no fuss
                        </p>
                        <p class="text-gray-600 text-sm">
                            Simplify your renovation with budget-friendly updates, minimal disruption,
                            and quick improvements that boost comfort, functionality, and home value instantly.
                        </p>
                        <a href="#" class="inline-block text-orange-500 font-medium hover:underline">Read More →</a>
                    </div>
                </div>

                <!-- Blog Card 3 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow hover:shadow-lg transition-all duration-300">
                    <img src="{{ asset('images/image 23.png') }}" alt="Aviation Construction"
                        class="w-full h-56 object-cover">
                    <div class="p-6 space-y-3">
                        <p
                            class="text-lg font-semibold text-gray-800 hover:text-orange-500 cursor-pointer transition-colors">
                            Aviation construction reaching new heights
                        </p>
                        <p class="text-gray-600 text-sm">
                            Innovative technologies and sustainable designs are propelling aviation construction
                            forward,
                            enhancing safety, efficiency, and environmental responsibility across the globe.
                        </p>
                        <a href="#" class="inline-block text-orange-500 font-medium hover:underline">Read More →</a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <footer class="bg-[#1f2124] text-white">
        <div class="container mx-auto px-6 pt-12 space-y-12">

            <!-- CTA Section -->
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="lg:w-1/2 flex flex-col gap-5 text-center lg:text-left">
                    <h2 class="text-3xl font-semibold">Ready To Work Together?</h2>
                    <p class="text-gray-300">
                        Whether you have a project in mind and you’re looking for a reliable construction partner or
                        you’re looking to take the next step in your career, we want to hear from you!
                    </p>

                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                        <button
                            class="flex items-center justify-between gap-4 bg-orange-500 hover:bg-orange-600 text-white font-semibold pl-6 pr-2 py-2 transition-all">
                            <span>SEE IT IN ACTION</span>
                            <img src="{{ asset('icons/arrow1.png') }}" alt="arrow" class="w-6 h-6">
                        </button>

                        <button
                            class="flex items-center justify-between gap-4 bg-white hover:bg-gray-200 text-black font-semibold pl-6 pr-2 py-2 transition-all">
                            <span>CONTACT US</span>
                            <img src="{{ asset('icons/arrow1.png') }}" alt="arrow" class="w-6 h-6">
                        </button>
                    </div>
                </div>

                <div class="lg:w-1/2">
                    <img src="{{ asset('images/footer.png') }}" alt="Construction"
                        class="w-full h-[300px] object-cover rounded-lg">
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-700"></div>

            <!-- Footer Bottom Section -->
            <div class="flex flex-col md:flex-row justify-between gap-10">
                <!-- Logo + Socials -->
                <div class="flex flex-col items-center md:items-start gap-4">
                    <img src="{{ asset('icons/logo.png') }}" alt="Logo" class="w-32">
                    <div class="flex gap-4">
                        <img src="{{ asset('icons/facebook.png') }}" alt="Facebook"
                            class="w-6 h-6 cursor-pointer hover:opacity-80">
                        <img src="{{ asset('icons/instagram.png') }}" alt="Instagram"
                            class="w-6 h-6 cursor-pointer hover:opacity-80">
                        <img src="{{ asset('icons/linkedin.png') }}" alt="LinkedIn"
                            class="w-6 h-6 cursor-pointer hover:opacity-80">
                        <img src="{{ asset('icons/x.png') }}" alt="X (Twitter)"
                            class="w-6 h-6 cursor-pointer hover:opacity-80">
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="flex flex-col gap-4">
                    <h3 class="text-lg font-semibold text-orange-500">Contact Details</h3>

                    <div class="flex items-start gap-3">
                        <img src="{{ asset('icons/Icons (1).png') }}" alt="Location" class="w-5 h-5 mt-1">
                        <span>No. 447, Peradeniya Road, Kandy, SL</span>
                    </div>

                    <div class="flex items-start gap-3">
                        <img src="{{ asset('icons/Icons.png') }}" alt="Email" class="w-5 h-5 mt-1">
                        <span>constructpro@gmail.com</span>
                    </div>

                    <div class="flex items-start gap-3">
                        <img src="{{ asset('icons/Phone (1).png') }}" alt="Phone" class="w-5 h-5 mt-1">
                        <span>+94 77 134 7137 | +94 78 198 6021</span>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="flex flex-col gap-4 w-full md:w-1/3">
                    <h3 class="text-lg font-semibold text-orange-500">Newsletter</h3>
                    <p class="text-gray-300 text-sm">
                        Subscribe to receive the latest news from us — we make sure not to spam your inbox.
                    </p>
                    <form class="flex gap-2">
                        <input type="email" placeholder="Your Email Address"
                            class="w-full px-4 py-2 rounded-full text-black bg-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required>
                        <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 px-5 py-2 rounded-full font-semibold transition-all">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-700 pt-6 text-center text-sm text-gray-400">
                © {{ date('Y') }} ConstructPro. All rights reserved.
            </div>
        </div>
    </footer>

</body>

</html>
