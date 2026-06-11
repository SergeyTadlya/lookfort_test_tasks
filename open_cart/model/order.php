<?php
namespace Opencart\Model;

use \Opencart\System\Engine\Model as OpencartModel;

/**
 * Class Order
 */
class Order extends OpencartModel
{
    /**
     * Get Order IDs
     *
     * @return array
     */
    public function getOrderIds(): array
    {
        $query = $this->db->query(
            "SELECT `order_id` FROM `" . DB_PREFIX . "order` ORDER BY `order_id` DESC"
        );

        return $query->rows;
    }
}
