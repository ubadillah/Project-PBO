<?php

namespace pbo\marketplace;

require_once('./payment.php');

use pbo\marketplace\payment;

class virtualaccount extends payment {


    public function pay() {
        return "bayar via va";
    }
}