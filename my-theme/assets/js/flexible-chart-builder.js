/**
 * Flexible Chart Builder - Frontend JavaScript
 * Handles chart type selection and form management
 */

jQuery(document).ready(function($) {
    
    // Open chart type selector modal
    $('#open-chart-selector').on('click', function(e) {
        e.preventDefault();
        $('#chart-selector-modal').fadeIn(200);
    });
    
    // Close modal
    $('.close-modal, #chart-selector-modal').on('click', function(e) {
        if (e.target === this) {
            $('#chart-selector-modal').fadeOut(200);
        }
    });
    
    // Select a chart type
    $('.chart-type-option').on('click', function() {
        const chartType = $(this).data('type');
        $('#chart-selector-modal').fadeOut(200);
        showChartEditorModal(chartType);
    });
    
    // Delete chart
    $(document).on('click', '.delete-chart-btn', function() {
        if (confirm('Are you sure you want to delete this chart?')) {
            $(this).closest('.chart-item').fadeOut(300, function() {
                $(this).remove();
                updateChartIndices();
                
                // Show placeholder if no charts
                if ($('.chart-item').length === 0) {
                    $('#charts-list').html(`
                        <div class="no-charts-placeholder" style="text-align: center; padding: 60px 20px; background: #f9fafb; border-radius: 12px; border: 2px dashed #d1d5db;">
                            <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
                            <h4 style="margin: 0 0 8px 0; color: #6b7280;">No charts added yet</h4>
                            <p style="margin: 0; color: #9ca3af; font-size: 14px;">Click "Add Chart" above to create your first visualization</p>
                        </div>
                    `);
                }
            });
        }
    });
    
    // Show chart editor modal
    function showChartEditorModal(chartType, chartData = {}, editIndex = null) {
        const chartTypeData = window.chartTypes[chartType];
        
        if (!chartTypeData) {
            console.error('Chart type not found:', chartType);
            return;
        }
        
        const isEditing = editIndex !== null;
        const modalTitle = isEditing ? 'Edit Chart' : 'Add New Chart';
        
        let modalHtml = `
            <div style="padding: 24px 32px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="margin: 0 0 4px 0; font-size: 24px; color: #1f2937;">${modalTitle}</h2>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">${chartTypeData.icon} ${chartTypeData.label}</p>
                </div>
                <button type="button" class="close-editor-modal" style="background: none; border: none; font-size: 28px; color: #9ca3af; cursor: pointer; padding: 0; width: 32px; height: 32px; line-height: 1;">&times;</button>
            </div>
            <div id="chart-editor-form" style="padding: 32px; max-height: 60vh; overflow-y: auto;">
                ${generateChartFields(chartType, 0, chartData)}
            </div>
            <div style="padding: 20px 32px; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" class="button close-editor-modal">Cancel</button>
                <button type="button" class="button button-primary save-chart-btn" data-chart-type="${chartType}" data-edit-index="${editIndex}">
                    ${isEditing ? 'Update Chart' : 'Add Chart'}
                </button>
            </div>
        `;
        
        $('#chart-editor-modal > div').html(modalHtml);
        $('#chart-editor-modal').fadeIn(200);
    }
    
    // Close chart editor modal
    $(document).on('click', '.close-editor-modal, #chart-editor-modal', function(e) {
        if (e.target === this) {
            $('#chart-editor-modal').fadeOut(200);
        }
    });
    
    // Save chart from modal
    $(document).on('click', '.save-chart-btn', function() {
        const chartType = $(this).data('chart-type');
        const editIndex = $(this).data('edit-index');
        const chartData = collectChartData(chartType);
        
        if (editIndex !== null && editIndex !== 'null') {
            // Update existing chart
            updateChartAtIndex(editIndex, chartType, chartData);
        } else {
            // Add new chart
            addNewChart(chartType, chartData);
        }
        
        $('#chart-editor-modal').fadeOut(200);
    });
    
    // Collect form data
    function collectChartData(chartType) {
        const data = {};
        $('#chart-editor-form input, #chart-editor-form select, #chart-editor-form textarea').each(function() {
            const name = $(this).attr('name');
            if (name) {
                const fieldName = name.match(/\[data\]\[(.+?)\]/);
                if (fieldName) {
                    const value = $(this).val();
                    // Handle comma-separated values
                    if (fieldName[1].includes('categories') || fieldName[1].includes('values') || fieldName[1].includes('periods')) {
                        data[fieldName[1]] = value.split(',').map(v => v.trim());
                    } else {
                        data[fieldName[1]] = value;
                    }
                }
            }
        });
        return data;
    }
    
    // Add new chart to the list
    function addNewChart(chartType, chartData) {
        const chartIndex = $('.chart-item').length;
        const chartTypeData = window.chartTypes[chartType];
        
        if (!chartTypeData) {
            console.error('Chart type not found:', chartType);
            return;
        }
        
        let html = `
            <div class="chart-item" data-chart-type="${chartType}" data-index="${chartIndex}">
                <div class="chart-item-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 24px;">${chartTypeData.icon}</span>
                        <div>
                            <strong style="color: #1f2937; font-size: 16px;">${chartData.title || chartTypeData.label}</strong>
                            <p style="margin: 0; color: #6b7280; font-size: 13px;">${chartTypeData.label}</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="button edit-chart-btn" data-index="${chartIndex}">Edit</button>
                        <button type="button" class="button delete-chart-btn" data-index="${chartIndex}">Delete</button>
                    </div>
                </div>
                <input type="hidden" name="resource_charts[${chartIndex}][type]" value="${chartType}">
                ${generateHiddenFields(chartType, chartIndex, chartData)}
            </div>
        `;
        
        $('#charts-list').append(html);
        $('.no-charts-placeholder').remove();
    }
    
    // Generate hidden fields for saved data
    function generateHiddenFields(chartType, index, data) {
        let html = '';
        for (const [key, value] of Object.entries(data)) {
            const fieldValue = Array.isArray(value) ? value.join(',') : value;
            html += `<input type="hidden" name="resource_charts[${index}][data][${key}]" value="${fieldValue}">`;
        }
        return html;
    }
    
    // Edit existing chart
    $(document).on('click', '.edit-chart-btn', function() {
        const index = $(this).data('index');
        const $chartItem = $(`.chart-item[data-index="${index}"]`);
        const chartType = $chartItem.data('chart-type');
        
        // Collect current data
        const chartData = {};
        $chartItem.find('input[type="hidden"]').each(function() {
            const name = $(this).attr('name');
            if (name && name.includes('[data]')) {
                const fieldName = name.match(/\[data\]\[(.+?)\]/);
                if (fieldName) {
                    const value = $(this).val();
                    chartData[fieldName[1]] = value.includes(',') ? value.split(',') : value;
                }
            }
        });
        
        showChartEditorModal(chartType, chartData, index);
    });
    
    // Update chart at specific index
    function updateChartAtIndex(index, chartType, chartData) {
        const $chartItem = $(`.chart-item[data-index="${index}"]`);
        const chartTypeData = window.chartTypes[chartType];
        
        // Update the display
        $chartItem.find('strong').first().text(chartData.title || chartTypeData.label);
        
        // Update hidden fields
        $chartItem.find('input[type="hidden"][name*="[data]"]').remove();
        $chartItem.append(generateHiddenFields(chartType, index, chartData));
    }
    
    // Generate form fields for chart type
    function generateChartFields(chartType, chartIndex, data = {}) {
        let html = '';
        
        switch(chartType) {
            case 'statistics_cards':
                html += generateStatisticsCardsFields(chartIndex, data);
                break;
            case 'bar_chart':
                html += generateBarChartFields(chartIndex, data);
                break;
            case 'line_chart':
            case 'area_chart':
                html += generateLineChartFields(chartIndex, data);
                break;
            case 'pie_chart':
            case 'donut_chart':
                html += generatePieChartFields(chartIndex, data);
                break;
            case 'progress_bars':
                html += generateProgressBarsFields(chartIndex, data);
                break;
            case 'animated_counter':
                html += generateAnimatedCounterFields(chartIndex, data);
                break;
            case 'stacked_growth':
                html += generateStackedGrowthFields(chartIndex, data);
                break;
            case 'gauge_chart':
                html += generateGaugeChartFields(chartIndex, data);
                break;
            default:
                html += '<p>Chart configuration coming soon...</p>';
        }
        
        return html;
    }
    
    // Field generators for each chart type
    function generateStatisticsCardsFields(index, data) {
        return `
            <div class="form-field">
                <label>Number of Cards:</label>
                <input type="number" class="cards-count" value="3" min="1" max="4">
                <button type="button" class="button generate-card-fields">Generate Fields</button>
            </div>
            <div class="cards-container"></div>
        `;
    }
    
    function generateBarChartFields(index, data) {
        const title = data.title || '';
        const categories = (data.categories || []).join(', ');
        const values = (data.values || []).join(', ');
        
        return `
            <div class="form-field">
                <label>Chart Title:</label>
                <input type="text" name="resource_charts[${index}][data][title]" value="${title}" placeholder="e.g., Monthly Sales">
            </div>
            <div class="form-field">
                <label>Categories (comma-separated):</label>
                <input type="text" name="resource_charts[${index}][data][categories]" value="${categories}" placeholder="e.g., Q1, Q2, Q3, Q4">
            </div>
            <div class="form-field">
                <label>Values (comma-separated):</label>
                <input type="text" name="resource_charts[${index}][data][values]" value="${values}" placeholder="e.g., 45, 67, 89, 72">
            </div>
        `;
    }
    
    function generateLineChartFields(index, data) {
        const title = data.title || '';
        const periods = (data.periods || []).join(', ');
        const dataset1Values = (data.dataset1_values || []).join(', ');
        const dataset1Name = data.dataset1_name || '';
        
        return `
            <div class="form-field">
                <label>Chart Title:</label>
                <input type="text" name="resource_charts[${index}][data][title]" value="${title}" placeholder="e.g., Monthly Revenue">
            </div>
            <div class="form-field">
                <label>Periods (comma-separated):</label>
                <input type="text" name="resource_charts[${index}][data][periods]" value="${periods}" placeholder="e.g., Jan, Feb, Mar, Apr">
            </div>
            <div class="form-field">
                <label>Dataset Name:</label>
                <input type="text" name="resource_charts[${index}][data][dataset1_name]" value="${dataset1Name}" placeholder="e.g., Revenue">
            </div>
            <div class="form-field">
                <label>Dataset Values (comma-separated):</label>
                <input type="text" name="resource_charts[${index}][data][dataset1_values]" value="${dataset1Values}" placeholder="e.g., 150, 200, 180, 220">
            </div>
        `;
    }
    
    function generatePieChartFields(index, data) {
        const title = data.title || '';
        const categories = (data.categories || []).join(', ');
        const values = (data.values || []).join(', ');
        
        return `
            <div class="form-field">
                <label>Chart Title:</label>
                <input type="text" name="resource_charts[${index}][data][title]" value="${title}" placeholder="e.g., Market Share">
            </div>
            <div class="form-field">
                <label>Categories (comma-separated):</label>
                <input type="text" name="resource_charts[${index}][data][categories]" value="${categories}" placeholder="e.g., Technology, Finance, Healthcare">
            </div>
            <div class="form-field">
                <label>Values (comma-separated):</label>
                <input type="text" name="resource_charts[${index}][data][values]" value="${values}" placeholder="e.g., 55, 25, 20">
            </div>
        `;
    }
    
    function generateProgressBarsFields(index, data) {
        const title = data.title || '';
        
        return `
            <div class="form-field">
                <label>Chart Title:</label>
                <input type="text" name="resource_charts[${index}][data][title]" value="${title}" placeholder="e.g., Implementation Challenges">
            </div>
            <div class="form-field">
                <label>Number of Items:</label>
                <input type="number" class="items-count" value="3" min="1" max="10">
                <button type="button" class="button generate-progress-fields">Generate Fields</button>
            </div>
            <div class="progress-items-container"></div>
        `;
    }
    
    function generateAnimatedCounterFields(index, data) {
        return `
            <div class="form-field">
                <label>Value:</label>
                <input type="number" name="resource_charts[${index}][data][value]" value="${data.value || 87}" placeholder="87">
            </div>
            <div class="form-field">
                <label>Max Value:</label>
                <input type="number" name="resource_charts[${index}][data][max]" value="${data.max || 100}" placeholder="100">
            </div>
            <div class="form-field">
                <label>Suffix:</label>
                <input type="text" name="resource_charts[${index}][data][suffix]" value="${data.suffix || '%'}" placeholder="%">
            </div>
            <div class="form-field">
                <label>Label:</label>
                <input type="text" name="resource_charts[${index}][data][label]" value="${data.label || ''}" placeholder="Success Rate">
            </div>
        `;
    }
    
    function generateStackedGrowthFields(index, data) {
        return `
            <div class="form-field">
                <label>Total Value:</label>
                <input type="number" name="resource_charts[${index}][data][total]" value="${data.total || 100}" placeholder="100">
            </div>
            <div class="form-field">
                <label>Label:</label>
                <input type="text" name="resource_charts[${index}][data][label]" value="${data.label || ''}" placeholder="Organizations">
            </div>
            <div class="form-field">
                <label>Suffix:</label>
                <input type="text" name="resource_charts[${index}][data][suffix]" value="${data.suffix || '+'}" placeholder="+">
            </div>
        `;
    }
    
    function generateGaugeChartFields(index, data) {
        return `
            <div class="form-field">
                <label>Value:</label>
                <input type="number" name="resource_charts[${index}][data][value]" value="${data.value || 24}" placeholder="24">
            </div>
            <div class="form-field">
                <label>Max Value:</label>
                <input type="number" name="resource_charts[${index}][data][max]" value="${data.max || 72}" placeholder="72">
            </div>
            <div class="form-field">
                <label>Unit:</label>
                <input type="text" name="resource_charts[${index}][data][unit]" value="${data.unit || 'hr'}" placeholder="hr">
            </div>
            <div class="form-field">
                <label>Label:</label>
                <input type="text" name="resource_charts[${index}][data][label]" value="${data.label || ''}" placeholder="Response Time">
            </div>
        `;
    }
    
    // Update chart indices after reordering or deletion
    function updateChartIndices() {
        $('.chart-item').each(function(index) {
            $(this).attr('data-index', index);
            $(this).find('input').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    const newName = name.replace(/resource_charts\[\d+\]/, `resource_charts[${index}]`);
                    $(this).attr('name', newName);
                }
            });
            $(this).find('.edit-chart-btn, .delete-chart-btn').each(function() {
                $(this).attr('data-index', index);
            });
        });
    }
    
});
