import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'iconify-icon';

gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.Chart = Chart;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.Lenis = Lenis;

Alpine.start();
