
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
                <td>{{$id++}}</td>
                <td>{{ $orderReport->order_code }}</td>
                <td>{{ $orderReport->created_at }}</td>
                <td>{{ $orderReport->name }}</td>
                <td>{{ $orderReport->price }}</td>
                <td>{{ $orderReport->qty }}</td>
                <td>{{ config('enums.reportStatus.'.$orderReport->order_status )}}</td>
                <td>{{ $orderReport->price * $orderReport->qty}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </html>