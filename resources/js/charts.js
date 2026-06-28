/**
 * CompMap Chart.js Configuration Module
 * Exports Chart.js and provides factory functions for CompMap charts
 */
import Chart from 'chart.js/auto';

// Make Chart available globally for inline scripts in Blade templates
window.Chart = Chart;

// ═══════════════════════════════════════════════════
// Shared Chart.js Config
// ═══════════════════════════════════════════════════

const isDark = document.documentElement.classList.contains('dark');

const COLORS = {
    lilac: '#A294CD',
    lilacTransparent: 'rgba(162, 148, 205, 0.25)',
    lilacDark: '#6B5B95',
    coklat: '#4A2C1D',
    coklatLight: '#8B5E3C',
    coklatTransparent: isDark ? 'rgba(255, 255, 255, 0.2)' : 'rgba(74, 44, 29, 0.3)',
    coklatBgTransparent: isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(74, 44, 29, 0.06)',
    gridLine: isDark ? 'rgba(255, 255, 255, 0.15)' : 'rgba(74, 44, 29, 0.08)',
    textPrimary: isDark ? '#f8fafc' : '#4A2C1D',
    textSecondary: isDark ? '#cbd5e1' : '#8B5E3C',
};

const FONT_FAMILY = 'Inter';

/**
 * Default radar chart options for CompMap
 */
window.compMapRadarOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        r: {
            beginAtZero: true,
            max: 100,
            ticks: {
                stepSize: 20,
                font: { family: FONT_FAMILY, size: 10 },
                color: COLORS.textSecondary,
                backdropColor: 'transparent',
            },
            pointLabels: {
                font: { family: FONT_FAMILY, size: 11, weight: '600' },
                color: COLORS.textPrimary,
            },
            grid: { color: COLORS.gridLine },
            angleLines: { color: COLORS.gridLine },
        }
    },
};

/**
 * Create radar chart datasets
 */
window.compMapRadarDatasets = function (userData, standardData) {
    return [
        {
            label: 'Skor Anda',
            data: userData,
            backgroundColor: COLORS.lilacTransparent,
            borderColor: COLORS.lilac,
            borderWidth: 2.5,
            pointBackgroundColor: COLORS.lilac,
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
        },
        {
            label: 'Standar Industri',
            data: standardData,
            backgroundColor: COLORS.coklatBgTransparent,
            borderColor: COLORS.coklatTransparent,
            borderWidth: 1.5,
            borderDash: [5, 5],
            pointBackgroundColor: COLORS.coklatTransparent,
            pointBorderColor: '#fff',
            pointBorderWidth: 1,
            pointRadius: 3,
            pointHoverRadius: 5,
        }
    ];
};

/**
 * Create a line chart gradient fill
 */
window.compMapLineGradient = function (ctx, height = 280) {
    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, height);
    gradient.addColorStop(0, 'rgba(162, 148, 205, 0.3)');
    gradient.addColorStop(1, 'rgba(162, 148, 205, 0.02)');
    return gradient;
};

/**
 * Default line chart options for CompMap
 */
window.compMapLineOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
            position: 'top',
            align: 'end',
            labels: {
                font: { family: FONT_FAMILY, size: 11 },
                color: COLORS.textSecondary,
                usePointStyle: true,
                pointStyle: 'circle',
                padding: 16,
            }
        },
        tooltip: {
            backgroundColor: isDark ? '#1e293b' : COLORS.coklat,
            titleFont: { family: FONT_FAMILY, size: 12 },
            bodyFont: { family: FONT_FAMILY, size: 12 },
            padding: 12,
            cornerRadius: 12,
            displayColors: false,
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            max: 100,
            ticks: {
                stepSize: 20,
                font: { family: FONT_FAMILY, size: 11 },
                color: COLORS.textSecondary,
            },
            grid: { color: COLORS.coklatBgTransparent },
        },
        x: {
            ticks: {
                font: { family: FONT_FAMILY, size: 11 },
                color: COLORS.textSecondary,
            },
            grid: { display: false },
        }
    },
};

export default Chart;
