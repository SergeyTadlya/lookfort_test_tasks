<?php
namespace Opencart\Controller;

use \Opencart\System\Engine\Controller as OpencartController;

/**
 * Class Order
 */
class Order extends OpencartController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $this->load->model('order');
        $orders = $this->model_sale_order->getOrderIds();
        echo '<pre>'; print_r(json_encode($orders)); echo '</pre>';
    }
}
