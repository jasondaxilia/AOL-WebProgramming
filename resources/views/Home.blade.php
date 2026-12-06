@php
    use Illuminate\Support\Str;
@endphp

@extends('layout')

@section('container')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <div class="d-grid" style="margin: 0px">
        {{-- HeroImage --}}
        <section id="heroImage">
            <div class="row" style="margin: 0 ; overflow: hidden">
                <img src="{{ asset('img/image1.png') }}" alt="" class=""
                    style="margin: 0;padding:0 ; position: relative;">
                <div class="hero-animate"
                    style="color: white;position: absolute; font-size:75px;font-weight: 900; padding:310px 0px 0px 100px">
                    A World
                </div>
                <div class="hero-animate hero-animate-delay-1"
                    style="color: white;position: absolute; font-size:75px;font-weight: 900; padding:390px 0px 0px 100px">
                    Without Hunger
                </div>
                <div class="hero-animate hero-animate-delay-2"
                    style="color: white;position: absolute; font-size:25px; font-weight: 500; padding:510px 0px 0px 100px; ">
                    A world without hunger envisions a future where every person
                    <br>
                    has access to sufficient safe, and nutritious food to lead a healthy
                    <br>
                    and active life. It involves eliminating food insecurity,
                    <br>
                    addressing malnutrition, and creating sustainable food systems
                    <br>
                    that prioritize equity, resilience, and environmental stewardship.
                    <br>
                    It envisions sustainable and equitable food systems that prioritize
                    <br>
                    the well-being of all people, ensuring no one goes hungry while protecting the environment
                </div>
            </div>
        </section>
        {{-- Info --}}
        <div class="row my-5" style="margin: 0; overflow: hidden;">
            <div class="col d-flex align-items-center justify-content-end py-5 reveal-left"
                style="padding: 0px; font-size: 85px; font-weight: 800;">
                Currently
                <br> Happen in
                <br> Our
                World
            </div>
            <div class="col d-grid align-items-center py-5 gap-3" style="padding: 0; margin-left: 250px">
                <div class="row reveal-right" style="padding-left: 75px; transition-delay: 0.05s">
                    <div class="d-flex gap-3" style="font-size: 60px;font-weight: 700">
                        <div style="color: #D3A029" data-countup="1">1</div>
                        <div>in</div>
                        <div style="color: #D3A029" data-countup="11">11</div>
                    </div>
                    <div style="font-size: 18px; font-weight: 600">People experience hunger</div>
                </div>
                <div class="row reveal-right" style="padding-left: 75px; transition-delay: 0.15s">
                    <div class="d-flex gap-3" style="font-size: 60px;font-weight: 700">
                        <div style="color: #D3A029" data-countup="733">733</div>
                        <div>Million</div>
                    </div>
                    <div style="font-size: 18px; font-weight: 600">People Sleep Hungry Each Night
                    </div>
                </div>
                <div class="row reveal-right" style="padding-left: 75px; transition-delay: 0.25s">
                    <div style="font-size: 60px;font-weight: 700; color: #D3A029" data-countup="130000" data-separator=",">130,000</div>
                    <div style="font-size: 18px; font-weight: 600">People in the Horn of Africa are
                        on
                        <br>
                        the brink of death from starvation
                    </div>
                </div>
            </div>
        </div>

        {{-- Donation --}}
        <section id="donate" style="padding-top: 97px">
            <div class="row py-0 mx-0 justify-content-center" style="background-color: #D3A029; width: 100%; margin: 0;">
                <div class="col col-md-3 m-5 py-5 donation-card reveal-left" style="border-radius: 15px; background-color: white">
                    <div class="d-grid text-end">
                        <form id="donation-form" action="{{ route('donasi.store') }}" method="POST">
                            @csrf
                            <!-- Nominal Options -->
                            <div class="row justify-content-center align-content-center pb-4">
                                <div class="col text-end">
                                    <button type="button" class="amount-option px-4 py-2" data-donasi="10000"
                                        style="width: 150px; border-radius: 4px; border-color: #D3A029; border-style: solid">Rp10.000
                                    </button>
                                </div>
                                <div class="col text-start">
                                    <button type="button" class="amount-option px-4 py-2" data-donasi="25000"
                                        style="width: 150px; border-radius: 4px; border-color: #D3A029; border-style: solid">Rp25.000
                                    </button>
                                </div>
                            </div>
                            <div class="row justify-content-center align-content-center pb-4">
                                <div class="col text-end">
                                    <button type="button" class="amount-option px-4 py-2" data-donasi="50000"
                                        style="width: 150px; border-radius: 4px; border-color: #D3A029; border-style: solid">Rp50.000
                                    </button>
                                </div>
                                <div class="col text-start">
                                    <button type="button" class="amount-option px-4 py-2" data-donasi="100000"
                                        style="width: 150px; border-radius: 4px; border-color: #D3A029; border-style: solid">Rp100.000
                                    </button>
                                </div>
                            </div>


                            <!-- Input Nominal (Tombol Pilihan atau Manual) -->
                            <div class="row justify-content-center">
                                <input id="manualdonasi" class="justify-content-center text-center"
                                    style="width: 327px; height: 40px; border-radius: 4px; border-color: #D3A029;border-style: solid"
                                    type="number" name="manualdonasi" placeholder="Rp0,00" />
                            </div>

                            <!-- Input Hidden untuk Menyimpan Nilai Donasi -->
                            <input type="hidden" name="totaldonasis" id="totaldonasis">

                            <!-- Destination Options -->
                            <div class="row justify-content-center align-content-center py-4">
                                <div class="radio-group d-flex gap-3">
                                    <input type="radio" id="domestic" name="tipedonasis" value="Domestic" required>
                                    <label for="domestic">Domestic</label>

                                    <input type="radio" id="international" name="tipedonasis" value="International"
                                        required>
                                    <label for="international">International</label>
                                </div>
                            </div>

                            <!-- Input Name -->
                            <div class="row justify-content-center">
                                <input class="justify-content-center text-center"
                                    style="width: 327px; height: 40px; border-radius: 4px; border-color: #D3A029;border-style: solid"
                                    type="text" name="nama" placeholder="Name" required>
                            </div>

                            <!-- Donate Button -->
                            <div class="text-center pt-3">
                                <div id="donation-error" class="text-danger small fw-semibold mb-2 d-none"></div>
                                <button id="donate-submit" type="submit" class="button px-5 py-2"
                                    style="color: white; background-color: #D3A029; border-radius: 10px">Donate
                                    Now</button>
                                <div style="font-size: 10px">100% of your donation goes to help those in need</div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col d-flex justify-content-end align-items-center py-5 text-end reveal-right"
                    style="max-width: 700px ;font-size: 70px; font-weight: 800; color: white">
                    Join Us <br> Fight Against <br> Hunger
                </div>
            </div>

        </section>

        {{-- Total Donation --}}
        <div class=" py-4" style="background-color: #D3A029; color: white">
            <div class="container my-5">
                <div class="row justify-content-center reveal" style="font-size: 50px; font-weight: 800;">
                    TOTAL DONATION
                </div>
                <div class="row mb-3">
                    <div class="col reveal" style="transition-delay: 0.1s">
                        <div class="row justify-content-center"
                            style="font-size: 60px; font-weight: 700; margin-bottom: 10px"
                            data-countup="{{ $totalDomestic }}" data-prefix="Rp" data-separator=".">
                            Rp{{ number_format($totalDomestic, 0, ',', '.') }}
                        </div>
                        <div class="row justify-content-center" style="font-size: 35px; font-weight: 700">
                            Domestic
                        </div>
                    </div>
                    <div class="col reveal" style="transition-delay: 0.2s">
                        <div class="row justify-content-center"
                            style="font-size: 60px; font-weight: 700; margin-bottom: 10px"
                            data-countup="{{ $totalInternational }}" data-prefix="Rp" data-separator=".">
                            Rp{{ number_format($totalInternational, 0, ',', '.') }}
                        </div>
                        <div class="row justify-content-center" style="font-size: 35px; font-weight: 700">
                            International
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- artikel --}}
        <section id="artikel" style="padding-top: 60px">
            <div class="mx-auto my-5">
                <div class="h1 text-center reveal" style="font-weight: 700">Articles</div>
                <div id="artikel-container" class="mx-auto mb-5" style="width: 50%">
                    @include('partials.artikels')
                </div>
            </div>
        </section>

        {{-- About Us --}}
        <section id="aboutus">
            <div class="about-hero" style="background-image: url('{{ asset('img/BG.png') }}')">
                <div class="container">
                    <div class="about-center-wrap reveal">
                        <h2 class="about-eyebrow">About Us</h2>
                        <div class="about-center-photo">
                            <img src="{{ asset('img/Smile.png') }}" alt="Smiling children supported by ZeroHunger">
                        </div>
                        <div class="about-center-panel">
                            <h2 class="about-title">
                                Building a <span>Hunger-Free</span> Future
                            </h2>
                            <p class="about-desc">
                                Zero Hunger is a platform dedicated to eradicating global hunger
                                in line with SDG 2: Zero Hunger. Our team of activists,
                                nutritionists, and environmentalists promotes sustainable
                                food practices to ensure universal access to nutritious food.
                            </p>
                            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                                <span class="about-team-chip"><i class="fa-solid fa-bullhorn text-warning"></i> Activists</span>
                                <span class="about-team-chip"><i class="fa-solid fa-apple-whole text-warning"></i> Nutritionists</span>
                                <span class="about-team-chip"><i class="fa-solid fa-leaf text-warning"></i> Environmentalists</span>
                            </div>
                            <a href="#donate" class="about-cta-btn">
                                Support Our Cause <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row p-0 m-0">
                <div class="vision-mission-section">
                    <div class="container">
                        <div class="row g-4 justify-content-center align-items-stretch">
                            <div class="col-lg-6 reveal-left">
                                <div class="vision-mission-card">
                                    <div>
                                        <div class="vm-icon-badge">
                                            <i class="fa-solid fa-eye"></i>
                                        </div>
                                        <div class="vm-eyebrow">SDG 2 · Zero Hunger</div>
                                        <h2 class="vm-title">Our Vision</h2>
                                        <p class="vm-text">
                                            Achieving SDG 2, Zero Hunger, requires a focused approach. First,
                                            we must raise awareness about the pressing issues of hunger and malnutrition,
                                            ensuring that communities understand their impact. Next, we should provide support by delivering
                                            essential resources, such as nutritious food,
                                            farming tools, and education on sustainable agriculture. Finally, we need to empower change by
                                            building resilience and self-reliance,
                                            helping communities create sustainable solutions to break the cycle of hunger for the long term.
                                        </p>
                                    </div>
                                    <div class="vm-pills">
                                        <span class="vm-pill"><i class="fa-solid fa-bullhorn me-1"></i>Raise Awareness</span>
                                        <span class="vm-pill"><i class="fa-solid fa-seedling me-1"></i>Deliver Support</span>
                                        <span class="vm-pill"><i class="fa-solid fa-bolt me-1"></i>Empower Change</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 reveal-right" style="transition-delay: 0.1s">
                                <div class="vision-mission-card">
                                    <div>
                                        <div class="vm-icon-badge">
                                            <i class="fa-solid fa-hand-holding-heart"></i>
                                        </div>
                                        <div class="vm-eyebrow">Our Commitment</div>
                                        <h2 class="vm-title">Our Mission</h2>
                                        <p class="vm-text">
                                            Our mission is to create a world where every child sleeps well-fed,
                                            free from the pains of hunger. We strive to empower families with access
                                            to nutritious food and the resources needed to grow their own, fostering resilience and
                                            self-reliance.
                                            By building sustainable food systems that prioritize inclusivity and equity, we aim to leave no
                                            one behind in the fight against hunger and malnutrition.
                                        </p>
                                    </div>
                                    <div class="vm-pills">
                                        <span class="vm-pill"><i class="fa-solid fa-bowl-food me-1"></i>Nutritious Food</span>
                                        <span class="vm-pill"><i class="fa-solid fa-people-group me-1"></i>Self-Reliance</span>
                                        <span class="vm-pill"><i class="fa-solid fa-scale-balanced me-1"></i>Inclusive Equity</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Donation Confirmation Modal --}}
    <div class="modal fade" id="donateConfirmModal" tabindex="-1" aria-labelledby="donateConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content donate-modal-content">
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="donate-modal-icon mb-3">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <h4 class="fw-bold mb-2" id="donateConfirmModalLabel">Confirm Your Donation</h4>
                    <p class="text-muted mb-4" style="font-size: 14px;">
                        Please review your donation details before proceeding.
                    </p>
                    <div class="donate-summary-box text-start mb-4">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Donor Name</span>
                            <span class="fw-bold text-dark" id="confirm-donor-name">-</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Destination</span>
                            <span class="fw-bold text-dark" id="confirm-donor-type">-</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <span class="text-muted">Donation Amount</span>
                            <span class="fw-bold" style="color: #b8861b; font-size: 18px;" id="confirm-donor-amount">Rp0</span>
                        </div>
                    </div>
                    <div id="confirm-donate-error" class="text-danger small fw-semibold mb-3 d-none"></div>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-pill fw-semibold" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" id="confirm-donate-btn" class="btn donate-modal-btn px-4 py-2 rounded-pill fw-bold">
                            Confirm Donation
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Thank You Modal --}}
    <div class="modal fade" id="donateThankYouModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="donateThankYouModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content donate-modal-content">
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="donate-modal-icon donate-modal-icon-success mb-3">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h3 class="fw-bold mb-2" id="donateThankYouModalLabel">Thank You for Your Donation!</h3>
                    <p class="text-muted mb-3" id="thankyou-message" style="font-size: 15px; line-height: 1.7;">
                        Your generosity helps bring us closer to a world without hunger.
                    </p>
                    <div class="donate-countdown-badge">
                        <i class="fa-solid fa-rotate me-1"></i>
                        Refreshing page in <span id="thankyou-countdown" class="fw-bold">3</span> seconds...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
@endsection
