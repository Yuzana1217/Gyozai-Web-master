<?php

namespace App\Services\API;

use App\Enums\BaseDivision;
use App\Repositories\BasesRepository;

class CommonService implements CommonServiceInterface
{

    private $basesRepository;
    private $deliveryService;
    private $discardService;
    private $openService;
    private $ordersService;

    public function __construct(
        BasesRepository $basesRepository,
        DeliveryServiceInterface $deliveryService,
        DiscardServiceInterface $discardService,
        OpenServiceInterface $openService,
        OrdersServiceInterface $ordersService
    ) {
        $this->basesRepository = $basesRepository;
        $this->deliveryService = $deliveryService;
        $this->discardService = $discardService;
        $this->openService = $openService;
        $this->ordersService = $ordersService;
    }

    /*
     * データベースで拠点一覧を取得
     */
    public function getListBase()
    {
        return $this->basesRepository->getListBaseByDivision([
            BaseDivision::Factory,
            BaseDivision::Shop,
        ], [
            'base_number',
            'base_div',
            'base_name',
        ]);
    }

    /*
     * 通知のカウントを取得します。
     */
    public function getNotificationCount($baseNumber)
    {
        $baseInformation = $this->basesRepository->getBase($baseNumber);
        if ($baseInformation->base_div === BaseDivision::Factory)
        {
            $orderCount = count($this->ordersService->getListOrderContent($baseNumber));

            return [
                'order_count' => $orderCount,
                'stock_count' => $orderCount,
                'send_count' => count($this->deliveryService->getSendListContent($baseNumber)),
                'discard_count' => count($this->discardService->getDiscardList($baseNumber))
            ];
        }

        if ($baseInformation->base_div === BaseDivision::Shop)
        {
            $openList = $this->openService->getOpenList($baseNumber);
            return [
                'receive_count' => count($this->deliveryService->getReceiveList($baseNumber)),
                'open_count' => count($openList['first_list']) + count($openList['second_list']),
                'discard_count' => count($this->discardService->getDiscardList($baseNumber))
            ];
        }

        return [];
    }

}
