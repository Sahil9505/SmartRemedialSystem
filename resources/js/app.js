import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Chart.defaults.font.family = 'Poppins, sans-serif';
Chart.defaults.color = '#cbd5e1';
Chart.defaults.borderColor = 'rgba(148, 163, 184, 0.12)';
Chart.defaults.plugins.legend.labels.boxWidth = 12;
Chart.defaults.plugins.legend.labels.boxHeight = 12;
Chart.defaults.plugins.tooltip.backgroundColor = '#020617';
Chart.defaults.plugins.tooltip.borderColor = 'rgba(56, 189, 248, 0.2)';
Chart.defaults.plugins.tooltip.borderWidth = 1;

Alpine.start();
