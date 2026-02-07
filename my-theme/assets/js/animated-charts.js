/**
 * Animated Charts - Scroll-triggered animations
 */

(function() {
    'use strict';
    
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAnimatedCharts);
    } else {
        initAnimatedCharts();
    }
    
    function initAnimatedCharts() {
        // Animated Counter
        const counterCharts = document.querySelectorAll('.animated-counter');
        
        // Stacked Growth
        const stackedGrowthCharts = document.querySelectorAll('.stacked-growth-chart');
        
        // Gauge Charts
        const gaugeCharts = document.querySelectorAll('.gauge-chart');
        
        if (counterCharts.length === 0 && stackedGrowthCharts.length === 0 && gaugeCharts.length === 0) {
            return;
        }
        
        // Intersection Observer for scroll-based animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (entry.target.classList.contains('animated-counter')) {
                        animateCounter(entry.target);
                    } else if (entry.target.classList.contains('stacked-growth-chart')) {
                        animateStackedGrowth(entry.target);
                    } else if (entry.target.classList.contains('gauge-chart')) {
                        animateGauge(entry.target);
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        
        counterCharts.forEach(chart => observer.observe(chart));
        stackedGrowthCharts.forEach(chart => observer.observe(chart));
        gaugeCharts.forEach(chart => observer.observe(chart));
    }
    
    function animateCounter(element) {
        const target = parseInt(element.dataset.target) || 87;
        const duration = parseInt(element.dataset.duration) || 2000;
        const numberElement = element.querySelector('.counter-number');
        
        if (!numberElement) return;
        
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
        
        animateValue(numberElement, 0, target, duration);
    }
    
    function animateStackedGrowth(element) {
        const target = parseInt(element.dataset.target) || 100;
        const duration = parseInt(element.dataset.duration) || 2100;
        const numberElement = element.querySelector('.counter-number');
        const segments = element.querySelectorAll('.bar-segment');
        
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
        
        if (numberElement) {
            animateValue(numberElement, 0, target, duration);
        }
        
        segments.forEach((segment, index) => {
            const height = segment.dataset.height;
            const delay = parseInt(segment.dataset.delay) || 0;
            
            setTimeout(() => {
                segment.style.height = height + '%';
            }, delay);
        });
    }
    
    function animateGauge(element) {
        const value = parseInt(element.dataset.value) || 24;
        const max = parseInt(element.dataset.max) || 72;
        const duration = parseInt(element.dataset.duration) || 2000;
        const numberElement = element.querySelector('.gauge-number');
        const needle = element.querySelector('.gauge-needle');
        
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
        
        if (numberElement) {
            animateValue(numberElement, 0, value, duration);
        }
        
        if (needle) {
            const percentage = (value / max) * 100;
            const rotation = -90 + (percentage * 1.8);
            needle.style.transform = `rotate(${rotation}deg)`;
        }
    }
    
    function animateValue(element, start, end, duration) {
        const range = end - start;
        const increment = range / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= end) {
                element.textContent = Math.round(end);
                clearInterval(timer);
            } else {
                element.textContent = Math.round(current);
            }
        }, 16);
    }
})();
