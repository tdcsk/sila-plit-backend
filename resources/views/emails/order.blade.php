<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новый заказ №{{ $order->id }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #222; line-height: 1.5;">
    <h2>🛒 Новый заказ №{{ $order->id }}</h2>

    <p>
        <b>Имя:</b> {{ $order->name }}<br>
        <b>Телефон:</b> {{ $order->phone }}<br>
        @if($order->region)
            <b>Регион:</b> {{ $order->region->name }}<br>
        @endif
        @if($order->comment)
            <b>Комментарий:</b> {{ $order->comment }}<br>
        @endif
    </p>

    <h3>Позиции</h3>

    <table cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse; width: 100%;">
        <thead style="background: #f5f5f5;">
            <tr>
                <th align="left">Товар</th>
                <th align="left">SKU</th>
                <th align="right">Кол-во</th>
                <th align="right">Цена</th>
                <th align="right">Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_h1 }}</td>
                    <td>{{ $item->product_sku }}</td>
                    <td align="right">
                        {{ $item->quantity }}{{ $item->unit_name ? ' ' . $item->unit_name : '' }}
                    </td>
                    <td align="right">
                        @if($item->is_on_request)
                            по запросу
                        @else
                            {{ number_format((float) $item->unit_price, 2, '.', ' ') }} ₽
                        @endif
                    </td>
                    <td align="right">
                        @if($item->is_on_request)
                            —
                        @else
                            {{ number_format((float) $item->subtotal, 2, '.', ' ') }} ₽
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #fafafa;">
                <td colspan="4" align="right"><b>Итого:</b></td>
                <td align="right">
                    <b>{{ number_format((float) $order->total_amount, 2, '.', ' ') }} ₽</b>
                </td>
            </tr>
        </tfoot>
    </table>

    @if($order->has_on_request)
        <p style="color: #a06000;">
            ⚠ В заказе есть позиции по запросу — итоговая сумма ориентировочная.
        </p>
    @endif
</body>
</html>
