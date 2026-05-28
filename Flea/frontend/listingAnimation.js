document.addEventListener("DOMContentLoaded", () => {
    const listings = document.querySelectorAll('.col-md-4.mb-2');

    const observerOptions = { 
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const listingObserver = new IntersectionObserver((entries, observer) => { 
        entries.forEach(entry => { 
            if (entry.isIntersecting) { 
                entry.target.classList.add('slide-in'); 
                observer.unobserve(entry.target);
            } 
            });
        }, observerOptions);

        listings.forEach(listing => {
            listingObserver.observe(listing);
        });
    });