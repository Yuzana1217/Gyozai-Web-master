<?php

namespace App\Console\Commands;

use App\Services\CommonServiceInterface;
use App\Services\ShopStockServiceInterface;
use Illuminate\Console\Command;

class CreateDiscardOrder extends Command
{
    protected $signature = 'discard_order:create';

    protected $description = '廃棄指示を作成するコマンド';

    private $commonService;
    private $shopStockService;

    public function __construct(
        CommonServiceInterface $commonService,
        ShopStockServiceInterface $shopStockService
    ) {
        parent::__construct();
        $this->commonService = $commonService;
        $this->shopStockService = $shopStockService;
    }

    public function handle()
    {
        $expiredRotList = $this->commonService->getAllExpiredRotList();

        foreach ($expiredRotList as $rot) {
            $this->shopStockService->discardShopStocksByProductionOrderNumber(
                $rot->production_date,
                $rot->serial_number,
                $rot->base_number
            );
        }
    }
}
