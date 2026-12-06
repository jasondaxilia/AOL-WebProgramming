document.addEventListener("DOMContentLoaded", function () {
    // Tombol donasi
    const amountButtons = document.querySelectorAll(".amount-option");
    amountButtons.forEach((button) => {
        button.addEventListener("click", function () {
            amountButtons.forEach((btn) => btn.classList.remove("active"));
            this.classList.add("active");

            const selectedAmount = this.getAttribute("data-donasi");
            document.getElementById("totaldonasis").value = selectedAmount;

            document.getElementById("manualdonasi").value = "";
        });
    });

    // Input manual
    const manualInput = document.getElementById("manualdonasi");
    if (manualInput) {
        manualInput.addEventListener("input", function () {
            const manualValue = this.value;

            if (manualValue) {
                amountButtons.forEach((btn) => btn.classList.remove("active"));
                document.getElementById("totaldonasis").value = manualValue;
            } else {
                document.getElementById("totaldonasis").value = "";
            }
        });
    }

    // Domestic / International
    const radios = document.querySelectorAll(
        ".radio-group input[type='radio']"
    );
    radios.forEach((radio) => {
        radio.addEventListener("change", function () {
            console.log(`Selected: ${this.value}`);
        });
    });

    // Donation Confirmation & Thank You Pop-up Flow
    const donationForm = document.getElementById("donation-form");
    const donationError = document.getElementById("donation-error");
    const confirmModalEl = document.getElementById("donateConfirmModal");
    const thankYouModalEl = document.getElementById("donateThankYouModal");
    const confirmBtn = document.getElementById("confirm-donate-btn");
    const confirmError = document.getElementById("confirm-donate-error");

    function formatRupiah(amount) {
        const num = parseInt(amount, 10) || 0;
        return "Rp" + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    if (donationForm && confirmModalEl && thankYouModalEl && window.bootstrap) {
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        const thankYouModal = new bootstrap.Modal(thankYouModalEl);

        donationForm.addEventListener("submit", function (event) {
            event.preventDefault();

            if (donationError) {
                donationError.classList.add("d-none");
                donationError.textContent = "";
            }

            const manualVal = manualInput ? manualInput.value.trim() : "";
            const totalField = document.getElementById("totaldonasis");
            if (manualVal) {
                totalField.value = manualVal;
            }

            const amount = parseInt(totalField.value, 10);
            const selectedRadio = donationForm.querySelector(
                'input[name="tipedonasis"]:checked'
            );
            const nameInput = donationForm.querySelector('input[name="nama"]');
            const donorName = nameInput ? nameInput.value.trim() : "";

            if (!amount || amount < 1) {
                if (donationError) {
                    donationError.textContent =
                        "Please select or enter a valid donation amount.";
                    donationError.classList.remove("d-none");
                }
                return;
            }

            if (!selectedRadio) {
                if (donationError) {
                    donationError.textContent =
                        "Please choose Domestic or International.";
                    donationError.classList.remove("d-none");
                }
                return;
            }

            if (!donorName) {
                if (donationError) {
                    donationError.textContent = "Please enter your name.";
                    donationError.classList.remove("d-none");
                }
                if (nameInput) nameInput.focus();
                return;
            }

            document.getElementById("confirm-donor-name").textContent = donorName;
            document.getElementById("confirm-donor-type").textContent =
                selectedRadio.value;
            document.getElementById("confirm-donor-amount").textContent =
                formatRupiah(amount);

            if (confirmError) {
                confirmError.classList.add("d-none");
                confirmError.textContent = "";
            }

            confirmModal.show();
        });

        if (confirmBtn) {
            confirmBtn.addEventListener("click", async function () {
                const originalText = confirmBtn.innerHTML;
                confirmBtn.disabled = true;
                confirmBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...';

                if (confirmError) {
                    confirmError.classList.add("d-none");
                    confirmError.textContent = "";
                }

                try {
                    const formData = new FormData(donationForm);
                    const response = await fetch(donationForm.action, {
                        method: "POST",
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            Accept: "application/json",
                        },
                        body: formData,
                    });

                    if (!response.ok) {
                        const errData = await response.json().catch(() => ({}));
                        throw new Error(
                            errData.message ||
                                "Failed to submit donation. Please try again."
                        );
                    }

                    const donorName =
                        document.getElementById("confirm-donor-name").textContent;
                    const donorType =
                        document.getElementById("confirm-donor-type").textContent;
                    const donorAmount =
                        document.getElementById("confirm-donor-amount").textContent;

                    const thankYouMsg = document.getElementById("thankyou-message");
                    if (thankYouMsg) {
                        thankYouMsg.textContent = `Thank you, ${donorName}! Your generous donation of ${donorAmount} (${donorType}) will help bring us closer to a world without hunger.`;
                    }

                    confirmModal.hide();

                    setTimeout(() => {
                        thankYouModal.show();

                        let secondsLeft = 3;
                        const countdownEl = document.getElementById(
                            "thankyou-countdown"
                        );
                        if (countdownEl) countdownEl.textContent = secondsLeft;

                        const timer = setInterval(() => {
                            secondsLeft -= 1;
                            if (countdownEl && secondsLeft >= 0) {
                                countdownEl.textContent = secondsLeft;
                            }
                            if (secondsLeft <= 0) {
                                clearInterval(timer);
                                window.location.reload();
                            }
                        }, 1000);
                    }, 220);
                } catch (error) {
                    if (confirmError) {
                        confirmError.textContent = error.message;
                        confirmError.classList.remove("d-none");
                    }
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalText;
                }
            });
        }
    }

    // Scroll Reveal Observer
    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add("is-visible");
                observer.unobserve(entry.target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: "0px 0px -40px 0px",
        }
    );

    function observeReveals(root = document) {
        const elements = root.querySelectorAll(
            ".reveal:not(.is-visible), .reveal-left:not(.is-visible), .reveal-right:not(.is-visible)"
        );
        elements.forEach((el) => revealObserver.observe(el));
    }

    observeReveals(document);

    // Count-up animation for numbers
    function formatNumber(value, separator) {
        const rounded = Math.round(value).toString();
        if (!separator) return rounded;
        return rounded.replace(/\B(?=(\d{3})+(?!\d))/g, separator);
    }

    function animateCountUp(el) {
        const target = parseInt(el.getAttribute("data-countup"), 10);
        if (Number.isNaN(target)) return;

        const prefix = el.getAttribute("data-prefix") || "";
        const separator = el.getAttribute("data-separator") || "";
        const duration = target > 1000 ? 1400 : 900;
        const startTime = performance.now();

        function update(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;

            el.textContent = prefix + formatNumber(current, separator);

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = prefix + formatNumber(target, separator);
            }
        }

        requestAnimationFrame(update);
    }

    const countUpObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                animateCountUp(entry.target);
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.3 }
    );

    document.querySelectorAll("[data-countup]").forEach((el) => {
        countUpObserver.observe(el);
    });

    // Scroll Progress, Navbar Shadow & Back-to-Top
    const progressBar = document.getElementById("scroll-progress");
    const navbar = document.querySelector(".navbar.fixed-top");
    const backToTopBtn = document.getElementById("back-to-top");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
    const trackedSections = ["home", "donate", "artikel", "aboutus"]
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    function handleScroll() {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const docHeight =
            document.documentElement.scrollHeight -
            document.documentElement.clientHeight;

        if (progressBar && docHeight > 0) {
            progressBar.style.width = `${(scrollTop / docHeight) * 100}%`;
        }

        if (navbar) {
            navbar.classList.toggle("navbar-scrolled", scrollTop > 20);
        }

        if (backToTopBtn) {
            backToTopBtn.classList.toggle("show", scrollTop > 400);
        }

        // Highlight active nav section
        let activeId = "home";
        if (
            window.innerHeight + scrollTop >=
            document.documentElement.scrollHeight - 10
        ) {
            activeId = "aboutus";
        } else {
            trackedSections.forEach((section) => {
                const top =
                    section.getBoundingClientRect().top + scrollTop - 160;
                if (scrollTop >= top) {
                    activeId = section.id;
                }
            });
        }

        navLinks.forEach((link) => {
            const href = link.getAttribute("href");
            link.classList.toggle("active-section", href === `#${activeId}`);
        });
    }

    window.addEventListener("scroll", handleScroll, { passive: true });
    handleScroll();

    if (backToTopBtn) {
        backToTopBtn.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    // AJAX Pagination untuk Artikel
    const artikelContainer = document.getElementById("artikel-container");
    const artikelSection = document.getElementById("artikel");

    function getPageParam(urlString) {
        try {
            const parsed = new URL(urlString, window.location.origin);
            return parsed.searchParams.get("page") || "1";
        } catch {
            return "1";
        }
    }

    let currentArtikelPage = getPageParam(window.location.href);

    async function loadArticles(
        url,
        pushHistory = true,
        shouldScroll = true
    ) {
        if (!artikelContainer) return;

        artikelContainer.style.opacity = "0.6";
        artikelContainer.style.pointerEvents = "none";

        try {
            const cleanUrl = new URL(url, window.location.origin);
            cleanUrl.hash = "";

            const response = await fetch(cleanUrl.toString(), {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP error ${response.status}`);
            }

            const html = await response.text();
            artikelContainer.innerHTML = html;
            observeReveals(artikelContainer);
            currentArtikelPage = getPageParam(cleanUrl.toString());

            if (pushHistory) {
                window.history.pushState(
                    { path: cleanUrl.toString() },
                    "",
                    cleanUrl.toString()
                );
            }

            if (
                shouldScroll &&
                artikelSection &&
                artikelSection.getBoundingClientRect().top < 0
            ) {
                artikelSection.scrollIntoView({ behavior: "smooth" });
            }
        } catch (error) {
            console.error("Gagal memuat halaman artikel:", error);
            window.location.href = url;
        } finally {
            artikelContainer.style.opacity = "1";
            artikelContainer.style.pointerEvents = "auto";
        }
    }

    if (artikelContainer) {
        artikelContainer.addEventListener("click", function (event) {
            const link = event.target.closest(".pagination a");
            if (!link) return;

            const url = link.getAttribute("href");
            if (!url) return;

            event.preventDefault();
            loadArticles(url, true, true);
        });

        window.addEventListener("popstate", function () {
            const nextPage = getPageParam(window.location.href);
            // Abaikan popstate yang dipicu oleh perubahan #hash (misal klik #aboutus)
            if (nextPage === currentArtikelPage) return;
            loadArticles(window.location.href, false, false);
        });
    }
});
