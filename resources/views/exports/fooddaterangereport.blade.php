
<html>
    <h3>Date Range Report</h3>
    <h5>Date: {{$exportDate}}</h5>
    <br>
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
            <td style="text-align:right">Quantity</td>
            <td style="text-align:right">{{ $allOrders['totalQty']}}</td>
            <td style="text-align:right">{{ $successOrders['totalQty'] }}</td>
            <td style="text-align:right">{{ $cancelOrders['totalQty']}}</td>
        </tr>
        <tr>
            <td style="text-align:right">Income(MMK)</td>
            <td style="text-align:right">{{ $allOrders['totalAmount']}}</td>
            <td style="text-align:right">{{ $successOrders['totalAmount'] }}</td>
            <td style="text-align:right">{{ $cancelOrders['totalAmount']}}</td>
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
                <td style="text-align:right">{{$id++}}</td>
                <td style="text-align:right">{{ $totalMenuReportOrder['name']}}</td>
                <td style="text-align:right">{{ $totalMenuReportOrder['price']}}</td>
                <td style="text-align:right">{{ $totalMenuReportOrder['order_count']}}</td>
                <td style="text-align:right">
                    @if(array_key_exists('cancel_order_count',$totalMenuReportOrder))
                        {{$totalMenuReportOrder['cancel_order_count']}}
                    @else
                        0
                    @endif
                </td>
                <td style="text-align:right">
                    @if(array_key_exists('cancel_order_count',$totalMenuReportOrder))
                        {{$totalMenuReportOrder['order_count']-$totalMenuReportOrder['cancel_order_count']}}
                    @else
                        {{$totalMenuReportOrder['order_count']}}
                    @endif
                </td>
                <td style="text-align:right">{{ $totalMenuReportOrder['total_amount'] }}</td>
            </tr>
        @endforeach
            <tr>
                <td></td>
                <td></td>
                <td style="text-align:right">Total</td>
                <td style="text-align:right">{{ $allOrders['totalQty']}}</td>
                <td style="text-align:right">{{ $cancelOrders['totalQty']}}</td>
                <td style="text-align:right">{{ $successOrders['totalQty']}}</td>
                <td style="text-align:right">{{ $allOrders['totalAmount']}}</td>
            </tr>
        </tbody>
</table>
</html>