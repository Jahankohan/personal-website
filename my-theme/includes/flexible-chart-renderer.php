<?php
/**
 * Flexible Chart Renderer - Frontend Display
 * Renders charts created with the flexible chart builder
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main function to render all charts for a resource
 */
function render_resource_charts($post_id, $category_color) {
    $charts = get_post_meta($post_id, 'resource_charts', true);
    
    // Only render if this specific resource has chart data
    if (empty($charts) || !is_array($charts) || count($charts) === 0) {
        return; // Don't show anything if no charts
    }
    
    echo '<div class="space-y-6">';
    
    foreach ($charts as $chart) {
        $type = $chart['type'] ?? '';
        $data = $chart['data'] ?? array();
        
        // Wrap each chart in its own container for proper separation
        echo '<div class="chart-item">';
        
        switch ($type) {
            case 'statistics_cards':
                render_statistics_cards($data);
                break;
            case 'bar_chart':
                render_bar_chart($data, $category_color);
                break;
            case 'line_chart':
                render_line_chart($data, $category_color);
                break;
            case 'area_chart':
                render_area_chart($data, $category_color);
                break;
            case 'pie_chart':
                render_pie_chart($data, $category_color);
                break;
            case 'donut_chart':
                render_donut_chart($data, $category_color);
                break;
            case 'progress_bars':
                render_progress_bars($data, $category_color);
                break;
            case 'stacked_bar':
                render_stacked_bar($data, $category_color);
                break;
            case 'funnel_chart':
                render_funnel_chart($data, $category_color);
                break;
            case 'radar_chart':
                render_radar_chart($data, $category_color);
                break;
        }
        
        echo '</div>'; // chart-item
    }
    
    echo '</div>';
}

/**
 * Render Statistics Cards
 */
function render_statistics_cards($data) {
    if (empty($data['cards'])) return;
    
    $cards = $data['cards'];
    $card_count = count($cards);
    $grid_class = $card_count <= 2 ? 'sm:grid-cols-2' : 'sm:grid-cols-3';
    
    echo '<div class="grid ' . $grid_class . ' gap-3">';
    foreach ($cards as $card) {
        $label = $card['label'] ?? '';
        $value = $card['value'] ?? '';
        $color = $card['color'] ?? '#06b6d4';
        
        // Modern card with gradient and better contrast
        echo '<div class="relative overflow-hidden rounded-xl p-5 shadow-sm border border-gray-100 bg-gradient-to-br from-white to-gray-50 hover:shadow-md transition-shadow">';
        echo '<div class="absolute top-0 right-0 w-20 h-20 rounded-full" style="background: ' . $color . '; opacity: 0.1; transform: translate(30%, -30%);"></div>';
        echo '<div class="relative z-10">';
        echo '<div class="text-3xl font-bold mb-1" style="color: ' . $color . ';">' . esc_html($value) . '</div>';
        echo '<div class="text-xs font-medium text-gray-600 uppercase tracking-wide">' . esc_html($label) . '</div>';
        echo '</div>';
        echo '</div>';
    }
    echo '</div>';
}

/**
 * Render Bar Chart
 */
function render_bar_chart($data, $category_color) {
    if (empty($data['categories']) || empty($data['values'])) return;
    
    $title = $data['title'] ?? 'Bar Chart';
    $categories = $data['categories'];
    $values = $data['values'];
    $orientation = $data['orientation'] ?? 'vertical';
    $max_value = max($values);
    
    echo '<div class="bg-gray-50/50 rounded-lg p-4 border border-gray-100">';
    echo '<h4 class="text-sm font-semibold text-gray-900 mb-3">' . esc_html($title) . '</h4>';
    echo '<div class="recharts-responsive-container" style="width: 100%; height: 200px;">';
    
    if ($orientation === 'vertical') {
        echo '<div class="flex items-end justify-around gap-4" style="height: 200px;">';
        foreach ($categories as $index => $category) {
            $value = $values[$index] ?? 0;
            $height = ($value / $max_value) * 100;
            echo '<div class="flex flex-col items-center flex-1">';
            echo '<div class="w-full bg-gradient-to-t rounded-t-lg transition-all duration-500" style="height: ' . $height . '%; background: linear-gradient(to top, ' . $category_color . ', ' . $category_color . '80); min-height: 10px;"></div>';
            echo '<div class="text-xs text-gray-600 mt-2 text-center">' . esc_html($category) . '</div>';
            echo '<div class="text-sm font-semibold" style="color: ' . $category_color . ';">' . esc_html($value) . '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="space-y-4">';
        foreach ($categories as $index => $category) {
            $value = $values[$index] ?? 0;
            $width = ($value / $max_value) * 100;
            echo '<div>';
            echo '<div class="flex justify-between mb-2">';
            echo '<span class="text-sm text-gray-700">' . esc_html($category) . '</span>';
            echo '<span class="text-sm font-semibold" style="color: ' . $category_color . ';">' . esc_html($value) . '</span>';
            echo '</div>';
            echo '<div class="w-full bg-gray-200 rounded-full h-3">';
            echo '<div class="h-3 rounded-full transition-all duration-500" style="width: ' . $width . '%; background-color: ' . $category_color . ';"></div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    }
    
    echo '</div>';
    echo '</div>';
}

/**
 * Render Line Chart
 */
function render_line_chart($data, $category_color) {
    if (empty($data['periods']) || empty($data['dataset1_values'])) return;
    
    $title = $data['title'] ?? 'Line Chart';
    $periods = $data['periods'];
    $dataset1_values = $data['dataset1_values'];
    $dataset2_values = $data['dataset2_values'] ?? array();
    $dataset1_name = $data['dataset1_name'] ?? 'Dataset 1';
    $dataset2_name = $data['dataset2_name'] ?? 'Dataset 2';
    
    echo '<div class="bg-gray-50/50 rounded-lg p-4 border border-gray-100">';
    echo '<h4 class="text-sm font-semibold text-gray-900 mb-3">' . esc_html($title) . '</h4>';
    echo '<div class="recharts-responsive-container" style="width: 100%; height: 220px;">';
    
    $all_values = empty($dataset2_values) ? $dataset1_values : array_merge($dataset1_values, $dataset2_values);
    $max_value = max($all_values);
    $min_value = min($all_values);
    $range = $max_value - $min_value;
    if ($range == 0) $range = 1;
    
    // SVG Line Chart
    $width = 100;
    $height = 60;
    $step = $width / (count($periods) - 1);
    
    echo '<svg viewBox="0 0 ' . $width . ' ' . $height . '" style="width: 100%; height: 100%;" preserveAspectRatio="none">';
    
    // Grid lines
    for ($i = 0; $i <= 4; $i++) {
        $y = ($i * $height / 4);
        echo '<line x1="0" y1="' . $y . '" x2="' . $width . '" y2="' . $y . '" stroke="#e5e7eb" stroke-width="0.2" />';
    }
    
    // Dataset 1 line
    $points1 = [];
    foreach ($dataset1_values as $index => $value) {
        $x = $index * $step;
        $y = $height - ((($value - $min_value) / $range) * $height);
        $points1[] = $x . ',' . $y;
    }
    echo '<polyline points="' . implode(' ', $points1) . '" fill="none" stroke="#06b6d4" stroke-width="0.5" />';
    
    // Dataset 1 points
    foreach ($dataset1_values as $index => $value) {
        $x = $index * $step;
        $y = $height - ((($value - $min_value) / $range) * $height);
        echo '<circle cx="' . $x . '" cy="' . $y . '" r="0.8" fill="#06b6d4" />';
    }
    
    // Dataset 2 line (if exists)
    if (!empty($dataset2_values)) {
        $points2 = [];
        foreach ($dataset2_values as $index => $value) {
            $x = $index * $step;
            $y = $height - ((($value - $min_value) / $range) * $height);
            $points2[] = $x . ',' . $y;
        }
        echo '<polyline points="' . implode(' ', $points2) . '" fill="none" stroke="#8b5cf6" stroke-width="0.5" />';
        
        // Dataset 2 points
        foreach ($dataset2_values as $index => $value) {
            $x = $index * $step;
            $y = $height - ((($value - $min_value) / $range) * $height);
            echo '<circle cx="' . $x . '" cy="' . $y . '" r="0.8" fill="#8b5cf6" />';
        }
    }
    
    echo '</svg>';
    
    // X-axis labels
    echo '<div class="flex justify-between mt-2 px-2">';
    foreach ($periods as $period) {
        echo '<span class="text-xs text-gray-600">' . esc_html($period) . '</span>';
    }
    echo '</div>';
    
    echo '</div>'; // recharts-responsive-container
    echo '</div>'; // outer div
}

/**
 * Render Area Chart (similar to line but with filled area)
 */
function render_area_chart($data, $category_color) {
    // For now, render as line chart
    render_line_chart($data, $category_color);
}

/**
 * Render Pie Chart
 */
function render_pie_chart($data, $category_color) {
    if (empty($data['segments'])) return;
    
    $title = $data['title'] ?? 'Pie Chart';
    $segments = $data['segments'];
    
    echo '<div class="bg-gray-50/50 rounded-lg p-4 border border-gray-100">';
    echo '<h4 class="text-sm font-semibold text-gray-900 mb-3">' . esc_html($title) . '</h4>';
    echo '<div class="recharts-responsive-container" style="width: 100%; height: 180px;">';
    
    $colors = ['#06b6d4', '#8b5cf6', '#f97316', '#f59e0b', '#3b82f6'];
    $total = array_sum(array_column($segments, 'value'));
    
    echo '<div class="flex items-center gap-6">';
    
    // Pie chart visualization
    echo '<div style="width: 160px; height: 160px; border-radius: 50%; position: relative; flex-shrink: 0;">';
    echo '<svg width="160" height="160" style="position: absolute; top: 0; left: 0;">';
    
    $start_angle = 0;
    foreach ($segments as $index => $segment) {
        $value = $segment['value'] ?? 0;
        $percentage = ($value / $total) * 100;
        $angle = ($value / $total) * 360;
        $color = $colors[$index % count($colors)];
        
        // Create pie slice using SVG
        $end_angle = $start_angle + $angle;
        $large_arc = $angle > 180 ? 1 : 0;
        
        $start_x = 80 + 70 * cos(deg2rad($start_angle));
        $start_y = 80 + 70 * sin(deg2rad($start_angle));
        $end_x = 80 + 70 * cos(deg2rad($end_angle));
        $end_y = 80 + 70 * sin(deg2rad($end_angle));
        
        echo '<path d="M 80 80 L ' . $start_x . ' ' . $start_y . ' A 70 70 0 ' . $large_arc . ' 1 ' . $end_x . ' ' . $end_y . ' Z" fill="' . $color . '" stroke="#fff" stroke-width="2" />';
        
        $start_angle = $end_angle;
    }
    
    echo '</svg>';
    echo '</div>';
    
    // Legend with percentages
    echo '<div class="space-y-1.5 flex-1">';
    foreach ($segments as $index => $segment) {
        $label = $segment['label'] ?? '';
        $value = $segment['value'] ?? 0;
        $percentage = ($value / $total) * 100;
        $color = $colors[$index % count($colors)];
        
        echo '<div class="flex items-center justify-between text-xs">';
        echo '<div class="flex items-center gap-2">';
        echo '<div class="w-2.5 h-2.5 rounded-full" style="background-color: ' . $color . ';"></div>';
        echo '<span class="text-gray-700 font-medium">' . esc_html($label) . '</span>';
        echo '</div>';
        echo '<span class="text-gray-600 font-semibold">' . number_format($percentage, 1) . '%</span>';
        echo '</div>';
    }
    echo '</div>';
    
    echo '</div>'; // flex container
    echo '</div>'; // recharts-responsive-container
    echo '</div>'; // outer div
}

/**
 * Render Donut Chart (ring shape with inner radius)
 */
function render_donut_chart($data, $category_color) {
    if (empty($data['segments'])) return;
    
    $title = $data['title'] ?? 'Donut Chart';
    $segments = $data['segments'];
    
    echo '<div>';
    echo '<h4 class="mb-4" style="color: var(--deep-tech-blue);">' . esc_html($title) . '</h4>';
    echo '<div class="recharts-responsive-container" style="width: 100%; height: 200px;">';
    
    $colors = ['#06b6d4', '#8b5cf6', '#f97316', '#f59e0b', '#3b82f6'];
    $total = array_sum(array_column($segments, 'value'));
    
    // Donut chart (ring shape)
    echo '<div style="width: 160px; height: 160px; margin: 0 auto;">';
    echo '<svg cx="50%" cy="50%" role="application" tabindex="0" class="recharts-surface" width="160" height="160" viewBox="0 0 160 160" style="width: 100%; height: 100%;">';
    
    // Outer radius: 70, Inner radius: 45 (creates donut hole)
    $outer_radius = 70;
    $inner_radius = 45;
    $center_x = 80;
    $center_y = 80;
    
    echo '<g class="recharts-layer recharts-pie" tabindex="0">';
    echo '<g class="recharts-layer">';
    
    $start_angle = 0;
    foreach ($segments as $index => $segment) {
        $label = $segment['label'] ?? '';
        $value = $segment['value'] ?? 0;
        $percentage = ($value / $total) * 100;
        $angle = ($value / $total) * 360;
        $color = $colors[$index % count($colors)];
        
        $end_angle = $start_angle + $angle;
        $large_arc = $angle > 180 ? 1 : 0;
        
        // Outer arc points
        $outer_start_x = $center_x + $outer_radius * cos(deg2rad($start_angle));
        $outer_start_y = $center_y + $outer_radius * sin(deg2rad($start_angle));
        $outer_end_x = $center_x + $outer_radius * cos(deg2rad($end_angle));
        $outer_end_y = $center_y + $outer_radius * sin(deg2rad($end_angle));
        
        // Inner arc points
        $inner_start_x = $center_x + $inner_radius * cos(deg2rad($start_angle));
        $inner_start_y = $center_y + $inner_radius * sin(deg2rad($start_angle));
        $inner_end_x = $center_x + $inner_radius * cos(deg2rad($end_angle));
        $inner_end_y = $center_y + $inner_radius * sin(deg2rad($end_angle));
        
        // Create donut segment path
        echo '<g class="recharts-layer recharts-pie-sector" tabindex="-1">';
        echo '<path cx="' . $center_x . '" cy="' . $center_y . '" ';
        echo 'fill="' . $color . '" stroke="#fff" ';
        echo 'name="' . esc_attr($label) . '" ';
        echo 'color="' . $color . '" ';
        echo 'tabindex="-1" ';
        echo 'class="recharts-sector" ';
        echo 'd="M ' . $outer_start_x . ',' . $outer_start_y . ' ';
        echo 'A ' . $outer_radius . ',' . $outer_radius . ',0,' . $large_arc . ',1,' . $outer_end_x . ',' . $outer_end_y . ' ';
        echo 'L ' . $inner_end_x . ',' . $inner_end_y . ' ';
        echo 'A ' . $inner_radius . ',' . $inner_radius . ',0,' . $large_arc . ',0,' . $inner_start_x . ',' . $inner_start_y . ' Z">';
        echo '</path>';
        echo '</g>';
        
        $start_angle = $end_angle;
    }
    
    echo '</g>';
    echo '</g>';
    echo '</svg>';
    echo '</div>';
    
    // Legend below chart (not in flex with chart)
    echo '<div class="mt-3 space-y-1.5">';
    foreach ($segments as $index => $segment) {
        $label = $segment['label'] ?? '';
        $value = $segment['value'] ?? 0;
        $percentage = ($value / $total) * 100;
        $color = $colors[$index % count($colors)];
        
        echo '<div class="flex items-center justify-between text-xs">';
        echo '<div class="flex items-center gap-2">';
        echo '<div class="w-2.5 h-2.5 rounded-full" style="background-color: ' . $color . ';"></div>';
        echo '<span class="text-gray-700 font-medium">' . esc_html($label) . '</span>';
        echo '</div>';
        echo '<span class="text-gray-600 font-semibold">' . number_format($percentage, 1) . '%</span>';
        echo '</div>';
    }
    echo '</div>';
    
    echo '</div>'; // recharts-responsive-container
    echo '</div>'; // outer div
}

/**
 * Render Progress Bars
 */
function render_progress_bars($data, $category_color) {
    if (empty($data['items'])) return;
    
    $title = $data['title'] ?? 'Progress Bars';
    $items = $data['items'];
    
    echo '<div class="bg-gray-50/50 rounded-lg p-4 border border-gray-100">';
    echo '<h4 class="text-sm font-semibold text-gray-900 mb-3">' . esc_html($title) . '</h4>';
    echo '<div class="space-y-3">';
    
    foreach ($items as $item) {
        $label = $item['label'] ?? '';
        $percentage = $item['percentage'] ?? 0;
        
        // Calculate negative translateX value (React style)
        $translate_value = 100 - $percentage;
        
        echo '<div>';
        echo '<div class="flex justify-between mb-1.5">';
        echo '<span class="text-xs font-medium text-gray-700">' . esc_html($label) . '</span>';
        echo '<span class="text-xs font-bold" style="color: var(--neural-purple);">' . esc_html($percentage) . '%</span>';
        echo '</div>';
        echo '<div aria-valuemax="100" aria-valuemin="0" role="progressbar" data-state="indeterminate" data-max="100" data-slot="progress" class="bg-primary/20 relative w-full overflow-hidden rounded-full h-2.5" style="background-color: rgb(229, 231, 235);">';
        echo '<div data-state="indeterminate" data-max="100" data-slot="progress-indicator" class="bg-primary h-full w-full flex-1 transition-all duration-700" style="transform: translateX(-' . $translate_value . '%); background: linear-gradient(90deg, var(--neural-purple) 0%, var(--electric-cyan) 100%);" aria-hidden="true"></div>';
        echo '</div>';
        echo '</div>';
    }
    
    echo '</div>';
    echo '</div>';
}

/**
 * Render Stacked Bar Chart
 */
function render_stacked_bar($data, $category_color) {
    echo '<div class="bg-gray-50 rounded-lg p-6 text-center text-gray-500">';
    echo '<p>Stacked Bar Chart - Coming Soon</p>';
    echo '</div>';
}

/**
 * Render Funnel Chart
 */
function render_funnel_chart($data, $category_color) {
    echo '<div class="bg-gray-50 rounded-lg p-6 text-center text-gray-500">';
    echo '<p>Funnel Chart - Coming Soon</p>';
    echo '</div>';
}

/**
 * Render Radar Chart
 */
function render_radar_chart($data, $category_color) {
    echo '<div class="bg-gray-50 rounded-lg p-6 text-center text-gray-500">';
    echo '<p>Radar Chart - Coming Soon</p>';
    echo '</div>';
}
