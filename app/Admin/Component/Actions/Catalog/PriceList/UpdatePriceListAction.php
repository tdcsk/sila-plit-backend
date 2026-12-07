<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\PriceList;

use App\Admin\Component\Requests\Catalog\PriceList\PriceListRequest;
use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Services\Price\PriceListUpdateService;

final class UpdatePriceListAction
{
    public function __construct(
        private readonly PriceListUpdateService $service,
    ) {}

    public function run(
        PriceList $priceList,
        PriceListRequest $request
    ): void {
        $this->service->update(
            $priceList,
            $request->validated('rows')
        );
    }
}
