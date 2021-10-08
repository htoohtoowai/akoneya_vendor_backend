
<html>
    <h3>Daily Report</h3>
<table style="border: 1px solid green;   border-collapse: collapse;">
    <thead>
    <tr>
        <th></th>      
        <th style="text-align:center">Total Orders</th>
        <th style="text-align:center">Success Orderes</th>
        <th style="text-align:center">Cancle Orders</th>
    </tr>
    </thead>
    <tbody>
        <tr>
            <td>Quantity</td>
            <td>{{ $allOrders['totalQty']}}</td>
            <td>{{ $successOrders['totalQty'] }}</td>
            <td>{{ $cancelOrders['totalQty']}}</td>
        </tr>
        <tr>
            <td>Income(MMK)</td>
            <td>{{ $allOrders['totalAmount']}}</td>
            <td>{{ $successOrders['totalAmount'] }}</td>
            <td>{{ $cancelOrders['totalAmount']}}</td>
        </tr>
    </tbody>
</table>
<br>
<table>
    <thead>
        <tr>      
            <th style="text-align:center">No.</th>
            <th style="text-align:center">Food_Item</th>
            <th style="text-align:center">Price</th>
            <th style="text-align:center">Total Orders</th>
            <th style="text-align:center">Cancel Orders</th>
            <th style="text-align:center">Success Orders</th>
            <th style="text-align:center">Income</th>
        </tr>
        </thead>
        <tbody>
        <?php $id=1; ?>
        @foreach($totalMenuReportOrders as $key =>$totalMenuReportOrder)
            <tr>
                <td>{{$id++}}</td>
                <td>{{ $totalMenuReportOrder['name']}}</td>
                <td>{{ $totalMenuReportOrder['price']}}</td>
                <td>{{ $totalMenuReportOrder['order_count']}}</td>
                <td>
                    @if(array_key_exists('cancel_order_count',$totalMenuReportOrder))
                        {{$totalMenuReportOrder['cancel_order_count']}}
                    @else
                        0
                    @endif
                </td>
                <td>
                    @if(array_key_exists('cancel_order_count',$totalMenuReportOrder))
                        {{$totalMenuReportOrder['order_count']-$totalMenuReportOrder['cancel_order_count']}}
                    @else
                        {{$totalMenuReportOrder['order_count']}}
                    @endif
                </td>
                <td>{{ $totalMenuReportOrder['total_amount'] }}</td>
            </tr>
        @endforeach
            <tr>
                <td></td>
                <td></td>
                <td style="text-align:right">Total</td>
                <td>{{ $allOrders['totalQty']}}</td>
                <td>{{ $cancelOrders['totalQty']}}</td>
                <td>{{ $successOrders['totalQty']}}</td>
                <td>{{ $allOrders['totalAmount']}}</td>
            </tr>
        </tbody>
</table>
</html>