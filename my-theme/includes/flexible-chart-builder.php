<?php
/**
 * Flexible Chart Builder System
 * Allows users to add any chart type from a library
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Define available chart types
 */
function get_available_chart_types() {
    return array(
        'statistics_cards' => array(
            'label' => '📊 Statistics Cards',
            'description' => 'Display key metrics in colorful gradient cards',
            'icon' => '📊',
            'fields' => array('cards')
        ),
        'bar_chart' => array(
            'label' => '📊 Bar Chart',
            'description' => 'Vertical or horizontal bar chart for comparing values',
            'icon' => '📊',
            'fields' => array('title', 'categories', 'values', 'orientation')
        ),
        'line_chart' => array(
            'label' => '📈 Line Chart',
            'description' => 'Show trends over time with line visualization',
            'icon' => '📈',
            'fields' => array('title', 'periods', 'datasets')
        ),
        'pie_chart' => array(
            'label' => '🥧 Pie Chart',
            'description' => 'Circular chart showing proportional data',
            'icon' => '🥧',
            'fields' => array('title', 'segments')
        ),
        'donut_chart' => array(
            'label' => '🍩 Donut Chart',
            'description' => 'Like pie chart but with a hole in the center',
            'icon' => '🍩',
            'fields' => array('title', 'segments', 'center_text')
        ),
        'area_chart' => array(
            'label' => '📊 Area Chart',
            'description' => 'Line chart with filled area underneath',
            'icon' => '📊',
            'fields' => array('title', 'periods', 'datasets')
        ),
        'progress_bars' => array(
            'label' => '📉 Progress Bars',
            'description' => 'Horizontal bars showing percentages or completion',
            'icon' => '📉',
            'fields' => array('title', 'items')
        ),
        'stacked_bar' => array(
            'label' => '📊 Stacked Bar Chart',
            'description' => 'Bars with multiple segments stacked',
            'icon' => '📊',
            'fields' => array('title', 'categories', 'datasets')
        ),
        'funnel_chart' => array(
            'label' => '🔻 Funnel Chart',
            'description' => 'Show stages in a process with decreasing values',
            'icon' => '🔻',
            'fields' => array('title', 'stages')
        ),
        'radar_chart' => array(
            'label' => '🎯 Radar Chart',
            'description' => 'Multi-axis chart for comparing multiple variables',
            'icon' => '🎯',
            'fields' => array('title', 'axes', 'datasets')
        )
    );
}

/**
 * Render the new flexible chart builder interface
 */
function render_flexible_chart_builder($post) {
    wp_nonce_field('chart_builder_meta_box', 'chart_builder_nonce');
    
    $charts = get_post_meta($post->ID, 'resource_charts', true);
    if (empty($charts) || !is_array($charts)) {
        $charts = array();
    }
    
    $chart_types = get_available_chart_types();
    ?>
    
    <div id="flexible-chart-builder">
        <!-- Header with Add Chart Button -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 20px; margin-bottom: 24px; color: white;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 8px 0; color: white; font-size: 20px;">📊 Chart Builder</h3>
                    <p style="margin: 0; opacity: 0.9; font-size: 14px;">Add multiple chart types to visualize your data</p>
                </div>
                <button type="button" class="button button-primary button-hero" id="open-chart-selector" 
                        style="background: white; color: #667eea; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    ➕ Add Chart
                </button>
            </div>
        </div>

        <!-- Charts List -->
        <div id="charts-list" style="margin-bottom: 24px;">
            <?php if (empty($charts)): ?>
                <div class="no-charts-placeholder" style="text-align: center; padding: 60px 20px; background: #f9fafb; border-radius: 12px; border: 2px dashed #d1d5db;">
                    <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
                    <h4 style="margin: 0 0 8px 0; color: #6b7280;">No charts added yet</h4>
                    <p style="margin: 0; color: #9ca3af; font-size: 14px;">Click "Add Chart" above to create your first visualization</p>
                </div>
            <?php else: ?>
                <?php foreach ($charts as $index => $chart): ?>
                    <?php render_chart_item($index, $chart, $chart_types); ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Hidden field to store all charts data -->
        <input type="hidden" name="resource_charts_json" id="resource_charts_json" 
               value="<?php echo esc_attr(json_encode($charts)); ?>">
    </div>

    <!-- Chart Type Selector Modal -->
    <div id="chart-selector-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 100000; padding: 20px; overflow-y: auto;">
        <div style="max-width: 900px; margin: 40px auto; background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <!-- Modal Header -->
            <div style="padding: 24px 32px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin: 0; font-size: 24px; color: #1f2937;">Choose a Chart Type</h2>
                <button type="button" class="close-modal" style="background: none; border: none; font-size: 28px; color: #9ca3af; cursor: pointer; padding: 0; width: 32px; height: 32px; line-height: 1;">&times;</button>
            </div>
            
            <!-- Chart Types Grid -->
            <div style="padding: 32px; display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; max-height: 60vh; overflow-y: auto;">
                <?php foreach ($chart_types as $type => $config): ?>
                    <div class="chart-type-option" data-type="<?php echo esc_attr($type); ?>" 
                         style="padding: 20px; border: 2px solid #e5e7eb; border-radius: 12px; cursor: pointer; transition: all 0.2s; background: white;">
                        <div style="font-size: 36px; margin-bottom: 12px;"><?php echo $config['icon']; ?></div>
                        <h4 style="margin: 0 0 8px 0; font-size: 16px; color: #1f2937;"><?php echo $config['label']; ?></h4>
                        <p style="margin: 0; font-size: 13px; color: #6b7280; line-height: 1.5;"><?php echo $config['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Chart Editor Modal -->
    <div id="chart-editor-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 100001; padding: 20px; overflow-y: auto;">
        <div style="max-width: 800px; margin: 40px auto; background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <!-- Modal will be populated by JavaScript -->
        </div>
    </div>

    <style>
        .chart-type-option:hover {
            border-color: #667eea;
            background: #f5f3ff !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        .chart-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.2s;
        }
        
        .chart-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .chart-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .chart-item-actions {
            display: flex;
            gap: 8px;
        }
        
        .chart-item-actions button {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: white;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s;
        }
        
        .chart-item-actions button:hover {
            background: #f3f4f6;
        }
        
        .chart-item-actions .delete-chart {
            border-color: #ef4444;
            color: #ef4444;
        }
        
        .chart-item-actions .delete-chart:hover {
            background: #fef2f2;
        }
    </style>

    <script>
        // Pass chart types to JavaScript
        window.chartTypes = <?php echo json_encode($chart_types); ?>;
    </script>
    <?php
}

/**
 * Render individual chart item in the list
 */
function render_chart_item($index, $chart, $chart_types) {
    $type = $chart['type'] ?? 'statistics_cards';
    $type_config = $chart_types[$type] ?? $chart_types['statistics_cards'];
    ?>
    <div class="chart-item" data-index="<?php echo $index; ?>">
        <div class="chart-item-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 24px;"><?php echo $type_config['icon']; ?></span>
                <div>
                    <h4 style="margin: 0; font-size: 15px; color: #1f2937;"><?php echo $type_config['label']; ?></h4>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: #6b7280;">
                        <?php 
                        $title = $chart['data']['title'] ?? 'Untitled Chart';
                        echo esc_html($title);
                        ?>
                    </p>
                </div>
            </div>
            <div class="chart-item-actions">
                <button type="button" class="move-up" onclick="moveChart(<?php echo $index; ?>, 'up')" 
                        <?php echo $index === 0 ? 'disabled' : ''; ?>>↑</button>
                <button type="button" class="move-down" onclick="moveChart(<?php echo $index; ?>, 'down')">↓</button>
                <button type="button" class="edit-chart" onclick="editChart(<?php echo $index; ?>)">✏️ Edit</button>
                <button type="button" class="duplicate-chart" onclick="duplicateChart(<?php echo $index; ?>)">📋 Duplicate</button>
                <button type="button" class="delete-chart" onclick="deleteChart(<?php echo $index; ?>)">🗑️ Delete</button>
            </div>
        </div>
        
        <!-- Chart Preview -->
        <div class="chart-preview" style="background: #f9fafb; padding: 16px; border-radius: 8px; font-size: 13px; color: #6b7280;">
            <?php echo render_chart_preview_admin($chart); ?>
        </div>
    </div>
    <?php
}

/**
 * Render admin preview of a chart
 */
function render_chart_preview_admin($chart) {
    $type = $chart['type'] ?? 'statistics_cards';
    $data = $chart['data'] ?? array();
    
    ob_start();
    
    switch ($type) {
        case 'statistics_cards':
            if (!empty($data['cards'])) {
                echo '<div style="display: flex; gap: 8px;">';
                foreach (array_slice($data['cards'], 0, 3) as $card) {
                    echo '<div style="flex: 1; background: white; padding: 12px; border-radius: 6px; text-align: center;">';
                    echo '<div style="font-weight: bold; font-size: 18px;">' . esc_html($card['value'] ?? '') . '</div>';
                    echo '<div style="font-size: 11px; color: #9ca3af;">' . esc_html($card['label'] ?? '') . '</div>';
                    echo '</div>';
                }
                echo '</div>';
            }
            break;
            
        case 'bar_chart':
        case 'line_chart':
        case 'area_chart':
            echo '📊 ' . count($data['categories'] ?? []) . ' data points configured';
            break;
            
        case 'pie_chart':
        case 'donut_chart':
            echo '🥧 ' . count($data['segments'] ?? []) . ' segments configured';
            break;
            
        case 'progress_bars':
            echo '📉 ' . count($data['items'] ?? []) . ' progress bars configured';
            break;
            
        default:
            echo 'Chart data configured';
    }
    
    return ob_get_clean();
}
