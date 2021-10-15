
<html>
    <table>
        <thead>
        <tr>      
            <th style="text-align:center">No.</th>
            <th style="text-align:center">Order No.</th>
            <th style="text-align:center">Time</th>
            <th style="text-align:center">Food_Item</th>
            <th style="text-align:center">Price</th>
            <th style="text-align:center">Qty</th>
            <th style="text-align:center">Order_Status</th>
            <th style="text-align:center">total</th>
        </tr>
        </thead>
        <tbody>
        <?php $id=1; ?>
        @foreach($orderReports as $key =>$orderReport)
            <tr>
                <td style="text-align:right">{{$id++}}</td>
                <td style="text-align:right">{{ $orderReport->order_code }}</td>
                <td style="text-align:right">{{ $orderReport->created_at }}</td>
                <td style="text-align:right">{{ $orderReport->name }}</td>
                <td style="text-align:right">{{ $orderReport->price }}</td>
                <td style="text-align:right">{{ $orderReport->qty }}</td>
                <td style="text-align:right">{{ config('enums.reportStatus.'.$orderReport->order_status )}}</td>
                <td style="text-align:right">{{ $orderReport->price * $orderReport->qty}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </html>