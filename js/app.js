// ##########for triger#####
const toggleBtn = document.getElementById('toggle-btn');
const closeBtn = document.getElementById('close-btn');
const sidebar = document.getElementById('sidebar');

function openSidebar() {
sidebar.classList.remove('-translate-x-full');
sidebar.classList.add('translate-x-0');
toggleBtn.classList.add('hidden');
closeBtn.classList.remove('hidden');
}

function closeSidebar() {
sidebar.classList.add('-translate-x-full');
sidebar.classList.remove('translate-x-0');
toggleBtn.classList.remove('hidden');
closeBtn.classList.add('hidden');
}

toggleBtn.addEventListener('click', openSidebar);
closeBtn.addEventListener('click', closeSidebar);

// #########3slider
document.addEventListener('DOMContentLoaded', function () {
    var splide = new Splide('#splide-slider', {
        perPage: 3,
        rewind: true, // Allows looping to the first slide after the last
        gap: '1rem',  // Adds space between slides
        arrows: true, // Enables next/previous buttons
        pagination: false, // Disables pagination dots
        breakpoints: {
            640: {
                perPage: 1, // Shows 1 item per slide on mobile
                gap: '0.5rem',
            },
            1024: {
                perPage: 2, // Shows 2 items per slide on tablet
                gap: '1rem',
            },
        },
    });

    splide.mount();
});


