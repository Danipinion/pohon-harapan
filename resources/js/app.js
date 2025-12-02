import "./bootstrap";

// Alpine.js
import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

// Swiper
import Swiper from "swiper/bundle";
import "swiper/css/bundle";
window.Swiper = Swiper; // Make available globally or use in modules

//  AOS (Animate On Scroll)
import AOS from "aos";
import "aos/dist/aos.css";
AOS.init({
    duration: 800,
    once: true,
});
