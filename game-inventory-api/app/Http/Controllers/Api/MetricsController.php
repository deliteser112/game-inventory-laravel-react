<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Prometheus\CollectorRegistry;
use Prometheus\Exception\MetricNotFoundException;
use Prometheus\RenderTextFormat;
use Prometheus\Storage\Redis as RedisAdapter;

class MetricsController extends Controller
{
    public function __invoke()
    {
        $adapter  = new RedisAdapter(['host' => env('REDIS_HOST','redis'), 'port' => 6379]);
        $registry = new CollectorRegistry($adapter);

        $ns = 'inventory';
        $name = 'http_requests_total';
        $help = 'Total HTTP requests';
        $labels = ['method','path','status'];

        try {
            $counter = $registry->getCounter($ns, $name);
        } catch (MetricNotFoundException $e) {
            $counter = $registry->registerCounter($ns, $name, $help, $labels);
        }

        $counter->inc([request()->method(), request()->path(), '200']);

        $renderer = new RenderTextFormat();
        $result = $renderer->render($registry->getMetricFamilySamples());
        return response($result, 200)->header('Content-Type', RenderTextFormat::MIME_TYPE);
    }
}
