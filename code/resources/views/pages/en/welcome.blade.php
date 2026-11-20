@extends('layouts.landing')


@section('title')
AI Restaurant Management Software: Reservations, Marketing & Operations | Ristora.app
@endsection

@section('meta_description')
All-in-one AI restaurant software with automated phone reservations, WhatsApp and email marketing, gift cards, takeaway, digital menu and table management.
@endsection

@section('og_title')
AI Restaurant Management Software: Reservations, Marketing & Operations | Ristora.app
@endsection

@section('og_description')
All-in-one restaurant software with automated reservations, WhatsApp and email marketing, AI, gift cards, takeaway, digital menu and Operations.
@endsection

@section('meta_keywords')
restaurant management software, restaurant software, AI restaurant software, restaurant app, restaurant reservations, automated phone reservations, restaurant phone system, restaurant IVR, restaurant marketing, WhatsApp marketing for restaurants, email marketing for restaurants, restaurant gift cards, restaurant loyalty program, restaurant takeaway, digital menu for restaurants, table management, POS and order management, restaurant KDS, table ordering, restaurant customer management, smart purchasing list, staff scheduling, employee time tracking, restaurant analytics, fiscal printer
@endsection


@section('content')

@include('layouts.sidebar.landing')

<div class="main-content !p-0 landing-main dark:text-defaulttextcolor/70">

    <style>
        body {
            font-size: 1.1rem;
        }

        h6 {
            font-size: 1.2rem;
        }

        [data-nav-layout=horizontal] .landing-body .landing-banner {
            background-image: url('{{asset('assets/images/media/landing/banner-landing-home.jpg')}}');
        }

        [data-nav-layout=horizontal] .landing-body .featur-icon {
            width: 125px;
            height: 125px;
        }

        div#mission-cards div.box {
            background-color: #c1d8ff;
        }
    </style>

    <div class="landing-banner" id="home">
        <section class="section !pt-[6rem]">
            <div class="container !pt-[5rem]">
                <div class="flex justify-center">

                    <div>
                        <div class="py-4 mt-28 pb-4 text-center">
                            <div class="mb-3 flex justify-center">
                                <a href="/en"><img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app" class="mx-auto w-[min(24rem,80vw)]" /></a>
                            </div>
                        </div>
                        <div class="py-4 pb-4 text-center">
                            <p class="landing-banner-heading mb-3 cursor-default">The winning venue suite.</p>
                        </div>
                        <div class="py-14 pb-4 text-center">
                           <a href="#features" class="ti-btn-success border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                                Learn more
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70  section-bg " id="features">
        <div class="container text-center position-relative">
            <p class="text-[0.75rem] font-semibold text-success mb-1">
                <span class="landing-section-heading">Features</span>
            </p>
            <div class="landing-title"></div>
            <h2 class="font-semibold mb-2">Restaurant App: key features</h2>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-textmuted fs-15 mb-5 font-normal">
                        Integrate all the tools you need to simplify daily work, reduce waste, retain customers, and increase bookings.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-x-6 justify-center">
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6 justify-evenly">

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/ai-assistant"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#9bf63c"></circle>

                                            <path fill="#8E44AD" d="M20 38h88v36H80l-8 14 3-10H20z"></path>

                                            <path fill="#FFF" d="M35 48h58v16H70l-4 7 1-5H35z"></path>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            AI Assistant
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Use artificial intelligence for proactive suggestions, automated responses, and process optimization.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/customers-management-and-marketing"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 128 128" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="63.5" fill="#54C0EB"></circle>
                                            <path fill="#84DBFF" d="M19.2,109c11.5,11.4,27.3,18.5,44.8,18.5c17.5,0,33.3-7.1,44.8-18.5H19.2z">
                                            </path>
                                            <rect width="19.6" height="10.4" x="54.2" y="92.7" fill="#FFF"></rect>
                                            <rect width="19.6" height="2.3" x="54.2" y="92.7" fill="#E6E9EE"></rect>
                                            <path fill="#E6E9EE" d="M82.2,109H45.8l0,0c0-3.3,2.7-6,6-6h24.4C79.5,103.1,82.2,105.7,82.2,109L82.2,109z">
                                            </path>
                                            <path fill="#324A5E" d="M103,92.7H25c-2.4,0-4.4-2-4.4-4.4V34.7c0-2.4,2-4.4,4.4-4.4h78c2.4,0,4.4,2,4.4,4.4v53.7   C107.4,90.7,105.4,92.7,103,92.7z">
                                            </path>
                                            <path fill="#FFF" d="M20.6,84v4.4c0,2.4,1.9,4.3,4.3,4.3H103c2.4,0,4.3-1.9,4.3-4.3V84H20.6z">
                                            </path>
                                            <rect width="80.3" height="46.9" x="23.9" y="33.4" fill="#FFF"></rect>
                                            <circle cx="100.3" cy="88.3" r="2" fill="#FF7058"></circle>
                                            <circle cx="94.7" cy="88.3" r="2" fill="#4CDBC4"></circle>
                                            <circle cx="89.1" cy="88.3" r="2" fill="#54C0EB"></circle>
                                            <rect width="9.7" height="27.7" x="32.3" y="46.7" fill="#ACB3BA"></rect>
                                            <rect width="9.7" height="15.8" x="45.7" y="58.7" fill="#4CDBC4"></rect>
                                            <rect width="9.7" height="23.1" x="59.1" y="51.3" fill="#FFD05B"></rect>
                                            <rect width="9.7" height="35.7" x="72.6" y="38.7" fill="#84DBFF"></rect>
                                            <rect width="9.7" height="8.1" x="86" y="66.3" fill="#FF7058"></rect>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Customer Management & Marketing
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Create targeted communications, send coupons, and build customer loyalty based on their reviews and preferences.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/bookings"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 128 128" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="63.5" fill="#54C0EB"></circle>
                                            <path fill="#FFF" d="M42.2,96H23.6c-1.6,0-2.8-1.3-2.8-2.8V34.8c0-1.6,1.3-2.8,2.8-2.8h18.6c1.6,0,2.8,1.3,2.8,2.8v58.3   C45.1,94.7,43.8,96,42.2,96z">
                                            </path>
                                            <rect width="18.7" height="36.8" x="23.6" y="35.8" fill="#4CDBC4">
                                            </rect>
                                            <circle cx="32.9" cy="83.9" r="7.2" fill="#E6E9EE"></circle>
                                            <circle cx="32.9" cy="83.9" r="5" fill="#324A5E"></circle>
                                            <path fill="#FFF" d="M68.8,96H50.2c-1.6,0-2.8-1.3-2.8-2.8V34.8c0-1.6,1.3-2.8,2.8-2.8h18.6c1.6,0,2.8,1.3,2.8,2.8v58.3   C71.6,94.7,70.4,96,68.8,96z">
                                            </path>
                                            <rect width="18.7" height="36.8" x="50.1" y="35.8" fill="#FF7058">
                                            </rect>
                                            <circle cx="59.5" cy="83.9" r="7.2" fill="#E6E9EE"></circle>
                                            <circle cx="59.5" cy="83.9" r="5" fill="#324A5E"></circle>
                                            <path fill="#FFF" d="M109,92.7l-18,4.6c-1.5,0.4-3.1-0.5-3.5-2.1L73.2,38.7c-0.4-1.5,0.5-3.1,2.1-3.5l18-4.6   c1.5-0.4,3.1,0.5,3.5,2.1l14.3,56.5C111.5,90.8,110.6,92.4,109,92.7z">
                                            </path>
                                            <rect width="18.7" height="36.8" x="80.4" y="36.1" fill="#FFD05B" transform="rotate(-14.193 89.778 54.551)"></rect>
                                            <circle cx="97" cy="83.2" r="7.2" fill="#E6E9EE"></circle>
                                            <circle cx="97" cy="83.2" r="5" fill="#324A5E"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Booking Management
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Create booking forms for your customers, integrate them into your website and ads to increase your reservations.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/phone-switchboard-for-automatic-reservations"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 128 128" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="63.5" fill="#FFD05B"></circle>
                                            <path fill="#FFF" d="M30,103.8l0-79.7c0-1.8,1.5-3.3,3.3-3.3h50.1l0,11.4c0,1.8,1.5,3.3,3.3,3.3H98l0,68.3   c0,1.8-1.5,3.3-3.3,3.3H33.3C31.5,107.1,30,105.6,30,103.8z">
                                            </path>
                                            <path fill="#E6E9EE" d="M83.3,20.9h11.4c1.8,0,3.3,1.5,3.3,3.3l0,11.4H86.6c-1.8,0-3.3-1.5-3.3-3.3L83.3,20.9z">
                                            </path>
                                            <path fill="#CED5E0" d="M83.3,20.9h11.4c1.8,0,3.3,1.5,3.3,3.3l0,11.4L83.3,20.9z"></path>
                                            <rect width="54.6" height="2.4" x="36.7" y="50.7" fill="#E6E9EE"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="58.2" fill="#E6E9EE"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="65.8" fill="#E6E9EE"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="73.4" fill="#E6E9EE"></rect>
                                            <rect width="23.5" height="2.4" x="67.8" y="80.9" fill="#84DBFF"></rect>
                                            <rect width="23.5" height="2.4" x="67.8" y="88.5" fill="#84DBFF"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="43.1" fill="#E6E9EE"></rect>
                                            <rect width="29.6" height="2.4" x="36.7" y="35.6" fill="#84DBFF"></rect>
                                            <path fill="#FF7058"
                                                  d="M41.1,83.3c-4.4,4.4-4.4,11.5,0,15.9s11.5,4.4,15.9,0c4.4-4.4,4.4-11.5,0-15.9   C52.6,78.9,45.5,78.9,41.1,83.3z M41.9,84.1c3.4-3.4,8.7-3.8,12.6-1.3l-1.6,1.6c-3-1.7-6.9-1.3-9.5,1.2c-2.6,2.6-3,6.5-1.2,9.5   l-1.6,1.6C38.1,92.8,38.5,87.5,41.9,84.1z M43.1,94.3c-1.3-2.5-0.9-5.7,1.2-7.7c2.1-2.1,5.2-2.5,7.7-1.2L43.1,94.3z M54.9,88.2   c1.3,2.5,0.9,5.7-1.2,7.7c-2.1,2.1-5.2,2.5-7.7,1.2L54.9,88.2z M56.1,98.3c-3.4,3.4-8.7,3.8-12.6,1.3l1.6-1.6   c3,1.7,6.9,1.3,9.5-1.2c2.6-2.6,3-6.5,1.2-9.5l1.6-1.6C60,89.6,59.5,94.9,56.1,98.3z">
                                            </path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Phone Switchboard
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            With IVR, you never miss a call and can direct customers to booking forms or to the phone.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/supplier-orders-and-shopping-list"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="64" fill="#42A3DB"></circle>
                                            <path fill="#347CBE" d="M85.5 26.6 66.1 61 33.3 98.6 62.6 128H64c33.7 0 61.3-26 63.8-59.1L85.5 26.6z">
                                            </path>
                                            <path fill="#CD2F30" d="M73.1 57.7h-16c3.6 18.7 11.1 36.6 22.1 52.5.3-5 1-9.8 1.8-14.5 4.6 1.3 9.2 2.3 13.7 3-9.7-12.2-17-26.1-21.6-41z">
                                            </path>
                                            <path fill="#F04D45" d="M54.9 57.7c-4.6 15-11.9 28.9-21.6 40.9 4.5-.7 9.1-1.7 13.7-3 .9 4.7 1.5 9.5 1.8 14.5 11-15.9 18.4-33.8 22.1-52.5h-16z">
                                            </path>
                                            <path fill="#FFF"
                                                  d="M93.5 52c1.8-1.8 1.8-4.7 0-6.5-1.3-1.3-1.7-3.3-1-5 1-2.4-.1-5-2.5-6-1.7-.7-2.8-2.4-2.8-4.3 0-2.5-2.1-4.6-4.6-4.6-1.9 0-3.5-1.1-4.3-2.8-1-2.4-3.7-3.5-6-2.5-1.7-.7-3.7.3-5-1-1.8-1.8-4.7-1.8-6.5 0-1.3 1.3-3.3 1.7-5 1-2.4-1-5 .1-6 2.5-.7 1.7-2.4 2.8-4.3 2.8-2.5 0-4.6 2.1-4.6 4.6 0 1.9-1.1 3.5-2.8 4.3-2.4 1-3.5 3.7-2.5 6 .7 1.7.3 3.7-1 5-1.8 1.8-1.8 4.7 0 6.5 1.3 1.3 1.7 3.3 1 5-1 2.4.1 5 2.5 6 1.7.7 2.8 2.4 2.8 4.3 0 2.5 2.1 4.6 4.6 4.6 1.9 0 3.5 1.1 4.3 2.8 1 2.4 3.7 3.5 6 2.5 1.7-.7 3.7-.3 5 1 1.8 1.8 4.7 1.8 6.5 0 1.3-1.3 3.3-1.7 5-1 2.4 1 5-.1 6-2.5.7-1.7 2.4-2.8 4.3-2.8 2.5 0 4.6-2.1 4.6-4.6 0-1.9 1.1-3.5 2.8-4.3 2.4-1 3.5-3.7 2.5-6-.7-1.7-.3-3.7 1-5z">
                                            </path>
                                            <path fill="#FFCD0A" d="M64 70.8c-12.2 0-22.1-9.9-22.1-22.1 0-12.2 9.9-22.1 22.1-22.1 12.2 0 22.1 9.9 22.1 22.1 0 12.2-9.9 22.1-22.1 22.1z">
                                            </path>
                                            <path fill="#FFF" d="M59.9 61c-.6 0-1.1-.2-1.5-.7l-8.3-9.2c-.7-.8-.7-2.1.1-2.8.8-.7 2.1-.7 2.8.1l6.7 7.5 15.1-18.8c.7-.9 2-1 2.8-.3.9.7 1 2 .3 2.8L61.4 60.2c-.3.5-.9.8-1.5.8z">
                                            </path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Smart Shopping List
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Schedule automatic supplier orders, compare prices, and optimize purchases without waste.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/calendar-with-reminders"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#4CDBC4"></circle>

                                            <path fill="#3BB39B" d="M30 40h68v38H30z"></path>

                                            <path fill="#FFF" d="M38 46h52v26H38z"></path>

                                            <path fill="#FF7058" d="M48 56h8v2h-8zM48 60h20v2H48zM72 56h8v2h-8z"></path>
                                            <path fill="#54C0EB" d="M52 66l4 4 12-12-2-2-10 10-2-2-2 2z"></path>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Calendar with reminders   
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Organize your schedule and receive WhatsApp reminders: you'll never miss an event or deadline again.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/staff-time-tracking"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#FF7058"></circle>

                                            <circle cx="64" cy="64" r="35" fill="#FFF"></circle>

                                            <path fill="#FF7058" d="M64 35h4v28h-4z"></path>
                                            <path fill="#FF7058" d="M64 63l14 14-2.8 2.8-14-14z"></path>

                                            <circle cx="64" cy="64" r="3" fill="#324A5E"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Time Tracking & Employees
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Digitally record staff attendance, calculate hourly costs, and generate accurate reports.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/shift-schedule"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#9aa9ad"></circle>

                                            <rect x="30" y="40" width="68" height="48" fill="#FFF"></rect>
                                            <rect x="30" y="40" width="68" height="10" fill="#FF7058"></rect>

                                            <rect x="38" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                            <rect x="52" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                            <rect x="66" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                            <rect x="80" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Shift Schedule
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Plan and send shifts flexibly, manage assignments and replacements from a single dashboard.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/orders-and-cash-register"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#2b7bd2"></circle>


                                            <rect x="34" y="36" width="60" height="56" rx="4" fill="#FFFFFF"></rect>

                                            <rect x="34" y="36" width="60" height="10" fill="#8CC152"></rect>


                                            <rect x="42" y="54" width="32" height="6" fill="#8CC152"></rect>
                                            <rect x="42" y="68" width="32" height="6" fill="#8CC152"></rect>
                                            <rect x="42" y="82" width="32" height="6" fill="#8CC152"></rect>


                                            <path d="M83 56 l5 5 l10 -10" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M83 70 l5 5 l10 -10" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M83 84 l5 5 l10 -10" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Orders and Cash Register
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Create table orders, monitor the status of each order, and check at the register what has been consumed.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/customer-orders"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#E55E9C"></circle>


                                            <rect x="44" y="30" width="40" height="68" rx="6" fill="#FFFFFF"></rect>

                                            <rect x="58" y="34" width="12" height="2" fill="#B0B0B0"></rect>



                                            <rect x="50" y="36" width="10" height="10" fill="#FF7058"></rect>
                                            <rect x="68" y="36" width="10" height="10" fill="#FF7058"></rect>
                                            <rect x="50" y="64" width="10" height="10" fill="#FF7058"></rect>

                                            <rect x="60" y="48" width="6" height="6" fill="#FFD05B"></rect>
                                            <rect x="74" y="52" width="6" height="6" fill="#FFD05B"></rect>
                                            <rect x="60" y="70" width="6" height="6" fill="#FFD05B"></rect>


                                            <circle cx="64" cy="92" r="4" fill="#B0B0B0"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Orders from Customers
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Customers order independently from the table using linked digital menus, and send the order to the production departments.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/kitchen-display-system"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#F19C65"></circle>


                                            <rect x="28" y="36" width="72" height="48" rx="4" fill="#FFFFFF"></rect>

                                            <rect x="28" y="36" width="72" height="10" fill="#FF7058"></rect>


                                            <rect x="36" y="50" width="16" height="20" fill="#FFD05B"></rect>
                                            <rect x="56" y="50" width="16" height="20" fill="#FFD05B"></rect>
                                            <rect x="76" y="50" width="16" height="20" fill="#FFD05B"></rect>


                                            <rect x="60" y="84" width="8" height="10" fill="#B0B0B0"></rect>
                                            <rect x="48" y="94" width="32" height="6" rx="3" fill="#B0B0B0"></rect>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            KDS
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Each production area receives tickets in real time from waiter orders or customer orders.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/tables-and-rooms-management"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#67d3b3"></circle>

                                            <rect x="36" y="56" width="56" height="28" rx="4" fill="#FFFFFF"></rect>
                                            <rect x="36" y="46" width="56" height="8" rx="2" fill="#FF7058"></rect>

                                            <rect x="44" y="60" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="56" y="60" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="68" y="60" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="44" y="70" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="56" y="70" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="68" y="70" width="8" height="8" fill="#FFD05B"></rect>

                                            <path d="M92 64h14" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round"></path>
                                            <path d="M100 58l6 6-6 6" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Dining Room & Table Management
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Configure dining rooms and tables with ease, optimizing space and improving service organization.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/takeaway-orders"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Takeaway e Consegna" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#77d436"></circle>


                                            <rect x="24" y="50" width="40" height="44" rx="6" fill="#FFFFFF"></rect>
                                            <path d="M34 50c0-8 6-14 14-14s14 6 14 14" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <rect x="24" y="58" width="40" height="8" rx="2" fill="#FF7058"></rect>
                                            <circle cx="36" cy="62" r="2" fill="#FFFFFF"></circle>
                                            <circle cx="52" cy="62" r="2" fill="#FFFFFF"></circle>


                                            <rect x="30" y="72" width="28" height="16" rx="3" fill="#FFD05B"></rect>
                                            <rect x="30" y="76" width="28" height="3" rx="1.5" fill="#FFFFFF" opacity="0.9"></rect>
                                            <rect x="34" y="82" width="10" height="3" rx="1.5" fill="#FFFFFF" opacity="0.9"></rect>


                                            <path d="M70 78h16c6 0 10-4 12-10l3-10h-14" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M87 58h16" fill="none" stroke="#FF7058" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M101 58l5 10" fill="none" stroke="#FF7058" stroke-width="5" stroke-linecap="round"></path>


                                            <path d="M70 78c2-10 10-18 22-18" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M80 70h10" fill="none" stroke="#FFD05B" stroke-width="5" stroke-linecap="round"></path>


                                            <circle cx="76" cy="88" r="7" fill="#FFFFFF"></circle>
                                            <circle cx="76" cy="88" r="3" fill="#6772E5"></circle>

                                            <circle cx="104" cy="88" r="7" fill="#FFFFFF"></circle>
                                            <circle cx="104" cy="88" r="3" fill="#6772E5"></circle>


                                            <path d="M66 88h6" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M60 82h8" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" opacity="0.9"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Takeaway
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Customers can order from home and pay by card or cash for delivery or in-store pickup.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/loyalty-card"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Loyalty Card" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#00a5e2"></circle>


                                            <rect x="28" y="40" width="72" height="48" rx="8" fill="#FFFFFF"></rect>


                                            <rect x="28" y="48" width="72" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="36" y="60" width="18" height="14" rx="3" fill="#FFD05B"></rect>
                                            <path d="M39 63h12M39 67h12M45 60v14" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" opacity="0.95"></path>


                                            <path d="M82 60l2.4 5.2 5.7.5-4.3 3.6 1.3 5.5-5.1-2.9-5.1 2.9 1.3-5.5-4.3-3.6 5.7-.5z"
                                                    fill="#FFD05B"></path>


                                            <rect x="36" y="78" width="56" height="6" rx="3" fill="#E9ECFF"></rect>
                                            <rect x="36" y="78" width="34" height="6" rx="3" fill="#6772E5"></rect>


                                            <circle cx="98" cy="79" r="3" fill="#FF7058"></circle>
                                            <circle cx="108" cy="79" r="3" fill="#FF7058" opacity="0.6"></circle>


                                            <path d="M98 56c8 0 14 6 14 14" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M112 70l-6 0 0-6" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Loyalty Card
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Bring your customers back, or attract new ones, by letting them sign up and earn points with every visit to the restaurant.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/customer-surveys"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Customer Survey" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#6772E5"></circle>


                                            <rect x="30" y="34" width="52" height="64" rx="8" fill="#FFFFFF"></rect>
                                            <rect x="30" y="42" width="52" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="38" y="58" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <path d="M40.5 63l2.2 2.2 4.8-5" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <rect x="52" y="60" width="24" height="4" rx="2" fill="#E9ECFF"></rect>

                                            <rect x="38" y="74" width="10" height="10" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="52" y="76" width="24" height="4" rx="2" fill="#E9ECFF"></rect>

                                            <rect x="38" y="90" width="10" height="10" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="52" y="92" width="24" height="4" rx="2" fill="#E9ECFF"></rect>


                                            <path d="M96 46l2.6 5.8 6.4.6-4.8 4 1.5 6.1-5.7-3.3-5.7 3.3 1.5-6.1-4.8-4 6.4-.6z"
                                                    fill="#FFD05B"></path>


                                            <path d="M88 70c0-6 5-11 11-11h8c6 0 11 5 11 11v7c0 6-5 11-11 11h-5l-6 6v-6h-3c-6 0-11-5-11-11z"
                                                    fill="#FFFFFF" opacity="0.95"></path>
                                            <rect x="96" y="70" width="18" height="4" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="96" y="78" width="14" height="4" rx="2" fill="#E9ECFF"></rect>


                                            <path d="M84 92h34c2 0 4 2 4 4v6c-3 0-6 2.5-6 6s3 6 6 6v6c0 2-2 4-4 4H84c-2 0-4-2-4-4v-6c3 0 6-2.5 6-6s-3-6-6-6v-6c0-2 2-4 4-4z"
                                                    fill="#FF7058"></path>
                                            <path d="M100 94v34" stroke="#FFFFFF" stroke-width="3" stroke-dasharray="5 5" opacity="0.9"></path>
                                            <circle cx="92" cy="109" r="4" fill="#FFD05B"></circle>
                                            <circle cx="113" cy="109" r="4" fill="#FFD05B" opacity="0.85"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Customer Survey
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Collect post-service feedback, reward completion with a coupon, and turn satisfied customers into positive reviews.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/statistics"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Statistics" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#67afff"></circle>


                                            <rect x="28" y="34" width="72" height="60" rx="10" fill="#FFFFFF"></rect>
                                            <rect x="28" y="42" width="72" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="36" y="54" width="16" height="8" rx="4" fill="#E9ECFF"></rect>
                                            <rect x="56" y="54" width="16" height="8" rx="4" fill="#E9ECFF"></rect>
                                            <rect x="76" y="54" width="16" height="8" rx="4" fill="#E9ECFF"></rect>


                                            <rect x="38" y="70" width="10" height="18" rx="3" fill="#FFD05B"></rect>
                                            <rect x="54" y="62" width="10" height="26" rx="3" fill="#FFD05B"></rect>
                                            <rect x="70" y="74" width="10" height="14" rx="3" fill="#FFD05B"></rect>
                                            <rect x="86" y="58" width="10" height="30" rx="3" fill="#FFD05B"></rect>


                                            <path d="M40 78 L58 68 L74 80 L90 64"
                                                    fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <circle cx="40" cy="78" r="3" fill="#FF7058"></circle>
                                            <circle cx="58" cy="68" r="3" fill="#FF7058"></circle>
                                            <circle cx="74" cy="80" r="3" fill="#FF7058"></circle>
                                            <circle cx="90" cy="64" r="3" fill="#FF7058"></circle>


                                            <circle cx="92" cy="98" r="10" fill="#FFFFFF" opacity="0.95"></circle>
                                            <circle cx="92" cy="98" r="6" fill="none" stroke="#6772E5" stroke-width="4"></circle>
                                            <path d="M100 106l8 8" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Statistics
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            In-app reports and charts to keep everything under control: quickly understand what isn’t working and make faster decisions.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>
{{--
                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/registratore-telematico"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Cassa con Electronic Cash Register e POS-RT" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#ab42b4"></circle>


                                            <rect x="26" y="44" width="54" height="44" rx="8" fill="#FFFFFF"></rect>
                                            <rect x="26" y="52" width="54" height="8" rx="2" fill="#FF7058"></rect>


                                            <rect x="34" y="64" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="46" y="64" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="58" y="64" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="34" y="76" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="46" y="76" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="58" y="76" width="10" height="10" rx="2" fill="#FFD05B"></rect>


                                            <path d="M44 30h26v22l-3-2-3 2-3-2-3 2-3-2-3 2-3-2-3 2-3-2V30z"
                                                    fill="#FFFFFF" opacity="0.95"></path>
                                            <rect x="48" y="36" width="18" height="4" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="48" y="44" width="14" height="4" rx="2" fill="#E9ECFF"></rect>


                                            <rect x="86" y="52" width="24" height="40" rx="6" fill="#FFFFFF"></rect>
                                            <rect x="90" y="58" width="16" height="10" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="90" y="72" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>
                                            <rect x="98" y="72" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>
                                            <rect x="90" y="80" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>
                                            <rect x="98" y="80" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>


                                            <path d="M80 70h6" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M72 70h6" stroke="#FF7058" stroke-width="4" stroke-linecap="round" opacity="0.9"></path>
                                            <path d="M82 64l6 6-6 6" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>


                                            <path d="M92 34c-3.5 0-6.5 2-8 5-4.5.3-8 4-8 8.7 0 4.9 4 8.8 9 8.8h18c4.4 0 8-3.3 8-7.6 0-4-3.1-7.2-7.1-7.6-1.4-4-5-6.7-11-6.7z"
                                                    fill="#FFFFFF" opacity="0.95"></path>
                                            <path d="M94 46v10" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M94 56l-5-5" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M94 56l5-5" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>


                                            <circle cx="36" cy="96" r="10" fill="#FFFFFF" opacity="0.95"></circle>
                                            <path d="M32 96l3 3 7-8" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>

                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Electronic Cash Register
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            POS and Electronic Cash Register work together, and the electronic receipt is sent in real time to the Revenue Agency.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>
--}}

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/en/features/gift-card"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Gift Card" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#67e5bb"></circle>


                                            <rect x="26" y="48" width="76" height="44" rx="10" fill="#FFFFFF"></rect>
                                            <rect x="26" y="56" width="76" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="34" y="68" width="18" height="14" rx="3" fill="#FFD05B"></rect>
                                            <path d="M37 71h12M37 75h12M43 68v14" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" opacity="0.95"></path>


                                            <rect x="62" y="66" width="30" height="22" rx="5" fill="#E9ECFF"></rect>
                                            <path d="M77 66v22" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M62 76h30" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M73 66c-4 0-7-2.6-7-6 0-2.6 2.1-4.8 4.8-4.8 2.4 0 4.2 1.6 5.5 3.6 1.3-2 3.1-3.6 5.5-3.6 2.7 0 4.8 2.2 4.8 4.8 0 3.4-3 6-7 6"
                                                    fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>


                                            <rect x="86" y="30" width="26" height="42" rx="6" fill="#FFFFFF" opacity="0.95"></rect>
                                            <rect x="90" y="36" width="18" height="26" rx="3" fill="#E9ECFF"></rect>
                                            <circle cx="99" cy="66" r="2" fill="#6772E5"></circle>
                                            <path d="M92 44h14" stroke="#FF7058" stroke-width="3" stroke-linecap="round"></path>
                                            <path d="M92 50h10" stroke="#FF7058" stroke-width="3" stroke-linecap="round" opacity="0.9"></path>


                                            <path d="M34 40c0-8 6.5-14.5 14.5-14.5S63 32 63 40" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M63 40l-6-6" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M63 40l6-6" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>


                                            <circle cx="44" cy="102" r="10" fill="#FFFFFF" opacity="0.95"></circle>
                                            <path d="M40 102l3 3 7-8" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>


                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Gift Card
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Turn a gift into a guaranteed visit: get paid immediately, increase bookings from new customers, and drive return visits over time.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>


    <section class="section landing-Features text-defaulttextcolor dark:text-defaulttextcolor/70 " id="features">
        <div class="container text-center">
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading !text-white">Technology Serving Hospitality</span>
            </p>
            <h3 class="font-semibold mb-2 !text-white">Cutting-Edge Technology Tools</h3>
            <div>
                <div class="xl:col-span-7 col-span-12">
                    <p class="text-white opacity-[0.8] text-[1.125rem] mb-4 font-normal">
                        Ristora.app uses modern technologies to offer maximum flexibility: multi-device usage, digital menu with QR code, dining room management, reservations, and integrations with the main online marketing channels.
                    </p>
                </div>
            </div>
            <div class="text-start">
                <div class="justify-center">
                    <div class="">
                        <div class="feature-logos sm:mt-[3rem] flex-wrap">
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-devices-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">On every device</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-qr-code-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Digital Menu</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-stats-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Analytics and Statistics</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-automation-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Automations</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-support-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Dedicated Support</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
        </div>
    </section>


    <section class="section dark:bg-bodybg text-defaulttextcolor dark:text-defaulttextcolor/70 " id="about">
        <div class="container text-center">
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">Mission</span></p>
            <div class="landing-title"></div>
            <h3 class="font-semibold mb-2">Simplify your work.</h3>
            <p class="text-textmuted fs-15 mb-3 font-normal text-[1.125rem]">Ristora.app enables restaurateurs to focus on what really matters: delivering an unforgettable experience to their customers.</p>
            <div class="flex justify-center items-center mx-0">

                    <div class="pt-5 pb-0 px-lg-2 px-5 text-start">

                            <h4 class="text-lg-start font-medium mb-4">Reduce management costs and maximize productivity</h4>
                            <div class="grid grid-cols-12 md:gap-6" id="mission-cards">
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-spesa.png" class="card-img-top" alt="Lista della spesa Ristora.app">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Automatic and shared shopping list
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Your daily shopping list is sent automatically to suppliers, can be edited before each send, and can be shared with your manager and collaborators.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-fornitori.png" class="card-img-top" alt="Fornitori Ristora.app">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Products and suppliers made easy to manage
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Create your supplier list from those in our network. Add suppliers to your private list and switch easily from one supplier to another with a click.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-fidelizza.png" class="card-img-top" alt="Ristora.app Marketing">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Build customer loyalty independently
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Create and manage coupons and marketing messages intuitively, targeting only the customers you care about. Once created, send them directly through Ristora.app.</p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
    </section>


    <section class="section bg-[#f9fafb] section-bg text-defaulttextcolor dark:text-defaulttextcolor/70 text-[0.813rem]" id="faq">
        <div class="container text-center">
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">FREQUENTLY ASKED QUESTIONS</span></p>
            <h3 class="font-semibold mb-2">Frequently asked questions?</h3>
            <div class="row justify-center">
                <div class="">
                    <p class="text-[#8c9097] text-[0.9375rem] mb-5 font-normal text-[1.125rem]">We have collected some of the most frequently asked questions to help you.</p>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-x-6">
                <div class="xl:col-span-6 col-span-12">
                    <div class="accordion accordion-customicon1 accordion-primary accordions-items-seperate" id="accordionFAQ1">
                        <div class="hs-accordion-group">
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-one">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-one">
                                    Is it possible to try Ristora.app before subscribing?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-one" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300" aria-labelledby="faq-one" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Yes. To test Ristora.app’s features, we provide you with a free personalized demo.
                                            <br>Fill out the contact form to schedule an online meeting: in about 45 minutes one of our consultants will show you all the features of Ristora.app, answer your questions,
                                            and show you how the software adapts to your restaurant’s processes.
                                            <br>At the end, you can calmly decide whether to activate it for your restaurant, with no obligation and no upfront costs.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-two">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-two">
                                    Can the booking form for customers be integrated into my existing website?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-two" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-two" style="height: 0px;">
                                    <div class="p-5  text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            <strong>Your booking form can be integrated wherever you want</strong>.
                                            <br>You will be able to manage the fields required in the booking form completely independently, beyond the technical fields necessary for the booking to work. The booking forms
                                            you create, through the "Manage Booking Form" feature, will be available at a public address dedicated to you and clearly visible in your management panel. An example link could be <code class="text-gray-700">https://mio-ristorante.ristopilot.com/form-prenotazione-ristorante</code>.
                                            <br>You can integrate the booking form you created into your company website. You can publish the booking form link in social campaigns, advertising, or marketing campaigns so that it can be reached by your customers.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-twenty">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-three">
                                    I would like to improve customer loyalty and the management of regular customers, is it possible?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-three" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-twenty" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Thanks to Ristora.app, you have access to a detailed profile for each customer, allowing you to track their past bookings, any no-shows, and the use of promotional coupons.
                                            <br>
                                            <br> One of the most innovative features is the ability to <strong>easily identify your most loyal customers</strong>, viewing how many times they have booked and how much they have spent in your restaurant. This allows you to create personalized offers and reward their loyalty with targeted promotions.
                                            <br>
                                            <br> In addition, you can keep track of any <strong>no-shows</strong>, reducing the risk of booked tables being left empty. If a customer has a high no-show rate, you can decide to apply specific rules for their future bookings.
                                            <br>
                                            <br> The system also allows you to monitor <strong>redeemed and used coupons</strong>, giving you a clear view of the impact of your promotional campaigns. This helps you understand which offers work best and how to encourage repeat visits.
                                            <br>
                                            <br> With these advanced features, you can turn every booking into an opportunity to improve service and build a stronger relationship with your customers.

                                            <br>From Customer Management you can decide whether to launch <strong>marketing campaigns</strong>, via email or SMS, to groups of customers based on metrics you define (for example, sending an email marketing campaign to customers who have visited the restaurant at least 2 times in the last year).
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-thirty">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-four">
                                    I need to avoid last-minute cancellations and manage bookings better, what should I do?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-four" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-thiery" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            With Ristora.app, you can automate several aspects of booking management to optimize service and reduce no-shows.
                                            <br>
                                            <br> One innovative feature is the ability to set up <strong>automatic reminders for customers</strong>, sending personalized notifications before the booking time. This helps you drastically reduce forgetfulness and last-minute cancellations.
                                            <br>
                                            <br> In addition, you can customize the <strong>maximum table occupancy time</strong>, allowing you to optimize table turnover and maximize the number of customers served during peak times.
                                            <br>
                                            <br> The system also allows you to <strong>configure personalized rejection messages</strong> for unaccepted bookings, both in Italian and English. This ensures clear and professional communication with customers, avoiding misunderstandings and improving the user experience.
                                            <br>
                                            <br> With these advanced settings, you can automate booking management, improve service efficiency, and ensure better organization within your restaurant.

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-three">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-five">
                                    How easy and fast is it to manage digital menu products?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-five" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-three" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Ristora.app offers an innovative system for managing the digital menu, allowing you to update and customize your dishes in just a few clicks.
                                            <br>
                                            <br> Thanks to <strong>centralized management</strong>, you can view, create, and modify products with an intuitive interface that allows you to organize the menu efficiently, always keeping information on ingredients, allergens, and categories up to date.
                                            <br>
                                            <br> The system includes an <strong>advanced search</strong> to quickly find products in your catalog, avoiding wasted time in menu management.
                                            <br>
                                            <br> With <strong>automatic ingredient assignment</strong>, you can select and update ingredients imported from suppliers in your area, ensuring precision in quantities and more effective pantry management.
                                            <br>
                                            <br> In addition, the integration of <strong>detailed allergen lists</strong> ensures transparency for customers, improving the user experience and compliance with food regulations.
                                            <br>
                                            <br> This system allows you to manage the menu smartly, optimizing time, reducing errors, and offering customers information that is always accurate and up to date.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-four">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-six">
                                    Can I avoid personally organizing bookings and table management?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-six" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-four" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            You will have access to an advanced system that simplifies booking management, improving service organization and minimizing the risk of errors.
                                            <br>
                                            <br> Thanks to <strong>automatic assignment</strong>, the system identifies and assigns the best available table based on time and number of customers, avoiding overlaps and ensuring maximum space efficiency.
                                            <br>
                                            <br> The <strong>dynamic view</strong> of bookings allows you to filter and monitor requests in real time based on date and time, with an intuitive interface that organizes bookings in chronological order.
                                            <br>
                                            <br> In addition, the <strong>advanced booking history</strong> offers you detailed analysis tools to identify customer habits, optimize shifts, and improve loyalty strategies.
                                            <br>
                                            <br> With these innovative features, you can reduce the risk of unused tables, maximize covers, and offer a more fluid and organized service, improving your customers’ overall experience.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-6 col-span-12">
                    <div class="accordion accordion-customicon1 accordion-primary accordions-items-seperate" id="accordionFAQ2">
                        <div class="hs-accordion-group">
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-five">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-seven">
                                    How can I manage tables without wasting time and optimize the available space?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-seven" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-five">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Dining room management is completely automated: tables are assigned <strong>in real time</strong> both for online bookings and for those entered manually through the application. The system automatically occupies tables according to <strong>available seat optimization</strong> criteria, avoiding wasted space and improving table turnover.<br><br>

                                            Staff will only need to <strong>accept the booking</strong> or, if necessary, <strong>move a customer to another table</strong> based on service needs. You will no longer have to worry about manually assigning seats or managing overlaps.<br><br>

                                            Thanks to an <strong>interactive map</strong>, you can monitor the dining room status at a glance. The <strong>smart color code</strong> simplifies identifying the situation in real time: booked tables are red, those waiting to be occupied are yellow, and available ones are green.<br><br>

                                            In addition, the <strong>time-slot view</strong> allows you to predict future table availability, so you can better organize customer flow and reduce waiting times.<br><br>

                                            To make everything even more immediate, you will receive a notification for every booking <strong>directly from the management system, via WhatsApp or via Telegram</strong>, so you can manage everything quickly and effectively, without the risk of missing requests.<br><br>

                                            With this automation, the dining room will always be organized, service smoother, and staff work simpler and more efficient.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-six">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-eight">
                                    I need to increase bookings and reward loyal customers without complicating my life. What is the solution?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-eight" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-six">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            <strong>Promotional coupons</strong> can be an excellent strategy to encourage bookings and build customer loyalty, but managing them manually can be demanding work. With an <strong>automated creation and distribution</strong> system, you can launch targeted offers without wasting time and without having to use external tools.<br><br>

                                            The system allows you to <strong>monitor active promotions in real time</strong>, reuse already created coupons, modify the available quantity, and test their effectiveness before publishing them. In addition, thanks to <strong>automatic distribution</strong>, you can send personalized coupons to customers who have visited your venue, integrate them into <strong>automatic surveys</strong>, or use them in <strong>targeted marketing campaigns</strong> directly from the application.<br><br>

                                            Coupons can be sent via email, shared on social media, published on the website, or distributed through your digital campaigns, allowing you to reach the right audience at the right time.<br><br>

                                            With this automation, you <strong>increase bookings</strong>, reward loyal customers, and create effective promotions without having to manage everything manually.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-seven">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-nine">
                                    I want to get more useful information about customers during bookings, without complications. How can I do that?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-nine" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-seven">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Creating custom forms allows you to simplify bookings and collect strategic data about your customers without wasting time. Thanks to an <strong>advanced editor</strong>, you can configure each form to measure, choosing which information to request and setting mandatory or optional fields according to your needs.<br><br>

                                            You do not need to be a technology expert: you can create <strong>preset booking forms</strong> or customize them completely, for example to collect dietary preferences, special requests, or contact details for future promotions.<br><br>

                                            An innovative feature is the <strong>preview display</strong>, which allows you to test the form before publication, so you can verify that everything is clear and functional before making it available to customers.<br><br>

                                            Once ready, the form can be <strong>integrated anywhere</strong>: you can share the link via email, on social media, or directly on your website, increasing visibility and improving booking management.<br><br>

                                            With this tool, you automate data collection, simplify the booking process, and offer customers a smoother and more personalized experience, reducing manual staff work.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-eight">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-ten">
                                    I need to update the menu often and make it more attractive for customers. How can I do this without wasting time?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-ten" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-eight">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Managing the restaurant menu does not have to be complicated. With a flexible digital system, you can <strong>create, update, and customize</strong> the menu in just a few clicks, adapting it in real time to seasons, special events, or changes in ingredient availability.<br><br>

                                            You no longer need to manually change printed materials or boards: you can organize dishes by category, add <strong>appealing images</strong> and detailed descriptions to make the menu clearer and more inviting for customers.<br><br>

                                            An innovative feature is the ability to <strong>preview</strong> before publication, allowing you to verify that everything is perfect before making it visible to customers.<br><br>

                                            The menu will always be accessible <strong>through a public link</strong>, so customers can easily consult it from their smartphone, even before arriving at the restaurant. This improves the user experience and reduces the time staff must spend explaining the available options.<br><br>

                                            With this solution, updating the menu becomes quick and simple, leaving you more time to focus on service quality and your customers’ experience.

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-nine">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-eleven">
                                    Managing customer communications takes up too much time and I risk losing bookings. How can I be faster and more effective?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-eleven" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-nine">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Thanks to the <strong>automatic messaging</strong> features, you can configure personalized notifications for every stage of the booking, ensuring clear and professional communication with customers, without having to manage everything manually.
                                            <br>
                                            <br> The system allows you to set up <strong>automatic messages to remind customers of their booking</strong>, reducing the risk of no-shows and improving table management.
                                            <br>
                                            <br> In addition, you can customize <strong>booking acceptance or rejection messages</strong>, ensuring that customers receive an immediate and transparent response, thus improving their experience with your restaurant.
                                            <br>
                                            <br> With this automation, you save valuable time in booking management and can focus on what matters most: providing excellent service to your customers.

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-ten">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-twelve">
                                    What solution do you have for better managing table time slots without creating confusion in service?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-twelve" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-ten">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            The <strong>Maximum Stay Time</strong> function allows you to optimize table turnover without having to manually intervene on every booking. Just set a time limit per table and the system will automatically apply it to all online bookings.
                                            <br>
                                            <br> This means you can better organize customer flow, reduce waiting times, and maximize covers, without staff having to manually manage stay times. It is particularly useful during busier periods, such as weekends or special events, preventing some tables from remaining occupied too long while other customers wait.
                                            <br>
                                            <br> Setting it up is simple: go to <strong>Settings > Maximum Stay Time</strong>, choose the ideal duration, and save. The system will do the rest, improving your restaurant’s efficiency automatically and without stress.
                                            <br>
                                            <br>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70 text-[0.813rem]" id="contact">
        <div class="container text-center">
            <div class="grid lg:grid-cols-12 grid-cols-1 gap-5">
                <div>
                    <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">CONTACT US</span></p>
                    <div class="landing-title"></div>
                    <h3 class="font-semibold mb-2">Ready to launch your business?</h3>
                    <div class="grid grid-cols-1 gap-x-6">
                        <div class="xl:col-span-9 col-span-12">
                            <p class="text-textmuted fs-15 mb-5 font-normal text-[1.125rem]">We are here to guide you toward success, step by step.</p>
                        </div>
                    </div>
                </div>

            </div>
            <div class="text-start grid grid-cols-12 gap-x-6 justify-between">

                <livewire:contacts>

                    <div class="lg:col-span-4 col-span-12">
                        <div class="card bg-white dark:bg-bodybg !shadow-none rounded-sm">
                            <div class="box-body px-[3rem] py-[1.5rem]">

                                <div class="flex mb-3">
                                    <div class="contact-icon contact-icon-4 border !border-warning bg-warning/10">
                                        <i class="fe fe-airplay !text-warning text-[1.0625rem]"></i>
                                    </div>
                                    <div class="ms-3 text-start">
                                        <h6 class="mb-1 font-medium">Working hours</h6>
                                        <p class="mb-0">Mon - Fri: 9:00 - 18:00</p>
                                    </div>
                                </div>
                                <div class="flex mb-2">
                                    <img src="/assets/images/media/ristopilot-home-razzo.png" />
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
        </div>
    </section>

    <section class="section landing-footer text-white text-[0.813rem] opacity-[0.87]">
        <div class="container">
            <div class="grid grid-cols-12">
                <div class="hidden colspan-0 md:colspan-2 md:block">
                    <div class="px-2">
                        <p class="font-semibold mb-4">
                            <a href="/en"><img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app"></a>
                        </p>
                    </div>
                </div>
                <div class="col-span-12 md:col-span-10">
                    <div class="px-6">
                        <p class="mb-2 opacity-[0.6] font-normal">
                            Ristora.app: the complete solution to win new customers, automate marketing, and simplify the overall management of your restaurant.
                        <p class="mb-0 opacity-[0.6] font-normal">
                            Maximize your sales with a single tool.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17709737813"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());

    gtag('config', 'AW-17709737813');
</script>

@endsection
