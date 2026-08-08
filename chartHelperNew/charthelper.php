<?php
/**
 * charthelper.php
 *
 * Generic helper to render CanvasJS charts with customizable options.
 * Automatically generates unique container IDs for multiple charts.
 * Dynamically adjusts axes, intervals, and label rendering for clarity.
 *
 * Usage:
 *   generateChart(
 *     array  $dataX,      // Labels/categories for data points
 *     array  $dataY,      // Numeric values corresponding to $dataX
 *     string $type,       // "bar", "column", "line", or "pie"
 *     string $chartTitle, // (Optional) Main chart title
 *     string $titleX,     // (Optional) X-axis title (ignored for pie)
 *     string $titleY      // (Optional) Y-axis title (ignored for pie)
 *   );
 */
function generateChart($dataX, $dataY, $type, $chartTitle = "", $titleX = "", $titleY = "") {
    // Count and unique ID for each chart instance
    static $chartCount = 0;
    $chartCount++;
    $containerId = 'chartContainer' . $chartCount;

    // Build dataPoints array for CanvasJS
    $dataPoints = [];
    foreach ($dataX as $i => $label) {
        $value = isset($dataY[$i]) ? $dataY[$i] : 0;
        $dataPoints[] = ['label' => $label, 'y' => $value];
    }

    // Render the chart container
    echo '<div id="' . $containerId . '" style="height:370px; width:100%; margin-bottom:2em;"></div>';
    // Load CanvasJS library once per instance
    echo '<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>';
    echo '<script>';
    echo 'var chart = new CanvasJS.Chart("' . $containerId . '", {';

    // Chart title
    if ($chartTitle !== "") {
        echo 'title:{ text:' . json_encode($chartTitle) . ' },';
    }

    // Configure axes for non-pie charts
    if ($type !== 'pie') {
        // X-axis: include rotation and wrapping for readability
        echo 'axisX:{ title:' . json_encode($titleX) . ', labelAngle:-45, labelWrap:true, labelAutoFit:true },';

        // Determine dynamic Y-axis interval
        $maxY = count($dataY) ? max($dataY) : 0;
        $interval = null;
        if (in_array($type, ['bar','column'], true)) {
            if ($maxY <= 50) {
                // Small range: break into 5 steps
                $interval = ceil($maxY / 5);
            } else {
                // Aim for ~5 ticks using a 'nice' algorithm
                $rough = $maxY / 5;
                $m = pow(10, floor(log10($rough)));
                $n = $rough / $m;
                if ($n <= 1.5) {
                    $nice = 1;
                } elseif ($n <= 3) {
                    $nice = 2;
                } elseif ($n <= 7) {
                    $nice = 5;
                } else {
                    $nice = 10;
                }
                $interval = $nice * $m;
            }
        }
        // Build Y-axis settings
        $axisY = ['title' => $titleY, 'minimum' => 0];
        if ($interval) {
            $axisY['interval'] = $interval;
            $axisY['maximum']  = ceil($maxY / $interval) * $interval;
        }
        echo 'axisY:' . json_encode($axisY, JSON_NUMERIC_CHECK) . ',';
    }

    // Animation enabled
    echo 'animationEnabled:true,';

    // Data series configuration
    $series = ['type' => $type, 'dataPoints' => $dataPoints];
    if ($type === 'pie') {
        $series['showInLegend'] = true;
        $series['legendText']   = '{label}';
        // Append '%' sign for percentage values
        $series['indexLabel']   = '{label}: {y}%';
    }

    echo 'data:' . json_encode([$series], JSON_NUMERIC_CHECK) . '';
    echo '});';
    echo 'chart.render();';
    echo '</script>';
}
?>