@extends('layouts.landing')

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
                                <a href="https://ristopilot.com"><img src="/assets/images/brand-logos/desktop-white-home.png" /></a>
                            </div>
                        </div>
                        <div class="py-4 pb-4 text-center">
                            <p class="landing-banner-heading mb-3 cursor-default">La suite dei locali vincenti.</p>
                        </div>
                        <div class="py-14 pb-4 text-center">
                           <a href="#features" class="ti-btn-success border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                                Scopri di più
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <section id="video" class="section section-bg">
        <div class="container text-center">
            <h1 class="font-semibold mb-4">App Gestione Ristorante</h1>
            <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                <iframe
                        src="https://www.youtube.com/embed/videoseries?list=PLkdD53R2TKpv4AaUkRQdyZXbbVTxyKkBS"
                        title="Playlist Risto Pilot"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        style="position: absolute; top:0; left:0; width:100%; height:100%;">
                </iframe>
            </div>
            <p class="text-textmuted fs-15 mt-3">
                <a href="https://www.youtube.com/playlist?list=PLkdD53R2TKpv4AaUkRQdyZXbbVTxyKkBS">Guarda la playlist completa</a>
            </p>
        </div>
    </section>

    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70  section-bg " id="features">
        <div class="container text-center position-relative">
            <p class="text-[0.75rem] font-semibold text-success mb-1">
                <span class="landing-section-heading">Caratteristiche</span>
            </p>
            <div class="landing-title"></div>
            <h2 class="font-semibold mb-2">App Ristorazione: caratteristiche principali</h2>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-textmuted fs-15 mb-5 font-normal">
                        Integra tutti gli strumenti di cui hai bisogno per semplificare il lavoro quotidiano, ridurre gli sprechi, fidelizzare i clienti e aumentare le prenotazioni.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-x-6 justify-center">
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6 justify-evenly">

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/assistente-ai-gestione-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#9bf63c"></circle>

                                            <path fill="#8E44AD" d="M20 38h88v36H80l-8 14 3-10H20z"></path>

                                            <path fill="#FFF" d="M35 48h58v16H70l-4 7 1-5H35z"></path>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Assistente AI
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Sfrutta l’intelligenza artificiale per suggerimenti proattivi, automatizzare risposte e ottimizzare i processi.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/gestione-clienti-e-marketing-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">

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
                                            Gestione Clienti & Marketing
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Crea comunicazioni mirate, invia coupon e fidelizza i clienti in base alle loro recensioni e le loro preferenze.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/gestione-prenotazioni-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Gestione Prenotazioni
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Crea form di prenotazione per i tuoi clienti, integrali sul tuo sito e nelle ads per incrementare le tue prenotazioni.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/centralino-telefonico-prenotazioni-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Centralino Telefonico
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Con l'IVR non perdi nessuna chiamata e indirizzi i clienti ai form di prenotazione o al telefono.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/lista-spesa-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Lista Spesa Intelligente
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Programma ordini automatici ai fornitori, confronta i prezzi e ottimizza gli acquisti senza sprechi.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/calendario-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Calendario con promemoria   
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Organizza i tuoi impegni e ricevi reminder su WhatsApp: non perderai più un evento o una scadenza.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/timbrature-personale-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">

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
                                            Timbrature & Dipendenti
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Registra digitalmente le presenze del personale, calcola i costi orari e genera report accurati.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/agenda-turni-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Agenda Turni
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Pianifica ed invia i turni in modo flessibile, gestisci assegnazioni e sostituzioni in un’unica dashboard.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/comande-e-cassa-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Comande e Cassa
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Crea le comande ai tavoli, controlla lo stato delle singole comande e verifica in cassa cosa si è consumato
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/ordini-dai-clienti"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Ordini dai Clienti
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Il cliente ordina in autonomia dal tavolo, usando i menu digitali associati, e invia la comanda ai reparti di produzione
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/kds"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer">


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
                                            Ogni area di produzione riceve le uscite in tempo reale dalle comande dei camerieri o dagli ordini dei clienti
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/gestione-tavoli-sale-ristorante"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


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
                                            Gestione Tavoli Sale
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Configura sale e tavoli con facilità, ottimizzando lo spazio e migliorando l’organizzazione del servizio.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/takeaway"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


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
                                            I clienti possono ordinare da casa, pagare con carta o contanti, per ricevere consegna o ritirare nel ristorante
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/fidelity-card"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Fidelity Card" role="img">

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
                                            Fidelity Card
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Fai tornare i tuoi clienti, o invitane di nuovi, facendoli iscrivere e guadagnare punti ad ogni presenza nel ristorante
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/sondaggi"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Sondaggio Clienti" role="img">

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
                                            Sondaggio Clienti
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Raccogli feedback post-servizio, premia la compilazione con un coupon e trasformi i clienti soddisfatti in recensioni positive
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/statistiche"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Statistiche" role="img">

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
                                            Statistiche
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Report e grafici in app per tenere tutto sotto controllo: capisci subito cosa non sta funzionando e prendi decisioni più rapide
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/registratore-telematico"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Cassa con Registratore Telematico e POS-RT" role="img">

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
                                            Registratore Telematico
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            POS e Registratore Telematico lavorano insieme e lo scontrino elettronico è inviato in tempo reale all'Agenzia delle Entrate
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/gift-card"
                               class="group block rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer">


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
                                            Trasforma un regalo in una visita sicura: incassi subito, aumentando prenotazioni da nuovi clienti e ritorni nel tempo.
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
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading !text-white">Tecnologia al Servizio della Ristorazione</span>
            </p>
            <h3 class="font-semibold mb-2 !text-white">Strumenti Tecnologici di Ultima Generazione</h3>
            <div>
                <div class="xl:col-span-7 col-span-12">
                    <p class="text-white opacity-[0.8] text-[1.125rem] mb-4 font-normal">
                        Risto Pilot sfrutta tecnologie moderne per offrirti la massima flessibilità: utilizzo multi-dispositivo, menu digitale con QR-code, gestione sala, prenotazioni e integrazioni con i principali
                        canali di marketing online.
                    </p>
                </div>
            </div>
            <div class="text-start">
                <div class="justify-center">
                    <div class="">
                        <div class="feature-logos sm:mt-[3rem] flex-wrap">
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-devices-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Su ogni dispositivo</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-qr-code-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Menu Digitale</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-stats-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Analisi e Statistiche</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-automation-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Automazioni</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-support-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Supporto Dedicato</h5>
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
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">Missione</span></p>
            <div class="landing-title"></div>
            <h3 class="font-semibold mb-2">Semplificare il tuo lavoro.</h3>
            <p class="text-textmuted fs-15 mb-3 font-normal text-[1.125rem]">Risto Pilot permette ai ristoratori di concentrarsi su ciò che conta davvero: offrire un’esperienza indimenticabile ai propri clienti.</p>
            <div class="flex justify-center items-center mx-0">

                    <div class="pt-5 pb-0 px-lg-2 px-5 text-start">

                            <h4 class="text-lg-start font-medium mb-4">Riduci i costi di gestione e massimizza la produttività</h4>
                            <div class="grid grid-cols-12 md:gap-6" id="mission-cards">
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-spesa.png" class="card-img-top" alt="Lista della spesa Risto Pilot">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Lista della Spesa automatica e condivisa
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">La tua lista della spesa giornaliera inviata in automatico ai fornitori, modificabile prima di ogni invio, e condivisibile
                                                con il tuo manager e i tuoi collaboratori.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-fornitori.png" class="card-img-top" alt="Fornitori Risto Pilot">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Prodotti e fornitori facilmente gestibili
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Crea la tua lista di fornitori da quelli nel nostro network. Aggiungi i fornitori alla tua lista privata e passa facilmente
                                                da un fornitore
                                                all’altro con un click</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-fidelizza.png" class="card-img-top" alt="Risto Pilot Marketing">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Fidelizza i tuoi clienti in autonomia
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Crea e gestisci in maniera intuitiva Coupon e messaggi di Marketing mirando solo ai clienti che ti interessano. Una volta
                                                creata inviala direttamente tramite Risto Pilot.</p>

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
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">DOMANDE FREQUENTI</span></p>
            <h3 class="font-semibold mb-2">Domande frequenti?</h3>
            <div class="row justify-center">
                <div class="">
                    <p class="text-[#8c9097] text-[0.9375rem] mb-5 font-normal text-[1.125rem]">Abbiamo raccolto alcune delle domande più frequenti per aiutarti.</p>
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
                                    È possibile provare Risto Pilot prima di abbonarsi?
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
                                            Sì. Per testare le funzionalità di Risto Pilot mettiamo a tua disposizione una demo personalizzata e gratuita.
                                            <br>Compila il form di contatto per fissare un incontro online: in circa 45 minuti un nostro consulente ti mostrerà tutte le funzionalità di Risto Pilot, risponderà alle tue
                                            domande e ti farà vedere come il software si adatta ai processi del tuo ristorante.
                                            <br>Al termine potrai decidere con calma se attivarlo per il tuo ristorante, senza alcun impegno né costi anticipati.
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
                    <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">CONTATTACI</span></p>
                    <div class="landing-title"></div>
                    <h3 class="font-semibold mb-2">Pronto a lanciare la tua attività?</h3>
                    <div class="grid grid-cols-1 gap-x-6">
                        <div class="xl:col-span-9 col-span-12">
                            <p class="text-textmuted fs-15 mb-5 font-normal text-[1.125rem]">Siamo qui per accompagnarti verso il successo, passo dopo passo.</p>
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
                                        <h6 class="mb-1 font-medium">Orari di lavoro</h6>
                                        <p class="mb-0">Lun - Ven: 9:00 - 18:00</p>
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
                            <a href="/"><img src="/assets/images/brand-logos/desktop-white.png" alt=""></a>
                        </p>
                    </div>
                </div>
                <div class="col-span-12 md:col-span-10">
                    <div class="px-6">
                        <p class="mb-2 opacity-[0.6] font-normal">
                            Risto Pilot: la soluzione completa per conquistare nuovi clienti, automatizzare il marketing e semplificare l'intera gestione del tuo ristorante.
                        <p class="mb-0 opacity-[0.6] font-normal">
                            Massimizza le tue vendite con un unico strumento.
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
